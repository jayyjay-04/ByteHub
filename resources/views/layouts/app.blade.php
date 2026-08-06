<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <title>

        ByteHub

    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<script src="https://unpkg.com/html5-qrcode"></script>

<body class="bg-[#f7f9fc] font-sans h-screen overflow-hidden">

    <div class="flex flex-col h-screen">

        <!-- TOP HEADER -->

        @include('layouts.header')

        <!-- MAIN BODY -->

        <div class="flex flex-1 overflow-hidden">

            <!-- SIDEBAR -->

            @include('layouts.sidebar')

            <!-- PAGE CONTENT -->

            <main class="flex-1 overflow-y-auto p-6">

                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>
