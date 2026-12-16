<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\House;
use App\Models\Settlement;
use App\Models\User;
use App\Services\BalanceService;
use App\Services\ExpenseService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoSeeder extends Seeder
{
    private array $users = [];

    private array $categories = [];

    public function __construct(private ExpenseService $expenses, private BalanceService $balances)
    {
    }

    public function run(): void
    {
        // Semua data memakai tanggal tetap supaya demo selalu menampilkan angka yang sama.
        mt_srand(2026);
        $this->at('2026-09-28 09:00');

        User::forceCreate([
            'name' => 'Admin PatungApp',
            'email' => 'admin@patungapp.test',
            'password' => 'password',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        foreach ([
            'hilman' => ['Hilman Azhar', '081234567890'],
            'wildan' => ['Wildan Kevin', '081234567891'],
            'dimas' => ['Dimas Pratama', '081234567892'],
            'raka' => ['Raka Aditya', '081234567893'],
            'sari' => ['Sari Wulandari', '081234567894'],
            'bima' => ['Bima Saputra', '081234567895'],
            'nadia' => ['Nadia Putri', '081234567896'],
            'fajar' => ['Fajar Ramadhan', '081234567897'],
        ] as $key => [$name, $phone]) {
            $this->users[$key] = User::forceCreate([
                'name' => $name,
                'email' => "{$key}@patungapp.test",
                'phone' => $phone,
                'password' => 'password',
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }

        $this->categories = Category::pluck('id', 'name')->all();

        $this->seedKeputih();
        $this->seedMulyosari();

        Carbon::setTestNow();
    }

    private function seedKeputih(): void
    {
        $house = $this->createHouse('Kontrakan Keputih Gg. 2', 'Jl. Keputih Gg. 2 No. 14, Sukolilo, Surabaya', 'KPT2AB', 'hilman',
            'BCA 1234567890 a.n. Hilman Azhar / GoPay 081234567890');

        foreach (['wildan', 'dimas', 'raka', 'sari'] as $i => $key) {
            $this->at('2026-09-28 1'.($i + 1).':00');
            $this->join($house, $key);
        }

        $all = ['hilman', 'wildan', 'dimas', 'raka', 'sari'];
        $noSari = ['hilman', 'wildan', 'dimas', 'raka'];

        $months = [
            10 => ['name' => 'Oktober', 'electric' => ['wildan', 245000], 'water' => ['dimas', 'raka', 'wildan', 'hilman'], 'gas' => [14 => 'raka'], 'kitchen' => [[6, 'sari', 85000], [20, 'wildan', 120000]]],
            11 => ['name' => 'November', 'electric' => ['dimas', 280000], 'water' => ['raka', 'dimas', 'wildan', 'hilman', 'raka'], 'gas' => [], 'kitchen' => [[9, 'sari', 60000], [23, 'raka', 145000]]],
            12 => ['name' => 'Desember', 'electric' => ['raka', 190000], 'water' => ['wildan', 'raka', 'hilman'], 'gas' => [2 => 'raka'], 'kitchen' => [[7, 'wildan', 95000]]],
        ];

        foreach ($months as $month => $m) {
            $date = fn (int $day) => sprintf('2026-%02d-%02d', $month, $day);

            $this->expense($house, $date(3), 'hilman', 'Wifi', "Wifi {$m['name']}", 300000, $all);
            $this->expense($house, $date(5), 'hilman', 'Kebersihan', "Iuran kebersihan {$m['name']}", 50000, $all);
            [$payer, $amount] = $m['electric'];
            $this->expense($house, $date(8), $payer, 'Listrik', "Token listrik {$m['name']}", $amount, $all);

            foreach ($m['water'] as $n => $payer) {
                $day = min(4 * ($n + 1), 16);
                // Sari tidak ikut patungan galon karena bawa air minum sendiri.
                $this->expense($house, $date($day), $payer, 'Air & Galon', 'Isi ulang galon', 20000, $noSari,
                    exact: array_fill_keys($noSari, 5000));
            }

            foreach ($m['gas'] as $day => $payer) {
                $this->expense($house, $date($day), $payer, 'Gas', 'Gas elpiji 3 kg', 25000, $all);
            }

            foreach ($m['kitchen'] as [$day, $payer, $amount]) {
                $title = ['Belanja dapur: beras dan minyak', 'Belanja dapur: telur dan sabun cuci', 'Belanja dapur bulanan'][mt_rand(0, 2)];
                $this->expense($house, $date($day), $payer, 'Belanja Dapur', $title, $amount, $all);
            }
        }

        $this->settleAll($house, '2026-10-31', '2026-11-02');

        foreach ($this->suggestionsUntil($house, '2026-11-30') as $i => $suggestion) {
            if ($this->keyOf($suggestion['from']) === 'wildan') {
                $this->settle($house, $suggestion, '2026-12-01 20:00', 'rejected', '2026-12-02 07:45', 'Transfer patungan November');
            } else {
                $this->settle($house, $suggestion, '2026-12-01 '.(19 + $i).':00', 'confirmed', '2026-12-01 22:'.sprintf('%02d', $i * 5));
            }
        }

        $december = collect($this->suggestionsUntil($house, '2026-12-16'));
        $this->settle($house, $december->firstWhere('from', $this->users['dimas']->id), '2026-12-15 20:30', 'pending');
        $this->settle($house, $december->firstWhere('from', $this->users['sari']->id), '2026-12-16 08:10', 'pending', note: 'Lewat GoPay ya');
    }

    private function seedMulyosari(): void
    {
        $this->at('2026-09-30 10:00');
        $house = $this->createHouse('Kos Mulyosari Blok C', 'Jl. Mulyosari Blok C No. 7, Mulyorejo, Surabaya', 'MLY7CQ', 'bima',
            'Mandiri 1400012345678 a.n. Bima Saputra');

        $this->at('2026-09-30 12:00');
        $this->join($house, 'nadia');
        $this->at('2026-09-30 13:00');
        $this->join($house, 'fajar');

        $all = ['bima', 'nadia', 'fajar'];

        foreach ([10 => 'Oktober', 11 => 'November', 12 => 'Desember'] as $month => $name) {
            $date = fn (int $day) => sprintf('2026-%02d-%02d', $month, $day);
            $this->expense($house, $date(2), 'bima', 'Wifi', "Wifi {$name}", 150000, $all);
            $this->expense($house, $date(6), $month === 11 ? 'fajar' : 'nadia', 'Listrik', "Token listrik {$name}", [10 => 120000, 11 => 135000, 12 => 105000][$month], $all);
            $this->expense($house, $date(10), 'bima', 'Air & Galon', 'Isi ulang galon', 21000, $all);
        }

        $this->settleAll($house, '2026-10-31', '2026-11-03');
        $this->settleAll($house, '2026-11-30', '2026-12-02');
    }

    private function createHouse(string $name, string $address, string $code, string $treasurer, string $paymentInfo): House
    {
        $user = $this->users[$treasurer];

        $house = House::create([
            'name' => $name,
            'address' => $address,
            'invite_code' => $code,
            'payment_info' => $paymentInfo,
            'created_by' => $user->id,
        ]);

        $house->members()->attach($user->id, ['role' => 'bendahara', 'joined_at' => now()]);
        $house->log($user, "{$user->firstName()} membuat kos {$name}");

        return $house;
    }

    private function join(House $house, string $key): void
    {
        $user = $this->users[$key];
        $house->members()->attach($user->id, ['role' => 'anggota', 'joined_at' => now()]);
        $house->log($user, "{$user->firstName()} bergabung ke kos");
    }

    private function expense(House $house, string $date, string $payer, string $category, string $title, int $amount, array $participants, ?array $exact = null): void
    {
        $this->at($date.' '.sprintf('%02d:%02d', mt_rand(8, 21), mt_rand(0, 59)));
        $user = $this->users[$payer];
        $ids = array_map(fn ($key) => $this->users[$key]->id, $participants);

        $this->expenses->create($house, $user, [
            'title' => $title,
            'amount' => $amount,
            'category_id' => $this->categories[$category],
            'paid_by' => $user->id,
            'expense_date' => $date,
            'split_type' => $exact ? 'exact' : 'equal',
            'participants' => $ids,
            'shares' => $exact ? array_combine($ids, array_values($exact)) : [],
        ]);

        $house->log($user, "{$user->firstName()} menambahkan {$title} ".rupiah($amount));
    }

    private function settleAll(House $house, string $until, string $paidAt): void
    {
        foreach ($this->suggestionsUntil($house, $until) as $i => $suggestion) {
            $this->settle($house, $suggestion, "{$paidAt} ".(19 + $i).':00', 'confirmed', "{$paidAt} 22:".sprintf('%02d', $i * 5));
        }
    }

    private function settle(House $house, array $suggestion, string $paidAt, string $status, ?string $respondedAt = null, ?string $note = null): void
    {
        $this->at($paidAt);
        $from = User::find($suggestion['from']);
        $to = User::find($suggestion['to']);

        Settlement::create([
            'house_id' => $house->id,
            'from_user_id' => $from->id,
            'to_user_id' => $to->id,
            'amount' => $suggestion['amount'],
            'paid_at' => Carbon::parse($paidAt)->toDateString(),
            'note' => $note,
            'status' => $status,
            'responded_at' => $respondedAt,
        ]);
        $house->log($from, "{$from->firstName()} mencatat pembayaran ".rupiah($suggestion['amount'])." ke {$to->firstName()}");

        if ($respondedAt) {
            $this->at($respondedAt);
            $verb = $status === 'confirmed' ? 'menerima' : 'menolak';
            $house->log($to, "{$to->firstName()} {$verb} pembayaran ".rupiah($suggestion['amount'])." dari {$from->firstName()}");
        }
    }

    private function suggestionsUntil(House $house, string $date): array
    {
        return $this->balances->suggestions($this->balances->balancesFor($house, Carbon::parse($date)));
    }

    private function keyOf(int $userId): string
    {
        return array_search($userId, array_map(fn ($u) => $u->id, $this->users), true);
    }

    private function at(string $datetime): void
    {
        Carbon::setTestNow(Carbon::parse($datetime));
    }
}
