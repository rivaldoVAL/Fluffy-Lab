@extends('layouts.admin')

@section('content')
    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">

            <div class="mdc-layout-grid__cell--span-6">

                {{-- CARD --}}
                <div class="dashboard-box">

                    <h4 class="mb-4">Edit Pet</h4>

                    <form action="{{ route('pets.update', $pet->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Customer --}}
                        <div class="mb-4">
                            <select name="customer_id" class="pink-select" required>
                                <option value="">Pilih Customer</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"
                                        {{ $pet->customer_id == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Nama Pet --}}
                        <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                            <input type="text" name="name" class="mdc-text-field__input" value="{{ $pet->name }}"
                                required>
                            <div class="mdc-notched-outline">
                                <div class="mdc-notched-outline__leading"></div>
                                <div class="mdc-notched-outline__notch">
                                    <label class="mdc-floating-label">Nama Pet</label>
                                </div>
                                <div class="mdc-notched-outline__trailing"></div>
                            </div>
                        </div>

                        {{-- Jenis --}}
                        <div class="mb-4">
                            <select name="type" class="pink-select">
                                <option value="Anjing" {{ $pet->type == 'Anjing' ? 'selected' : '' }}>Anjing</option>
                                <option value="Kucing" {{ $pet->type == 'Kucing' ? 'selected' : '' }}>Kucing</option>
                            </select>
                        </div>

                        {{-- Ukuran --}}
                        <div class="mb-4">
                            <select name="size" class="pink-select">
                                <option value="Kecil" {{ $pet->size == 'Kecil' ? 'selected' : '' }}>Kecil</option>
                                <option value="Sedang" {{ $pet->size == 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                <option value="Besar" {{ $pet->size == 'Besar' ? 'selected' : '' }}>Besar</option>
                            </select>
                        </div>

                        {{-- Ras --}}
                        <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                            <input type="text" name="breed" class="mdc-text-field__input" value="{{ $pet->breed }}">
                            <div class="mdc-notched-outline">
                                <div class="mdc-notched-outline__leading"></div>
                                <div class="mdc-notched-outline__notch">
                                    <label class="mdc-floating-label">Ras</label>
                                </div>
                                <div class="mdc-notched-outline__trailing"></div>
                            </div>
                        </div>

                        {{-- Catatan --}}
                        <div class="mdc-text-field mdc-text-field--outlined mdc-text-field--textarea w-100 mb-4">
                            <textarea name="notes" class="mdc-text-field__input" rows="4">{{ $pet->notes }}</textarea>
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

                        <a href="{{ route('pets.index') }}" class="mdc-button mdc-button--outlined ml-2 btn-outline-pink">
                            <span class="mdc-button__label">Kembali</span>
                        </a>

                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
