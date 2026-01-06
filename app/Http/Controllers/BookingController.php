<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pet;
use App\Models\Transaction;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * LIST + SEARCH
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $bookings = Booking::with(['pet.customer', 'transaction'])
            ->when($search, function ($query, $search) {
                $query->whereHas('pet', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('pet.customer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('status', 'like', "%{$search}%");
            })
            ->orderBy('booking_date', 'desc')
            ->paginate(10);

        return view('bookings.index', compact('bookings', 'search'));
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        $pets = Pet::with('customer')->get();
        return view('bookings.create', compact('pets'));
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pet_id'       => 'required|exists:pets,id',
            'booking_date' => 'required|date',
            'notes'        => 'nullable|string',
        ]);

        $pet = Pet::with('customer')->findOrFail($validated['pet_id']);

        // ✅ CREATE BOOKING (STATUS DEFAULT: PENDING)
        $booking = Booking::create([
            'customer_id'  => $pet->customer_id,
            'pet_id'       => $pet->id,
            'booking_date' => $validated['booking_date'],
            'status'       => 'pending',
            'notes'        => $validated['notes'] ?? null,
            'total_price'  => $pet->price,
        ]);

        // ✅ AUTO CREATE TRANSACTION
        Transaction::create([
            'booking_id'     => $booking->id,
            'amount'         => $pet->price,
            'payment_method' => 'cash',
            'status'         => 'unpaid',
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dibuat');
    }

    /**
     * FORM EDIT
     */
    public function edit(Booking $booking)
    {
        $pets = Pet::with('customer')->get();
        return view('bookings.edit', compact('booking', 'pets'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'pet_id'       => 'required|exists:pets,id',
            'booking_date' => 'required|date',
            'status'       => 'required|in:pending,completed', // ❌ cancelled DIHAPUS
            'notes'        => 'nullable|string',
        ]);

        $pet = Pet::with('customer')->findOrFail($validated['pet_id']);

        $booking->update([
            'customer_id'  => $pet->customer_id,
            'pet_id'       => $pet->id,
            'booking_date' => $validated['booking_date'],
            'status'       => $validated['status'],
            'notes'        => $validated['notes'] ?? null,
            'total_price'  => $pet->price,
        ]);

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil diupdate');
    }

    /**
     * DELETE
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking berhasil dihapus');
    }
}
