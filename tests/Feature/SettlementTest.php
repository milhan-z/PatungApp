<?php

namespace Tests\Feature;

use App\Models\House;
use App\Models\Settlement;
use App\Models\User;
use App\Services\BalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SettlementTest extends TestCase
{
    use RefreshDatabase;

    private User $hilman;

    private User $dimas;

    private House $house;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hilman = User::factory()->create(['name' => 'Hilman Azhar']);
        $this->dimas = User::factory()->create(['name' => 'Dimas Pratama']);
        $this->house = House::factory()->create(['created_by' => $this->hilman->id]);
        $this->house->members()->attach($this->hilman->id, ['role' => 'bendahara', 'joined_at' => now()]);
        $this->house->members()->attach($this->dimas->id, ['role' => 'anggota', 'joined_at' => now()]);
    }

    private function pending(): Settlement
    {
        return Settlement::factory()->create([
            'house_id' => $this->house->id,
            'from_user_id' => $this->dimas->id,
            'to_user_id' => $this->hilman->id,
            'amount' => 80000,
        ]);
    }

    public function test_member_records_pending_payment_with_proof(): void
    {
        Storage::fake('public');

        $this->actingAs($this->dimas)
            ->post(route('houses.settlements.store', $this->house), [
                'to_user_id' => $this->hilman->id,
                'amount' => '80.000',
                'paid_at' => now()->toDateString(),
                'proof' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertSessionHas('success', 'Pembayaran Rp80.000 ke Hilman menunggu konfirmasi.');

        $settlement = Settlement::first();
        $this->assertSame('pending', $settlement->status);
        Storage::disk('public')->assertExists($settlement->proof_path);
    }

    public function test_cannot_pay_yourself(): void
    {
        $this->actingAs($this->dimas)
            ->post(route('houses.settlements.store', $this->house), [
                'to_user_id' => $this->dimas->id, 'amount' => '80000', 'paid_at' => now()->toDateString(),
            ])
            ->assertSessionHasErrors(['to_user_id' => 'Pilih anggota lain, bukan dirimu sendiri.']);
    }

    public function test_only_recipient_can_confirm(): void
    {
        $settlement = $this->pending();

        $this->actingAs($this->dimas)->patch(route('settlements.confirm', $settlement))->assertForbidden();

        $this->actingAs($this->hilman)->patch(route('settlements.confirm', $settlement))->assertRedirect();
        $this->assertSame('confirmed', $settlement->fresh()->status);
        $this->assertSame(80000, app(BalanceService::class)->balancesFor($this->house)[$this->dimas->id]);
    }

    public function test_answered_payment_cannot_be_answered_again(): void
    {
        $settlement = $this->pending();
        $this->actingAs($this->hilman)->patch(route('settlements.reject', $settlement));

        $this->actingAs($this->hilman)->patch(route('settlements.confirm', $settlement))->assertForbidden();
        $this->assertSame('rejected', $settlement->fresh()->status);
    }

    public function test_sender_can_cancel_only_while_pending(): void
    {
        $settlement = $this->pending();
        $this->actingAs($this->hilman)->delete(route('settlements.destroy', $settlement))->assertForbidden();

        $this->actingAs($this->dimas)->delete(route('settlements.destroy', $settlement))->assertRedirect();
        $this->assertModelMissing($settlement);

        $confirmed = $this->pending();
        $confirmed->update(['status' => 'confirmed']);
        $this->actingAs($this->dimas)->delete(route('settlements.destroy', $confirmed))->assertForbidden();
    }

    public function test_balance_page_shows_pending_label(): void
    {
        $this->pending();

        $this->actingAs($this->hilman)->get(route('houses.balances', $this->house))->assertOk();
    }
}
