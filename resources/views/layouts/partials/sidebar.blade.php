<aside class="mdc-drawer mdc-drawer--dismissible mdc-drawer--open">

    {{-- LOGO & GAMBAR --}}
    <div class="mdc-drawer__header sidebar-logo">
        <a href="{{ route('dashboard') }}" class="brand-logo">
            <img src="{{ asset('admin/assets/images/fluffy.png') }}" alt="Fluffy Lab" class="sidebar-logo-img">
        </a>
    </div>

    <div class="mdc-drawer__content">

        <div class="user-info">
            <p class="name">{{ auth()->user()->name }}</p>
            <p class="email" title="{{ auth()->user()->email }}">
                {{ \Illuminate\Support\Str::limit(auth()->user()->email, 22) }}
            </p>
        </div>

        <div class="mdc-list-group">
            <nav class="mdc-list mdc-drawer-menu">

                <div class="mdc-list-item mdc-drawer-item">
                    <a class="mdc-drawer-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                        href="{{ route('dashboard') }}">
                        <i class="material-icons mdc-drawer-item-icon">home</i>
                        Dashboard
                    </a>
                </div>

                <div class="mdc-list-item mdc-drawer-item">
                    <a class="mdc-drawer-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                        href="{{ route('customers.index') }}">
                        <i class="material-icons mdc-drawer-item-icon">people</i>
                        Customer
                    </a>
                </div>

                <div class="mdc-list-item mdc-drawer-item">
                    <a class="mdc-drawer-link {{ request()->routeIs('pets.*') ? 'active' : '' }}"
                        href="{{ route('pets.index') }}">
                        <i class="material-icons mdc-drawer-item-icon">pets</i>
                        Pet
                    </a>
                </div>

                <div class="mdc-list-item mdc-drawer-item">
                    <a class="mdc-drawer-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}"
                        href="{{ route('bookings.index') }}">
                        <i class="material-icons mdc-drawer-item-icon">event</i>
                        Booking
                    </a>
                </div>

            </nav>
        </div>
    </div>
</aside>
