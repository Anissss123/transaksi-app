<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Transaction::create([
            'code' => 'TRX001',
            'customer_name' => 'Andi',
            'total' => 100000,
            'date' => '2024-01-01'
        ]);

        Transaction::create([
            'code' => 'TRX002',
            'customer_name' => 'Budi',
            'total' => 150000,
            'date' => '2024-01-02'
        ]);

        Transaction::create([
            'code' => 'TRX003',
            'customer_name' => 'Citra',
            'total' => 200000,
            'date' => '2024-01-03'
        ]);

        Transaction::create([
            'code' => 'TRX004',
            'customer_name' => 'Dewi',
            'total' => 250000,
            'date' => '2024-01-04'
        ]);

        Transaction::create([
            'code' => 'TRX005',
            'customer_name' => 'Eka',
            'total' => 300000,
            'date' => '2024-01-05'
        ]);
    }
}