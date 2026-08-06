<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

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

<body class="bg-[#eef0f3] overflow-x-hidden min-h-screen">

    <!-- HEADER -->
    @include('layouts.header')

    <!-- Mobile Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden">
    </div>

    <!-- BODY -->
    <div class="flex overflow-x-hidden">

        <!-- SIDEBAR -->
        @include('layouts.sidebar')

        <!-- PAGE CONTENT -->
        <main id="mainContent" class="flex-1 min-w-0 p-3 sm:p-4 lg:p-6
    transition-transform duration-300">

            @if (session('success'))
                <div id="successAlert"
                    class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">

                    {{ session('success') }}

                </div>
            @endif

            @if (session('error'))
                <div id="errorAlert"
                    class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                    {{ session('error') }}

                </div>
            @endif

            @if ($errors->any())

                <div id="validationAlert"
                    class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                    <ul class="list-disc pl-5">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif

            @yield('content')

        </main>

    </div>

    <script>
        setTimeout(() => {

            document.getElementById('successAlert')?.remove();
            document.getElementById('errorAlert')?.remove();
            document.getElementById('validationAlert')?.remove();

        }, 3000);
    </script>

    @stack('scripts')

</body>

</html>
