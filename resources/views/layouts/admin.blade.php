<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Fluffy Lab Admin</title>

    <!-- ================== VENDOR CSS ================== -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/css/vendor.bundle.base.css') }}">

    <!-- ================== PLUGIN CSS ================== -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/jvectormap/jquery-jvectormap.css') }}">

    <!-- ================== MDC ================== -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendors/mdc/material-components-web.min.css') }}">

    <!-- ================== TEMPLATE ================== -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/demo/style.css') }}">

    <!-- ================== CUSTOM ================== -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/custom.css') }}">

    <!-- ================== ICON ================== -->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
</head>

<body>

    <div class="body-wrapper">

        {{-- SIDEBAR --}}
        @include('layouts.partials.sidebar')

        <div class="main-wrapper mdc-drawer-app-content">

            {{-- NAVBAR --}}
            @include('layouts.partials.navbar')

            {{-- CONTENT --}}
            <div class="page-wrapper">
                @yield('content')
            </div>

        </div>
    </div>

    <!-- ================== JS (SEMUA DI BAWAH) ================== -->
    <script src="{{ asset('admin/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/mdc/material-components-web.min.js') }}"></script>

    <script src="{{ asset('admin/assets/vendors/chartjs/Chart.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/jvectormap/jquery-jvectormap.min.js') }}"></script>
    <script src="{{ asset('admin/assets/vendors/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>

    <script src="{{ asset('admin/assets/js/material.js') }}"></script>
    <script src="{{ asset('admin/assets/js/misc.js') }}"></script>

    {{-- DASHBOARD JS KHUSUS --}}
    @stack('scripts')

    <!-- ================== MDC SAFE INIT ================== -->
    <script>
        window.addEventListener('load', () => {
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {

                    // MDC DATA TABLE
                    document.querySelectorAll('.mdc-data-table').forEach(el => {
                        if (!el.__mdc) {
                            el.__mdc = new mdc.dataTable.MDCDataTable(el);
                        }
                    });

                    // MDC TEXT FIELD (HANYA INPUT TEXT)
                    document.querySelectorAll('.mdc-text-field').forEach(el => {
                        if (
                            !el.__mdc &&
                            !el.classList.contains('mdc-text-field--textarea') &&
                            !el.querySelector('select')
                        ) {
                            el.__mdc = new mdc.textField.MDCTextField(el);
                        }
                    });

                });
            });
        });
    </script>

    <script>
        document.body.classList.add('page-loading');
        window.addEventListener('load', () => {
            document.body.classList.remove('page-loading');
            document.body.classList.add('page-loaded');
        });
    </script>


</body>

</html>
