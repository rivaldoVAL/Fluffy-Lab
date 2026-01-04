@extends('layouts.admin')

@section('content')
    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">

            <div class="mdc-layout-grid__cell--span-6">

                {{-- CARD --}}
                <div class="dashboard-box">

                    <h4 class="mb-4">Edit Booking</h4>

                    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Pet --}}
                        <div class="mb-4">
                            <select name="pet_id" class="pink-select" required>
                                <option value="">Pilih Pet</option>
                                @foreach ($pets as $pet)
                                    <option value="{{ $pet->id }}"
                                        {{ $booking->pet_id == $pet->id ? 'selected' : '' }}>
                                        {{ $pet->name }} - {{ $pet->customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Tanggal Booking --}}
                        <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                            <input type="date" name="booking_date" class="mdc-text-field__input"
                                value="{{ $booking->booking_date }}" required>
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
                            <select name="status" class="pink-select">
                                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>
                                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>
                            </select>
                        </div>

                        {{-- Catatan --}}
                        <div class="mdc-text-field mdc-text-field--outlined mdc-text-field--textarea w-100 mb-4">
                            <textarea name="notes" class="mdc-text-field__input" rows="4">{{ $booking->notes }}</textarea>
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
                            <span class="mdc-button__label">Update</span>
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
