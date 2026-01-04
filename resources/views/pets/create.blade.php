@extends('layouts.admin')

@section('content')
<div class="mdc-layout-grid">
    <div class="mdc-layout-grid__inner">

        <div class="mdc-layout-grid__cell--span-6">

            <div class="dashboard-box">
                <h4 class="mb-4">Tambah Pet</h4>

                <form action="{{ route('pets.store') }}" method="POST">
                    @csrf

                    {{-- CUSTOMER --}}
                    <div class="mb-4">
                        <select name="customer_id" class="pink-select" required>
                            <option value="">Pilih Customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- NAMA PET --}}
                    <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                        <input type="text" name="name" class="mdc-text-field__input" required>
                        <div class="mdc-notched-outline">
                            <div class="mdc-notched-outline__leading"></div>
                            <div class="mdc-notched-outline__notch">
                                <label class="mdc-floating-label">Nama Pet</label>
                            </div>
                            <div class="mdc-notched-outline__trailing"></div>
                        </div>
                    </div>

                    {{-- JENIS --}}
                    <div class="mb-4">
                        <select name="type" class="pink-select" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Anjing">Anjing</option>
                            <option value="Kucing">Kucing</option>
                        </select>
                    </div>

                    {{-- UKURAN --}}
                    <div class="mb-4">
                        <select name="size" class="pink-select" required>
                            <option value="">Pilih Ukuran</option>
                            <option value="Kecil">Kecil</option>
                            <option value="Sedang">Sedang</option>
                            <option value="Besar">Besar</option>
                        </select>
                    </div>

                    {{-- RAS --}}
                    <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                        <input type="text" name="breed" class="mdc-text-field__input">
                        <div class="mdc-notched-outline">
                            <div class="mdc-notched-outline__leading"></div>
                            <div class="mdc-notched-outline__notch">
                                <label class="mdc-floating-label">Ras</label>
                            </div>
                            <div class="mdc-notched-outline__trailing"></div>
                        </div>
                    </div>

                    {{-- CATATAN --}}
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

                    <a href="{{ route('pets.index') }}"
                       class="mdc-button mdc-button--outlined ml-2 btn-outline-pink">
                        <span class="mdc-button__label">Kembali</span>
                    </a>

                </form>
            </div>

        </div>
    </div>
</div>
@endsection