<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sari-sari Store Inventory System</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #0f172a !important;
            color: #e2e8f0;
        }

        main {
            background: #0f172a;
            min-height: calc(100vh - 100px);
        }

        header {
            background: #1e293b !important;
            border-color: #334155 !important;
        }

        .bg-white {
            background-color: #1e293b !important;
        }

        .bg-slate-50 {
            background-color: #273449 !important;
        }

        .bg-slate-100 {
            background-color: #334155 !important;
        }

        .text-slate-800,
        .text-slate-700 {
            color: #f1f5f9 !important;
        }

        .text-slate-600,
        .text-slate-500 {
            color: #cbd5e1 !important;
        }

        .border-slate-200,
        .border-slate-100 {
            border-color: #334155 !important;
        }

        .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        .divide-slate-200 > :not([hidden]) ~ :not([hidden]) {
            border-color: #334155 !important;
        }

        input, select, textarea {
            background-color: #0f172a !important;
            color: #f8fafc !important;
            border-color: #475569 !important;
        }

        input::placeholder,
        textarea::placeholder {
            color: #94a3b8 !important;
        }

        table tbody tr:hover {
            background-color: #334155 !important;
        }
    </style>
</head>

<body class="font-sans antialiased">

    <div class="min-h-screen flex">

        <aside class="w-64 shrink-0 bg-slate-900 text-white min-h-screen">
            @include('layouts.navigation')
        </aside>

        <div class="flex-1 min-w-0">

            <header class="border-b px-6 py-5">

                <div class="flex flex-wrap items-center justify-between gap-4">

                    <div>
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>

                    <div class="text-sm text-slate-300">
                        Welcome, {{ Auth::user()->name }}
                    </div>

                </div>

                <div class="flex items-center gap-3 mt-5">

                    <button
                        type="button"
                        onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href = '{{ route('dashboard') }}'; }"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-600 transition font-medium text-sm">
                        <span>&larr;</span>
                        Back
                    </button>

                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-sm">
                        <span>⌂</span>
                        Dashboard
                    </a>

                </div>

            </header>

            <main class="p-6 lg:p-8">
                {{ $slot }}
            </main>

        </div>
    </div>

</body>
</html>