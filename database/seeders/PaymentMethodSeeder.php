<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            ['name' => 'Transfer Bank', 'code' => 'BANK_TRANSFER'],
            ['name' => 'E-Wallet',      'code' => 'EWALLET'],
            ['name' => 'QRIS',          'code' => 'QRIS'],
        ];

        foreach ($methods as $method) {
            // updateOrCreate biar aman kalau seeder dijalankan berkali-kali
            PaymentMethod::updateOrCreate(
                ['code' => $method['code']],
                ['name' => $method['name'], 'is_active' => true]
            );
        }
    }
}
