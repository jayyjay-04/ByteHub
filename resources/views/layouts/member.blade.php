<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

<title>
    @yield('title', 'ByteHub')
</title>

@vite(['resources/css/app.css', 'resources/js/app.js'])

<!-- HEADER -->
@include('layouts.header')

<!-- Mobile Overlay -->
<div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-black/40 lg:hidden">
</div>

<!-- BODY -->
<div class="flex w-full min-w-0 overflow-x-hidden">

    <!-- SIDEBAR -->
    @include('layouts.sidebar')

    <!-- PAGE CONTENT -->
    <main id="mainContent"
        class="min-w-0 flex-1 max-w-full overflow-x-hidden p-3 sm:p-4 lg:p-6 transition-transform duration-300">

        <!-- SUCCESS ALERT -->
        @if (session('success'))
            <div id="successAlert"
                class="mb-5 w-full min-w-0 overflow-hidden rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700 break-words">
                {{ session('success') }}
            </div>
        @endif

        <!-- ERROR ALERT -->
        @if (session('error'))
            <div id="errorAlert"
                class="mb-5 w-full min-w-0 overflow-hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 break-words">
                {{ session('error') }}
            </div>
        @endif

        <!-- VALIDATION ALERT -->
        @if ($errors->any())
            <div id="validationAlert"
                class="mb-5 w-full min-w-0 overflow-hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                <ul class="list-disc space-y-1 pl-5 break-words">
                    @foreach ($errors->all() as $error)
                        <li class="break-words">
                            {{ $error }}
                        </li>
                    @endforeach
                </ul>

            </div>
        @endif

        <!-- PAGE CONTENT -->
        <div class="w-full min-w-0 max-w-full">
            @yield('content')
        </div>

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
