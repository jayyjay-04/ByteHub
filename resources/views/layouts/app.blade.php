<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <title>
        @yield('title', 'ByteHub')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-[#eef0f3]">

    <!-- HEADER -->
    @include('layouts.header')

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden">
    </div>

    <!-- BODY -->
    <div class="flex w-full min-w-0 overflow-x-hidden">

        <!-- SIDEBAR -->
        @include('layouts.sidebar')

        <!-- PAGE CONTENT -->
        <main id="mainContent"
            class="min-w-0 flex-1 max-w-full overflow-x-hidden p-3 sm:p-4 lg:p-6 transition-transform duration-300">

            <div class="w-full min-w-0 max-w-full">
                @yield('content')
            </div>

        </main>

    </div>

    <script>
        /*
                |--------------------------------------------------------------------------
                | Close Sidebar When Clicking Overlay
                |--------------------------------------------------------------------------
                */

        document.addEventListener('DOMContentLoaded', function() {

            const sidebarOverlay = document.getElementById('sidebarOverlay');

            if (sidebarOverlay) {

                sidebarOverlay.addEventListener('click', function() {

                    if (typeof closeSidebar === 'function') {

                        closeSidebar();

                    }

                });

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Auto Remove Alerts
        |--------------------------------------------------------------------------
        */

        setTimeout(() => {

            document.getElementById('successAlert')?.remove();

            document.getElementById('errorAlert')?.remove();

            document.getElementById('validationAlert')?.remove();

        }, 3000);
    </script>

    @stack('scripts')

</body>

</html>
