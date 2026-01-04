<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class TransactionController extends Controller
{
    public function pay(Booking $booking)
    {
        // 🔒 pastikan booking punya transaksi
        if (!$booking->transaction) {
            return back()->with('error', 'Transaksi tidak ditemukan');
        }

        // ✅ update transaksi
        $booking->transaction->update([
            'status' => 'paid',
        ]);

        // ✅ update booking
        $booking->update([
            'status' => 'completed',
        ]);

        return back()->with('success', 'Pembayaran berhasil');
    }
}