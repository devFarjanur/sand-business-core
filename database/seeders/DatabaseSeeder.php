<?php
namespace Database\Seeders;

use App\Models\{Customer, Purchase, Sale, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{DB, Hash};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'admin',
            'password' => Hash::make(env('ADMIN_PASSWORD', '12345678')),
        ]);

        // Dummy data: never in production, and never twice
        if (app()->isProduction() || Customer::exists() || Purchase::exists()) {
            return;
        }

        DB::transaction(function () {
            $this->seedPurchases();
            $this->seedSales($this->seedCustomers());
        });
    }

    private function seedPurchases(): void
    {
        $suppliers = ['Meghna Sand Traders', 'Padma Balu Ghat', 'Jamuna Enterprise', 'Sylhet Stone & Sand'];

        for ($i = 0; $i < 100; $i++) {
            $quantity = mt_rand(10, 18) * 100;
            $rate = mt_rand(37, 45);
            $total = $quantity * $rate;

            Purchase::create([
                'date' => today()->subDays($i < 3 ? 0 : mt_rand(1, 200))->toDateString(),
                'supplier' => $suppliers[$i % count($suppliers)],
                'quantity' => $quantity,
                'rate' => $rate,
                'total' => $total,
                'paid' => $i % 3 === 0 ? $total : intdiv($total, 2),
            ]);
        }
    }

    private function seedCustomers(): array
    {
        $first = ['Abdul', 'Rahim', 'Jahangir', 'Nasima', 'Mizanur', 'Shafiqul', 'Habib', 'Sumon', 'Farida', 'Kamal'];
        $last = ['Karim', 'Uddin', 'Alam', 'Begum', 'Rahman', 'Islam', 'Mia', 'Hossain', 'Sarker', 'Ahmed'];
        $areas = ['Mirpur', 'Uttara', 'Savar', 'Keraniganj', 'Tongi', 'Demra', 'Badda', 'Narayanganj'];

        $customers = [];
        for ($i = 0; $i < 120; $i++) {
            $customers[] = Customer::create([
                'name' => $first[$i % 10] . ' ' . $last[($i + intdiv($i, 10)) % 10],
                'address' => $areas[$i % count($areas)] . ', Dhaka',
                'mobile' => '017' . str_pad($i + 1, 8, '0', STR_PAD_LEFT),
            ]);
        }

        return $customers;
    }

    private function seedSales(array $customers): void
    {
        for ($i = 0; $i < 200; $i++) {
            $daysAgo = $i < 8 ? 0 : mt_rand(1, 180);
            $quantity = mt_rand(2, 10) * 50;
            $rate = mt_rand(48, 68);
            $total = $quantity * $rate;
            $half = intdiv($total, 2);

            // [days ago, amount]: full paid, two part payments, full due, one part payment
            $payments = match ($i % 4) {
                0 => [[$daysAgo, $total]],
                1 => [[$daysAgo, intdiv($total, 4)], [mt_rand(0, $daysAgo), intdiv($total, 4)]],
                2 => [[$daysAgo, 0]],
                3 => [[$daysAgo, $half]],
            };

            $paid = array_sum(array_column($payments, 1));
            $expected = $paid < $total ? today()->addDays(mt_rand(1, 30))->toDateString() : null;

            $sale = Sale::create([
                'customer_id' => $customers[$i % count($customers)]->id,
                'date' => today()->subDays($daysAgo)->toDateString(),
                'quantity' => $quantity,
                'rate' => $rate,
                'total' => $total,
                'paid' => $paid,
                'expected_date' => $expected,
                'notes' => 'Demo sale',
            ]);

            foreach ($payments as [$paidDaysAgo, $amount]) {
                $sale->payments()->create([
                    'date' => today()->subDays($paidDaysAgo)->toDateString(),
                    'amount' => $amount,
                    'next_date' => $expected,
                    'notes' => $amount > 0 ? 'Demo payment' : 'No payment, full due',
                ]);
            }
        }
    }
}