<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::insert([
            [
                'name' => 'Rivaldo',
                'phone' => '081234567890',
                'address' => 'Jakarta',
            ],
            [
                'name' => 'Melvin Filbert Karson',
                'phone' => '081298765432',
                'address' => 'Bandung',
            ],
            [
                'name' => 'Andi Saputra',
                'phone' => '082112223333',
                'address' => 'Surabaya',
            ],
        ]);
    }
}
