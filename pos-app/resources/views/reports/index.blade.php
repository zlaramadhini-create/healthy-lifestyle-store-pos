@extends('layouts.app')

@section('content')

<div class="space-y-5">

    {{-- HERO --}}
    <section
        class="bg-white
               border border-[#ECE8DF]
               rounded-[26px]
               shadow-sm
               px-8 py-5">

        <div class="flex items-center justify-between">

            <div>

                <span
                    class="inline-flex items-center
                           rounded-full
                           bg-[#EEF5E6]
                           px-4 py-2
                           text-[11px]
                           font-bold
                           uppercase
                           tracking-[2px]
                           text-[#76953B]">

                    Business Analytics

                </span>

                <h1
                    class="mt-2
                           text-[42px]
                           font-black
                           text-[#202020]">

                    Reports

                </h1>

                <p
                    class="mt-2
                           text-[15px]
                           leading-7
                           text-gray-500
                           max-w-lg">

                    Analyze sales performance, monitor revenue,
                    and review business insights.

                </p>

            </div>

        </div>

    </section>



    {{-- STATISTICS --}}

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">

        {{-- Today Sales --}}
        <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

            <p class="text-xs text-gray-500">

                Today's Sales

            </p>

            <h2 class="mt-1 text-[24px] font-bold text-[#76953B]">

                Rp {{ number_format($todaySales,0,',','.') }}

            </h2>

        </div>



        {{-- Today Transactions --}}
        <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

            <p class="text-xs text-gray-500">

                Transactions

            </p>

            <h2 class="mt-1 text-[28px] font-bold text-[#202020]">

                {{ $todayTransactions }}

            </h2>

        </div>



        {{-- Revenue --}}
        <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

            <p class="text-xs text-gray-500">

                Total Revenue

            </p>

            <h2 class="mt-1 text-[24px] font-bold text-[#76953B]">

                Rp {{ number_format($totalRevenue,0,',','.') }}

            </h2>

        </div>



        {{-- Low Stock --}}
        <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

            <p class="text-xs text-gray-500">

                Low Stock

            </p>

            <h2 class="mt-1 text-[28px] font-bold text-red-500">

                {{ $lowStock->count() }}

            </h2>

        </div>

    </div>



    <div class="grid lg:grid-cols-2 gap-6">


    {{-- BEST SELLER --}}

    <div
        class="bg-white
               border border-[#ECE8DF]
               rounded-[24px]
               shadow-sm
               p-6">

        <div class="flex items-center justify-between mb-6">

            <h2
                class="text-[26px]
                       font-bold
                       text-[#202020]">

                Best Seller

            </h2>

        </div>

        @if($bestSeller)

            <div class="flex items-center gap-5">

                <div
                    class="w-[95px]
                           h-[95px]
                           rounded-2xl
                           bg-[#F8F6F0]
                           flex
                           items-center
                           justify-center">

                    <img
                        src="{{ asset('images/products/' . \Illuminate\Support\Str::slug($bestSeller->name) . '.png') }}"
                        class="w-20 h-20 object-contain"
                        onerror="this.src='{{ asset('images/products/almond-milk.png') }}'">

                </div>

                <div class="flex-1">

                    <h3
                        class="text-[22px]
                               font-bold
                               text-[#202020]">

                        {{ $bestSeller->name }}

                    </h3>

                    <p class="mt-2 text-gray-500">

                        Best selling product

                    </p>

                    <div
                        class="mt-4
                               inline-flex
                               rounded-full
                               bg-[#EEF5E6]
                               px-4
                               py-2
                               text-[#76953B]
                               font-semibold">

                        Sold
                        {{ $bestSeller->transaction_details_sum_qty ?? 0 }}
                        Items

                    </div>

                    <h4
                        class="mt-5
                               text-[30px]
                               font-black
                               text-[#76953B]">

                        Rp {{ number_format($bestSeller->price,0,',','.') }}

                    </h4>

                </div>

            </div>

        @else

            <div
                class="rounded-xl
                       border
                       border-[#ECE8DF]
                       py-10
                       text-center
                       text-gray-500">

                No sales data available.

            </div>

        @endif

    </div>



    {{-- LOW STOCK --}}

    <div
        class="bg-white
               border border-[#ECE8DF]
               rounded-[24px]
               shadow-sm
               p-6">

        <div class="flex items-center justify-between mb-6">

            <h2
                class="text-[26px]
                       font-bold
                       text-[#202020]">

                Low Stock Alert

            </h2>

        </div>

        @forelse($lowStock as $product)

            <div
                class="flex
                       items-center
                       justify-between
                       py-4
                       border-b
                       last:border-0">

                <div class="flex items-center gap-4">

                    <div
                        class="w-14
                               h-14
                               rounded-xl
                               bg-[#F8F6F0]
                               flex
                               items-center
                               justify-center">

                        <img
                            src="{{ asset('images/products/' . \Illuminate\Support\Str::slug($product->name) . '.png') }}"
                            class="w-10 h-10 object-contain"
                            onerror="this.src='{{ asset('images/products/almond-milk.png') }}'">

                    </div>

                    <div>

                        <h3
                            class="font-bold
                                   text-[#202020]">

                            {{ $product->name }}

                        </h3>

                        <p
                            class="text-sm
                                   text-gray-500">

                            {{ $product->category->name }}

                        </p>

                    </div>

                </div>

                <span
                    class="rounded-full
                           bg-red-100
                           px-4
                           py-2
                           font-semibold
                           text-red-600">

                    {{ $product->stock }} Left

                </span>

            </div>

        @empty

            <div
                class="rounded-xl
                       border
                       border-[#ECE8DF]
                       py-10
                       text-center
                       text-gray-500">

                All products have sufficient stock.

            </div>

        @endforelse

    </div>

</div>


{{-- RECENT TRANSACTIONS --}}

    <section
        class="bg-white
               border border-[#ECE8DF]
               rounded-[24px]
               shadow-sm
               p-6">

        <div class="flex items-center justify-between mb-6">

            <h2
                class="text-[28px]
                       font-bold
                       text-[#202020]">

                Recent Transactions

            </h2>

            <span
                class="rounded-full
                       bg-[#EEF5E6]
                       px-4
                       py-2
                       text-xs
                       font-semibold
                       text-[#76953B]">

                Latest 5 Transactions

            </span>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead>

                    <tr
                        class="border-b
                               border-[#ECE8DF]
                               text-left">

                        <th class="py-4 font-semibold text-gray-500">

                            Invoice

                        </th>

                        <th class="py-4 font-semibold text-gray-500">

                            Payment

                        </th>

                        <th class="py-4 font-semibold text-gray-500">

                            Total

                        </th>

                        <th class="py-4 font-semibold text-gray-500">

                            Date

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($recentTransactions as $transaction)

                    <tr
                        class="border-b
                               border-[#F3F3F3]
                               hover:bg-[#FAFAFA]
                               transition">

                        <td class="py-5">

                            <span
                                class="font-semibold
                                       text-[#202020]">

                                {{ $transaction->invoice_number }}

                            </span>

                        </td>

                        <td>

                            <span
                                class="inline-flex
                                       rounded-full
                                       bg-[#EEF5E6]
                                       px-3
                                       py-1
                                       text-xs
                                       font-semibold
                                       text-[#76953B]">

                                {{ $transaction->payment_method }}

                            </span>

                        </td>

                        <td
                            class="font-bold
                                   text-[#76953B]">

                            Rp {{ number_format($transaction->total_price,0,',','.') }}

                        </td>

                        <td class="text-gray-500">

                            {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td
                            colspan="4"
                            class="py-10 text-center text-gray-500">

                            No recent transactions found.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection