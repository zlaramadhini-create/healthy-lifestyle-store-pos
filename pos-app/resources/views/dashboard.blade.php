@extends('layouts.app')

@section('content')

<div class="space-y-5">

    <section
            class="relative overflow-hidden rounded-[36px] bg-gradient-to-r from-[#F6F3EC] to-[#FAF9F6] px-10 py-4">

    <div class="grid grid-cols-[1.15fr_0.85fr] items-center gap-8">

        {{-- LEFT --}}
        <div>

            <span
                class="inline-flex items-center rounded-full
                    bg-[#EEF5E6]
                    px-6 py-2.5
                    text-[15px]
                    font-bold
                    tracking-[2px]
                    uppercase
                    text-[#76953B]">

                Healthy Lifestyle Store

            </span>

            <h1
                class="mt-6
                    text-[68px]
                    leading-[74px]
                    font-black
                    tracking-[-2px]
                    text-[#202020]">

                Smart POS<br>

                <span class="text-[#76953B]">

                    Dashboard

                </span>

            </h1>

            <p
                class="mt-5
                    max-w-2xl
                    text-[19px]
                    leading-9
                    text-[#6B7280]">

                Manage products, monitor daily sales, organize inventory,
                and track business performance in one modern dashboard.

            </p>


            <div class="mt-8 flex gap-5">

                <a
                    href="{{ route('pos.index') }}"
                    class="rounded-xl bg-[#76953B] px-8 py-4 text-lg font-semibold text-white hover:bg-[#688533] transition">

                    New Transaction

                </a>

            </div>

        </div>

            {{-- RIGHT --}}
            <div class="flex justify-center items-start pt-8">

                <img
                    src="{{ asset('images/dashboard/dashboard-hero.png') }}"
                    class="w-[470px] object-contain"
                    alt="Hero">

            </div>

        </div>

    </section>


        {{-- Statistics Cards --}}

        <section class="grid grid-cols-5 gap-6">

            {{-- Sales --}}
            <div class="bg-white rounded-[28px] px-7 py-6 shadow-sm border border-[#ECE8DF]">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Total Sales Today
                        </p>

                        <h2 class="text-[30px] font-bold mt-4">
                            Rp {{ number_format($todaySales,0,',','.') }}
                        </h2>

                        <p class="text-[#76953B] text-sm mt-3">
                            ↑ 18.5% from yesterday
                        </p>

                    </div>

                    <div class="w-[68px] h-[68px] rounded-full bg-[#EEF5E6] flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.8"
                            stroke="currentColor"
                            class="w-7 h-7 text-[#76953B]">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 8c-2.21 0-4 1.12-4 2.5S9.79 13 12 13s4 1.12 4 2.5S14.21 18 12 18m0-10V6m0 12v-2"/>

                        </svg>

                    </div>

                </div>

            </div>

            {{-- Transactions --}}

            <div class="bg-white rounded-[28px] px-7 py-6 shadow-sm border border-[#ECE8DF]">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Total Transactions
                        </p>

                        <h2 class="text-[30px] font-bold mt-4">
                            {{ $todayTransactions }}
                        </h2>

                        <p class="text-[#76953B] text-sm mt-3">
                            ↑ 12% from yesterday
                        </p>

                    </div>

                    <div class="w-[68px] h-[68px] rounded-full bg-[#EEF5E6] flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.8"
                             stroke="currentColor"
                             class="w-7 h-7 text-[#76953B]">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M7.5 3.75h7.5l3 3v13.5H7.5a1.5 1.5 0 01-1.5-1.5V5.25a1.5 1.5 0 011.5-1.5zm3 6h4.5m-4.5 3h4.5m-4.5 3h3"/>

                        </svg>

                    </div>

                </div>

            </div>

            {{-- Products --}}

            <div class="bg-white rounded-[28px] px-7 py-6 shadow-sm border border-[#ECE8DF]">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Total Products
                        </p>

                        <h2 class="text-[30px] font-bold mt-4">
                            {{ $totalProducts }}
                        </h2>

                        <p class="text-[#76953B] text-sm mt-3">
                            Active products
                        </p>

                    </div>

                    <div class="w-[68px] h-[68px] rounded-full bg-[#EEF5E6] flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.8"
                             stroke="currentColor"
                             class="w-7 h-7 text-[#76953B]">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M5.25 7.5h13.5l-.75 12a1.5 1.5 0 01-1.497 1.406H7.497A1.5 1.5 0 016 19.5l-.75-12zM9 7.5V6a3 3 0 016 0v1.5"/>

                        </svg>

                    </div>

                </div>

            </div>

            {{-- Categories --}}

            <div class="bg-white rounded-[28px] px-7 py-6 shadow-sm border border-[#ECE8DF]">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Total Categories
                        </p>

                        <h2 class="text-[30px] font-bold mt-4">
                            {{ $totalCategories }}
                        </h2>

                        <p class="text-[#76953B] text-sm mt-3">
                            Active categories
                        </p>

                    </div>

                    <div class="w-[68px] h-[68px] rounded-full bg-[#EEF5E6] flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.8"
                             stroke="currentColor"
                             class="w-7 h-7 text-[#76953B]">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M3.75 3.75h6v6h-6v-6zm10.5 0h6v6h-6v-6zm-10.5 10.5h6v6h-6v-6zm10.5 0h6v6h-6v-6z"/>

                        </svg>

                    </div>

                </div>

            </div>

            {{-- Low Stock --}}

            <div class="bg-white rounded-[28px] px-7 py-6 shadow-sm border border-[#ECE8DF]">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-gray-500 text-sm">
                            Low Stock Items
                        </p>

                        <h2 class="text-[30px] font-bold text-red-500 mt-4">
                            {{ $lowStock }}
                        </h2>

                        <p class="text-red-500 text-sm mt-3">
                            Need attention
                        </p>

                    </div>

                    <div class="w-[68px] h-[68px] rounded-full bg-red-100 flex items-center justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.8"
                            stroke="currentColor"
                            class="w-7 h-7 text-red-500">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v3.75m0 3h.008"/>

                        </svg>

                    </div>

                </div>

            </div>

        </section>

        <div class="grid grid-cols-2 gap-8 mt-8">

        {{-- Top Selling Products --}}

        <div class="bg-white rounded-[30px] shadow-sm border border-[#ECE8DF] p-8">

            <div class="flex justify-between items-center mb-8">

                <h2 class="text-[28px] font-bold">
                    Top Selling Products
                </h2>

                <a href="{{ route('reports.index') }}"
                   class="px-5 py-2 rounded-xl border border-[#E5DED2] text-sm font-medium hover:bg-[#F8F8F8] transition">

                    View All

                </a>

            </div>

            @php
                $maxSold = $bestSeller->first()?->total_qty ?? 1;
            @endphp

            @foreach($bestSeller as $product)
            

            <div class="flex items-center gap-4 py-4 border-b last:border-0">

                <img
                   src="{{ asset('images/products/'.Str::slug($product->product?->name ?? 'almond-milk').'.png') }}"
                   onerror="this.src='{{ asset('images/products/almond-milk.png') }}'"
                   class="w-16 h-16 rounded-xl object-cover">

                <div class="flex-1">

                    <h3 class="font-semibold">

                        {{ $product->product?->name ?? '-' }}

                    </h3>

                    <div class="mt-2 h-3 rounded-full bg-gray-200">

                        <div
                            class="h-3 rounded-full bg-[#76953B]"
                            style="width:{{ round(($product->total_qty / $maxSold) * 100, 1) }}%">
                        </div>

                    </div>

                </div>

                        <span class="ml-auto text-sm font-semibold text-[#76953B]">
                            {{ $product->total_qty }} sold
                        </span>

            </div>

            @endforeach

        </div>

        {{-- Stock Overview --}}

        <div class="bg-white rounded-[30px] shadow-sm border border-[#ECE8DF] p-8">

            <div class="flex justify-between items-center mb-8">

                <h2 class="text-[28px] font-bold">

                    Stock Overview

                </h2>

                <a href="{{ route('products.index') }}"
                   class="px-5 py-2 rounded-xl border border-[#E5DED2] text-sm font-medium hover:bg-[#F8F8F8] transition">

                    View All

                </a>

            </div>

            @foreach($lowStocks as $item)

            <div class="flex items-center gap-4 py-4 border-b last:border-0">

                <img
                    src="{{ asset('images/products/'.Str::slug($item->name).'.png') }}"
                    onerror="this.src='{{ asset('images/products/almond-milk.png') }}'"
                    class="w-16 h-16 rounded-xl object-cover">

                <div class="flex-1">

                    <h3 class="font-semibold">

                        {{ $item->name }}

                    </h3>

                </div>

                <span
                    class="px-4 py-2 rounded-full font-semibold
                          {{ $item->stock <= 5
                          ? 'bg-red-100 text-red-600'
                          : 'bg-[#EEF5E6] text-[#76953B]' }}">

                    Stock: {{ $item->stock }}

                </span>

            </div>

            @endforeach

        </div>

    </div>

@endsection