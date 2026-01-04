<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pet;

class PetSeeder extends Seeder
{
    public function run(): void
    {
        Pet::insert([
            [
                'customer_id' => 1,
                'name' => 'Mocca',
                'type' => 'Anjing',
                'size' => 'Sedang',
                'breed' => 'Golden Retriever',
                'condition_notes' => 'Aktif',
            ],
            [
                'customer_id' => 2,
                'name' => 'Bingo',
                'type' => 'Anjing',
                'size' => 'Kecil',
                'breed' => 'Pomeranian',
                'condition_notes' => 'Sensitif',
            ],
            [
                'customer_id' => 3,
                'name' => 'Kitty',
                'type' => 'Kucing',
                'size' => 'Kecil',
                'breed' => 'Persia',
                'condition_notes' => 'Tenang',
            ],
        ]);
    }
}
