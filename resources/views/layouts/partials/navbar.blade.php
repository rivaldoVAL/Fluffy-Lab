<header class="mdc-top-app-bar">
    <div class="mdc-top-app-bar__row">

        {{-- LEFT --}}
        <div class="mdc-top-app-bar__section mdc-top-app-bar__section--align-start">
            <button class="material-icons mdc-top-app-bar__navigation-icon mdc-icon-button sidebar-toggler">
                menu
            </button>
            <span class="mdc-top-app-bar__title">
                Greetings {{ auth()->user()->name ?? 'User' }}!  {{-- greeting rivaldo--}}
            </span>
        </div>

        {{-- RIGHT --}}
        <div class="mdc-top-app-bar__section mdc-top-app-bar__section--align-end mdc-top-app-bar__section-right">

            {{-- PROFILE --}}
            <div class="menu-button-container menu-profile">
                <button class="mdc-button mdc-menu-button" data-mdc-auto-init="MDCRipple">
                    <span class="d-flex align-items-center">
                        <span class="figure">
                            <img src="{{ asset('admin/assets/images/faces/face1.jpg') }}" class="user">
                        </span>
                        <span class="user-name">{{ auth()->user()->name ?? 'User' }}</span>
                    </span>
                </button>

                <div class="mdc-menu mdc-menu-surface" tabindex="-1">
                    <ul class="mdc-list" role="menu">
                        <li class="mdc-list-item" role="menuitem">
                            <i class="mdi mdi-settings-outline mr-2"></i> Settings
                        </li>
                        <li class="mdc-list-item" role="menuitem">
                            <i class="mdi mdi-logout-variant mr-2"></i>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link p-0">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- SETTINGS ICON --}}
            <div class="menu-button-container">
                <button class="mdc-button mdc-menu-button">
                    <i class="mdi mdi-settings"></i>
                </button>
            </div>

            {{-- NOTIFICATION --}}
            <div class="menu-button-container">
                <button class="mdc-button mdc-menu-button">
                    <i class="mdi mdi-bell"></i>
                </button>
            </div>

            {{-- MESSAGE --}}
            <div class="menu-button-container">
                <button class="mdc-button mdc-menu-button">
                    <i class="mdi mdi-email"></i>
                </button>
            </div>

        </div>
    </div>
</header>
