<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Google Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body
        class="antialiased bg-[#F6F3EC]"
        style="font-family: 'Plus Jakarta Sans', sans-serif;">
        
        <div class="min-h-screen flex items-center justify-center gap-8 px-6">
        <div class="text-center mb-8">

            <div class="w-20 h-20 rounded-3xl bg-[#7DA14B] flex items-center justify-center mx-auto">

                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="Logo"
                    class="w-12 h-12">

            </div>

            <h1 class="mt-5 text-2xl font-black text-[#355E2B] leading-tight">

                Healthy Lifestyle Store

            </h1>

            <p class="mt-2 text-[#6B7280]">

                Smart POS Dashboard

            </p>

        </div>

            <div class="w-full max-w-xl rounded-[30px] bg-white px-8 py-8 shadow-xl border border-[#ECE8DF]">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
