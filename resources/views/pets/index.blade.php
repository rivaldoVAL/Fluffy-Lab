@extends('layouts.admin')

@section('content')
<div class="mdc-layout-grid">
    <div class="mdc-layout-grid__inner">

        <div class="mdc-layout-grid__cell--span-12">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Data Pet</h4>

                <a href="{{ route('pets.create') }}" class="mdc-button mdc-button--raised btn-pink">
                    <span class="mdc-button__label">+ Tambah Pet</span>
                </a>
            </div>

            {{-- SEARCH BAR --}}
            <form method="GET" action="{{ url()->current() }}" class="search-bar">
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
                            <th class="mdc-data-table__header-cell">Nama Pet</th>
                            <th class="mdc-data-table__header-cell">Jenis</th>
                            <th class="mdc-data-table__header-cell">Ukuran</th>
                            <th class="mdc-data-table__header-cell">Ras</th>
                            <th class="mdc-data-table__header-cell">Harga</th>
                            <th class="mdc-data-table__header-cell">Pemilik</th>
                            <th class="mdc-data-table__header-cell text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="mdc-data-table__content">
                        @forelse ($pets as $pet)
                            <tr class="mdc-data-table__row">

                                {{-- Nama --}}
                                <td class="mdc-data-table__cell">
                                    {{ $pet->name }}
                                </td>

                                {{-- Jenis --}}
                                <td class="mdc-data-table__cell">
                                    {{ ucfirst($pet->type) }}
                                </td>

                                {{-- Ukuran --}}
                                <td class="mdc-data-table__cell">
                                    {{ $pet->size ?? '-' }}
                                </td>

                                {{-- Ras --}}
                                <td class="mdc-data-table__cell">
                                    {{ $pet->breed ?? '-' }}
                                </td>

                                {{-- Harga --}}
                                <td class="mdc-data-table__cell">
                                    Rp {{ number_format($pet->price ?? 0, 0, ',', '.') }}
                                </td>

                                {{-- Pemilik --}}
                                <td class="mdc-data-table__cell">
                                    {{ $pet->customer->name ?? '-' }}
                                </td>

                                {{-- Aksi --}}
                                <td class="mdc-data-table__cell text-center">
                                    <div class="action-group">

                                        <a href="{{ route('pets.edit', $pet->id) }}" class="action-btn edit">
                                            <i class="material-icons">edit</i>
                                        </a>

                                        <form
                                            action="{{ route('pets.destroy', $pet->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin hapus pet ini?')"
                                        >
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
                                    Tidak ada data pet
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if(method_exists($pets, 'links'))
                <div class="mt-3">
                    {{ $pets->links() }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection