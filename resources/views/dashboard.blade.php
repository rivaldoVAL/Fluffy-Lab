@extends('layouts.admin')

@section('content')
    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">

            {{-- =====================
            SUMMARY CARDS
        ====================== --}}
            <div class="mdc-layout-grid__cell--span-4">
                <div class="dashboard-card">
                    <p>Total Customer</p>
                    <h2>{{ $totalCustomers }}</h2>
                </div>
            </div>

            <div class="mdc-layout-grid__cell--span-4">
                <div class="dashboard-card">
                    <p>Total Pet</p>
                    <h2>{{ $totalPets }}</h2>
                </div>
            </div>

            <div class="mdc-layout-grid__cell--span-4">
                <div class="dashboard-card">
                    <p>Total Booking</p>
                    <h2>{{ $totalBookings }}</h2>
                </div>
            </div>

            {{-- =====================
            BOOKING TERBARU
        ====================== --}}
            <div class="mdc-layout-grid__cell--span-6">
                <div class="dashboard-box">
                    <h5>📅 Booking Terbaru</h5>

                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Pet</th>
                                <th>Customer</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestBookings as $booking)
                                <tr>
                                    <td>{{ $booking->pet->name }}</td>
                                    <td>{{ $booking->customer->name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align:center;color:#aaa;">
                                        Belum ada booking
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- =====================
            PET TERBARU
        ====================== --}}
            <div class="mdc-layout-grid__cell--span-6">
                <div class="dashboard-box">
                    <h5>🐾 Pet Terbaru</h5>

                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Nama Pet</th>
                                <th>Jenis</th>
                                <th>Pemilik</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestPets as $pet)
                                <tr>
                                    <td>{{ $pet->name }}</td>
                                    <td>{{ ucfirst($pet->type) }}</td>
                                    <td>{{ $pet->customer->name }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" style="text-align:center;color:#aaa;">
                                        Belum ada pet
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- INFO HARGA JASA --}}
            <div class="mdc-layout-grid__cell--span-12">
                <div class="dashboard-box" style="border-left: 6px solid #ff8fa3;">
                    <h5>Informasi Harga Jasa</h5>

                    <div class="d-flex flex-column gap-2">
                        <div>
                            🐶 <strong>Anjing</strong>
                            <span style="float:right; font-weight:600; color:#ff6f91;">
                                Rp 150.000
                            </span>
                        </div>
                        <h3></h3>
                        <div>
                            🐱 <strong>Kucing</strong>
                            <span style="float:right; font-weight:600; color:#ff6f91;">
                                Rp 100.000
                            </span>
                        </div>
                    </div>

                    <small class="text-muted d-block mt-2">
                        * Harga otomatis diterapkan saat pembuatan data pet & booking
                    </small>
                </div>
            </div>

        </div>
    </div>
@endsection
