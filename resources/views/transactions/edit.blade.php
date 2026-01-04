@extends('layouts.admin')

@section('content')
<div class="mdc-layout-grid">
    <div class="mdc-layout-grid__inner">

        <div class="mdc-layout-grid__cell--span-6">

            <div class="dashboard-box">
                <h4 class="mb-4">Edit Transaksi</h4>

                <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Total --}}
                    <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                        <input type="number" name="amount" class="mdc-text-field__input"
                               value="{{ $transaction->amount }}" required>
                        <div class="mdc-notched-outline">
                            <div class="mdc-notched-outline__leading"></div>
                            <div class="mdc-notched-outline__notch">
                                <label class="mdc-floating-label">Total Harga</label>
                            </div>
                            <div class="mdc-notched-outline__trailing"></div>
                        </div>
                    </div>

                    {{-- Metode --}}
                    <div class="mb-4">
                        <select name="payment_method" class="pink-select">
                            <option value="cash" {{ $transaction->payment_method=='cash'?'selected':'' }}>Cash</option>
                            <option value="transfer" {{ $transaction->payment_method=='transfer'?'selected':'' }}>Transfer</option>
                        </select>
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <select name="status" class="pink-select">
                            <option value="unpaid" {{ $transaction->status=='unpaid'?'selected':'' }}>Unpaid</option>
                            <option value="paid" {{ $transaction->status=='paid'?'selected':'' }}>Paid</option>
                            <option value="cancelled" {{ $transaction->status=='cancelled'?'selected':'' }}>Cancelled</option>
                        </select>
                    </div>

                    <button class="mdc-button mdc-button--raised btn-pink">
                        <span class="mdc-button__label">Simpan</span>
                    </button>

                    <a href="{{ route('transactions.index') }}"
                       class="mdc-button mdc-button--outlined ml-2 btn-outline-pink">
                        Kembali
                    </a>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection