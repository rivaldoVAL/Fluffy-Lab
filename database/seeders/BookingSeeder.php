<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Booking;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        Booking::insert([
            [
                'customer_id' => 1,
                'pet_id' => 1,
                'booking_date' => '2026-01-05',
                'notes' => 'Grooming lengkap',
            ],
            [
                'customer_id' => 2,
                'pet_id' => 2,
                'booking_date' => '2026-01-06',
                'notes' => 'Potong bulu',
            ],
            [
                'customer_id' => 3,
                'pet_id' => 3,
                'booking_date' => '2026-01-07',
                'notes' => 'Mandikan saja',
            ],
        ]);
    }
}
