@extends('layouts.admin')

@section('content')
    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">

            <div class="mdc-layout-grid__cell--span-6">

                {{-- CARD --}}
                <div class="dashboard-box">

                    <h4 class="mb-4">Tambah Booking</h4>

                    <form action="{{ route('bookings.store') }}" method="POST">
                        @csrf

                        {{-- Pet --}}
                        <div class="mb-4">
                            <select name="pet_id" class="pink-select" required>
                                <option value="">Pilih Pet</option>
                                @foreach ($pets as $pet)
                                    <option value="{{ $pet->id }}">
                                        {{ $pet->name }} - {{ $pet->customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tanggal Booking --}}
                        <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                            <input type="date" name="booking_date" class="mdc-text-field__input" required>
                            <div class="mdc-notched-outline">
                                <div class="mdc-notched-outline__leading"></div>
                                <div class="mdc-notched-outline__notch">
                                    <label class="mdc-floating-label">Tanggal Booking</label>
                                </div>
                                <div class="mdc-notched-outline__trailing"></div>
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="mb-4">
                            <select name="status" class="pink-select" required>
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                                <option value="cancelled">Cancelled</option>
                            </select>
                        </div>

                        {{-- Catatan --}}
                        <div class="mdc-text-field mdc-text-field--outlined mdc-text-field--textarea w-100 mb-4">
                            <textarea name="notes" class="mdc-text-field__input" rows="4"></textarea>
                            <div class="mdc-notched-outline">
                                <div class="mdc-notched-outline__leading"></div>
                                <div class="mdc-notched-outline__notch">
                                    <label class="mdc-floating-label">Catatan</label>
                                </div>
                                <div class="mdc-notched-outline__trailing"></div>
                            </div>
                        </div>

                        {{-- BUTTON --}}
                        <button class="mdc-button mdc-button--raised btn-pink">
                            <span class="mdc-button__label">Simpan</span>
                        </button>

                        <a href="{{ route('bookings.index') }}"
                            class="mdc-button mdc-button--outlined ml-2 btn-outline-pink">
                            <span class="mdc-button__label">Kembali</span>
                        </a>

                    </form>

                </div>
            </div>
        </div>
    </div>
@endsection