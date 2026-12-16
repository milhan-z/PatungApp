<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\House;
use App\Models\Settlement;
use App\Models\User;
use App\Services\ExpenseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    private User $member;

    private House $house;

    protected function setUp(): void
    {
        parent::setUp();

        $this->member = User::factory()->create();
        $other = User::factory()->create();
        $this->house = House::factory()->create(['name' => 'Kontrakan Keputih Gg. 2', 'created_by' => $this->member->id]);
        $this->house->members()->attach($this->member->id, ['role' => 'bendahara', 'joined_at' => now()]);
        $this->house->members()->attach($other->id, ['role' => 'anggota', 'joined_at' => now()]);

        app(ExpenseService::class)->create($this->house, $this->member, [
            'title' => 'Wifi', 'amount' => 300000, 'category_id' => Category::factory()->create()->id,
            'paid_by' => $this->member->id, 'expense_date' => now()->toDateString(),
            'split_type' => 'equal', 'participants' => [$this->member->id, $other->id],
        ]);
    }

    public function test_monthly_pdf_downloads(): void
    {
        $month = now()->format('Y-m');

        $response = $this->actingAs($this->member)->get(route('houses.reports.pdf', [$this->house, 'month' => $month]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString("laporan-kontrakan-keputih-gg-2-{$month}.pdf", $response->headers->get('content-disposition'));
    }

    public function test_report_preview_shows_totals(): void
    {
        $this->actingAs($this->member)
            ->get(route('houses.reports', $this->house))
            ->assertOk()
            ->assertSee('Rp300.000');
    }

    public function test_admin_can_download_any_house_report(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get(route('houses.reports.pdf', $this->house))
            ->assertOk();
    }

    public function test_non_member_cannot_download_report(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('houses.reports.pdf', $this->house))
            ->assertForbidden();
    }

    public function test_receipt_only_for_confirmed_payment(): void
    {
        $settlement = Settlement::factory()->create([
            'house_id' => $this->house->id,
            'from_user_id' => $this->house->members->last()->id,
            'to_user_id' => $this->member->id,
        ]);

        $this->actingAs($this->member)->get(route('settlements.receipt', $settlement))->assertForbidden();

        $settlement->update(['status' => 'confirmed', 'responded_at' => now()]);

        $this->actingAs($this->member)
            ->get(route('settlements.receipt', $settlement))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
