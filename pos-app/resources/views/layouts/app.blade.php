<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>Healthy Lifestyle Store</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200;300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-[#F7F7F4]">

<div class="flex min-h-screen">

    {{-- Sidebar --}}

    @include('layouts.sidebar')

    {{-- Main Area --}}

    <div class="flex-1 flex flex-col">

        {{-- Topbar --}}

        @include('layouts.topbar')

        {{-- Content --}}

        <main class="flex-1 w-full max-w-[1180px] mx-auto px-6 pt-4 pb-8 overflow-y-auto">
              
            @yield('content')

        </main>

    </div>

</div>

</body>

</html>