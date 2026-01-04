<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Pet;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            // SUMMARY
            'totalCustomers' => Customer::count(),
            'totalPets'      => Pet::count(),
            'totalBookings'  => Booking::count(),

            // BOOKING TERBARU
            'latestBookings' => Booking::with(['pet', 'customer'])
                ->orderBy('booking_date', 'desc')
                ->limit(5)
                ->get(),

            // PET TERBARU
            'latestPets' => Pet::with('customer')
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
