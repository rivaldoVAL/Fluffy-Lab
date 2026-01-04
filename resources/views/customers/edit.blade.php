@extends('layouts.admin')

@section('content')
    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">
            <div class="mdc-layout-grid__cell--span-6">

                <div class="dashboard-box">
                    <h4 class="mb-4">Edit Customer</h4>

                    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nama --}}
                        <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                            <input type="text" name="name" class="mdc-text-field__input" value="{{ $customer->name }}"
                                required>
                            <div class="mdc-notched-outline">
                                <div class="mdc-notched-outline__leading"></div>
                                <div class="mdc-notched-outline__notch">
                                    <label class="mdc-floating-label">Nama</label>
                                </div>
                                <div class="mdc-notched-outline__trailing"></div>
                            </div>
                        </div>

                        {{-- No HP --}}
                        <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                            <input type="text" name="phone" class="mdc-text-field__input"
                                value="{{ $customer->phone }}">
                            <div class="mdc-notched-outline">
                                <div class="mdc-notched-outline__leading"></div>
                                <div class="mdc-notched-outline__notch">
                                    <label class="mdc-floating-label">No HP</label>
                                </div>
                                <div class="mdc-notched-outline__trailing"></div>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="mdc-text-field mdc-text-field--outlined w-100 mb-4">
                            <input type="email" name="email" class="mdc-text-field__input"
                                value="{{ $customer->email }}">
                            <div class="mdc-notched-outline">
                                <div class="mdc-notched-outline__leading"></div>
                                <div class="mdc-notched-outline__notch">
                                    <label class="mdc-floating-label">Email</label>
                                </div>
                                <div class="mdc-notched-outline__trailing"></div>
                            </div>
                        </div>

                        {{-- Alamat --}}
                        <div class="mdc-text-field mdc-text-field--outlined mdc-text-field--textarea w-100 mb-4">
                            <textarea name="address" class="mdc-text-field__input" rows="4">{{ $customer->address }}</textarea>
                            <div class="mdc-notched-outline">
                                <div class="mdc-notched-outline__leading"></div>
                                <div class="mdc-notched-outline__notch">
                                    <label class="mdc-floating-label">Alamat</label>
                                </div>
                                <div class="mdc-notched-outline__trailing"></div>
                            </div>
                        </div>

                        <button class="mdc-button mdc-button--raised btn-pink">
                            <span class="mdc-button__label">Update</span>
                        </button>

                        <a href="{{ route('customers.index') }}"
                            class="mdc-button mdc-button--outlined ml-2 btn-outline-pink">
                            <span class="mdc-button__label">Kembali</span>
                        </a>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
