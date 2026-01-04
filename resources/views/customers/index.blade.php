@extends('layouts.admin')

@section('content')
    <div class="mdc-layout-grid">
        <div class="mdc-layout-grid__inner">

            <div class="mdc-layout-grid__cell--span-12">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4>Data Customer</h4>

                    <a href="{{ route('customers.create') }}" class="mdc-button mdc-button--raised">
                        <span class="mdc-button__label">+ Tambah Customer</span>
                    </a>
                </div>


                {{-- SEARCH BAR --}}
                <form method="GET" action="{{ url()->current() }}" class="search-bar">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                        class="search-input">
                    <button type="submit" class="search-btn">Search</button>
                </form>




                {{-- MDC DATA TABLE --}}
                <div class="mdc-data-table w-100">
                    <table class="mdc-data-table__table">
                        <thead>
                            <tr class="mdc-data-table__header-row">
                                <th class="mdc-data-table__header-cell">Nama</th>
                                <th class="mdc-data-table__header-cell">Telepon</th>
                                <th class="mdc-data-table__header-cell">Email</th>
                                <th class="mdc-data-table__header-cell text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="mdc-data-table__content">
                            @foreach ($customers as $customer)
                                <tr class="mdc-data-table__row">
                                    <td class="mdc-data-table__cell">{{ $customer->name }}</td>
                                    <td class="mdc-data-table__cell">{{ $customer->phone }}</td>
                                    <td class="mdc-data-table__cell">{{ $customer->email }}</td>

                                    <td class="mdc-data-table__cell text-center">
                                        <div class="action-group">

                                            <a href="{{ route('customers.edit', $customer->id) }}" class="action-btn edit">
                                                <i class="material-icons">edit</i>
                                            </a>

                                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin hapus data ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="action-btn delete">
                                                    <i class="material-icons">delete</i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
@endsection
