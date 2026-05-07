<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-200 overflow-hidden">

<div class="flex h-screen">

    <!-- SIDEBAR -->
    <div class="fixed top-0 left-0 h-screen w-64 text-white flex flex-col"
         style="background-color:#00539B;">

        <!-- LOGO -->
        <div class="p-5 border-b flex items-center gap-3"
             style="border-color:#032289;">

            <h1 class="text-2xl font-bold tracking-wide">
                SHOE SYSTEM
            </h1>

        </div>

        <!-- MENU -->
        <ul class="p-6 space-y-2 flex-1 overflow-y-auto">

            @php
                $linkClass = "flex items-center gap-3 px-4 py-3 rounded-lg transition text-white hover:bg-white/20";
            @endphp

            <!-- SHOES -->
            <li>
                <a href="{{ route('shoes.index') }}"
                   class="{{ $linkClass }} {{ request()->routeIs('shoes.*') ? 'bg-white/20' : '' }}">
                    Shoes
                </a>
            </li>

            <!-- ORDERS -->
            <li>
                <a href="{{ route('orders.index') }}"
                   class="{{ $linkClass }} {{ request()->routeIs('orders.*') ? 'bg-white/20' : '' }}">
                    Orders
                </a>
            </li>

            <!-- PAYMENTS -->
            <li>
                <a href="{{ route('payments.index') }}"
                   class="{{ $linkClass }} {{ request()->routeIs('payments.*') ? 'bg-white/20' : '' }}">
                    Payments
                </a>
            </li>

        </ul>

        <!-- USER INFO -->
        <div class="p-6 border-t" style="border-color:#5E0F64;">

            <div class="text-sm opacity-70">Logged in as</div>
            <div class="font-semibold text-lg mt-1">
                {{ Auth::user()->name }}
            </div>

        </div>

    </div>

    <!-- MAIN AREA -->
    <div class="flex-1 ml-64 flex flex-col h-screen">

        <!-- TOP NAV -->
        <div class="flex-none bg-white border-b px-6 py-4 flex justify-end">

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                    Logout
                </button>
            </form>

        </div>

        <!-- CONTENT -->
        <div class="flex-1 overflow-y-auto p-6 bg-gray-100">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{ $slot }}

        </div>

    </div>

</div>

</body>
</html>