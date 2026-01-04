@extends('layouts.admin')

@section('content')
<div class="mdc-layout-grid">
    <div class="mdc-layout-grid__inner">

        <div class="mdc-layout-grid__cell--span-12">

            <h4 class="mb-3">Data Transaksi</h4>

            <div class="mdc-data-table w-100">
                <table class="mdc-data-table__table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Pet</th>
                            <th>Tanggal Booking</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($transactions as $trx)
                        <tr>
                            <td>{{ $trx->booking->customer->name }}</td>
                            <td>{{ $trx->booking->pet->name }}</td>
                            <td>{{ $trx->booking->booking_date }}</td>
                            <td>Rp {{ number_format($trx->amount,0,',','.') }}</td>

                            <td>
                                <span class="status-badge {{ $trx->status }}">
                                    {{ ucfirst($trx->status) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('transactions.edit', $trx->id) }}"
                                   class="mdc-button mdc-button--outlined btn-outline-pink">
                                    Edit
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>

        </div>
    </div>
</div>
@endsection