@extends('layouts.admin')

@section('content')
<div class="mdc-layout-grid">
    <div class="mdc-layout-grid__inner">

        <div class="mdc-layout-grid__cell--span-12">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4>Booking Grooming</h4>

                <a href="{{ route('bookings.create') }}"
                   class="mdc-button mdc-button--raised btn-pink d-flex align-items-center gap-2">
                    <i class="material-icons">add</i>
                    <span>Booking Baru</span>
                </a>
            </div>

            {{-- SEARCH --}}
            <form method="GET" action="{{ url()->current() }}" class="search-bar mb-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search..."
                    class="search-input"
                >
                <button type="submit" class="search-btn">Search</button>
            </form>

            {{-- TABLE --}}
            <div class="mdc-data-table w-100">
                <table class="mdc-data-table__table">
                    <thead>
                        <tr class="mdc-data-table__header-row">
                            <th class="mdc-data-table__header-cell">Pet</th>
                            <th class="mdc-data-table__header-cell">Customer</th>
                            <th class="mdc-data-table__header-cell">Tanggal</th>
                            <th class="mdc-data-table__header-cell">Total</th>
                            <th class="mdc-data-table__header-cell">Status Booking</th>
                            <th class="mdc-data-table__header-cell">Pembayaran</th>
                            <th class="mdc-data-table__header-cell text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="mdc-data-table__content">
                        @forelse ($bookings as $booking)
                            <tr class="mdc-data-table__row">

                                {{-- PET --}}
                                <td class="mdc-data-table__cell">
                                    {{ $booking->pet->name ?? '-' }}
                                </td>

                                {{-- CUSTOMER --}}
                                <td class="mdc-data-table__cell">
                                    {{ $booking->pet->customer->name ?? '-' }}
                                </td>

                                {{-- TANGGAL --}}
                                <td class="mdc-data-table__cell">
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                </td>

                                {{-- TOTAL --}}
                                <td class="mdc-data-table__cell">
                                    Rp {{ number_format($booking->total_price ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- STATUS BOOKING --}}
                                <td class="mdc-data-table__cell">
                                    @if ($booking->status === 'completed')
                                        <span class="badge badge-success">Completed</span>
                                    @elseif ($booking->status === 'cancelled')
                                        <span class="badge badge-danger">Cancelled</span>
                                    @else
                                        <span class="badge badge-warning">Pending</span>
                                    @endif
                                </td>

                                {{-- STATUS TRANSAKSI --}}
                                <td class="mdc-data-table__cell">
                                    @if ($booking->transaction?->status === 'paid')
                                        <span class="badge badge-success">Paid</span>
                                    @elseif ($booking->transaction)
                                        {{-- 🔥 KLIK UNTUK BAYAR --}}
                                        <form action="{{ route('bookings.pay', $booking->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Tandai transaksi sebagai PAID?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="badge badge-warning border-0">
                                                Unpaid (Klik)
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge badge-secondary">No Transaction</span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="mdc-data-table__cell text-center">
                                    <div class="action-group">

                                        <a href="{{ route('bookings.edit', $booking->id) }}"
                                           class="action-btn edit">
                                            <i class="material-icons">edit</i>
                                        </a>

                                        <form action="{{ route('bookings.destroy', $booking->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin hapus booking?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="action-btn delete">
                                                <i class="material-icons">delete</i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Tidak ada data booking
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $bookings->links() }}
            </div>

        </div>
    </div>
</div>
@endsection