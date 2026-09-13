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

    <x-alert-error />

    <!-- HEADER -->
    @include('layouts.header')

    <!-- BODY -->
    <div class="bg-[#eef0f3] flex w-full min-w-0 overflow-x-hidden">

        <!-- SIDEBAR -->
        @include('layouts.sidebar')

        <!-- PAGE CONTENT -->
        <main id="mainContent"
            class="min-w-0 flex-1 max-w-full overflow-x-hidden p-3 sm:p-4 lg:p-6 transition-transform duration-300">

            <!-- PAGE CONTENT -->
            <div class="w-full min-w-0 max-w-full">

                @yield('content')

            </div>

        </main>

    </div>

    <script>
        setTimeout(() => {

            document.getElementById('successAlert')?.remove();

            document.getElementById('validationAlert')?.remove();

        }, 3000);
    </script>

    @stack('scripts')

</body>

</html>
