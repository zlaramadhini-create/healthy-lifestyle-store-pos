@extends('layouts.app')

@section('content')

<div class="space-y-5">

    {{-- HERO --}}
    <section
        class="bg-white
               border border-[#ECE8DF]
               rounded-[26px]
               shadow-sm
               px-8
               py-5">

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

                    Point Of Sale

                </span>

                <h1
                    class="mt-2
                           text-[42px]
                           font-black
                           text-[#202020]">

                    New Transaction

                </h1>

                <p
                    class="mt-2
                           max-w-lg
                           text-[15px]
                           leading-7
                           text-gray-500">

                    Start selling healthy lifestyle products,
                    manage customer purchases,
                    and complete checkout quickly.

                </p>

            </div>

            <a
                href="{{ route('transactions.index') }}"
                class="inline-flex
                       items-center
                       justify-center
                       rounded-xl
                       bg-[#76953B]
                       px-6
                       py-3
                       text-white
                       font-semibold
                       transition
                       duration-300
                       hover:bg-[#688533]
                       hover:shadow-md">

                Transaction History

            </a>

        </div>

    </section>



    {{-- SUMMARY --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">

        {{-- Products --}}
        <div
            class="bg-white
                   border border-[#ECE8DF]
                   rounded-xl
                   shadow-sm
                   px-5
                   py-4">

            <p class="text-xs text-gray-500">

                Products

            </p>

            <h2 class="mt-1 text-[28px] font-bold">

                {{ $products->count() }}

            </h2>

        </div>



        {{-- Categories --}}
        <div
            class="bg-white
                   border border-[#ECE8DF]
                   rounded-xl
                   shadow-sm
                   px-5
                   py-4">

            <p class="text-xs text-gray-500">

                Categories

            </p>

            <h2 class="mt-1 text-[28px] font-bold">

                {{ $categories->count() }}

            </h2>

        </div>



        {{-- Cart --}}
        <div
            class="bg-white
                   border border-[#ECE8DF]
                   rounded-xl
                   shadow-sm
                   px-5
                   py-4">

            <p class="text-xs text-gray-500">

                Cart Items

            </p>

            <h2 class="mt-1 text-[28px] font-bold">

                {{ count($cart) }}

            </h2>

        </div>



        {{-- Qty --}}
        <div
            class="bg-white
                   border border-[#ECE8DF]
                   rounded-xl
                   shadow-sm
                   px-5
                   py-4">

            <p class="text-xs text-gray-500">

                Total Qty

            </p>

            <h2 class="mt-1 text-[28px] font-bold text-[#76953B]">

                {{ collect($cart)->sum('qty') }}

            </h2>

        </div>

    </div>



    {{-- SEARCH --}}
    <form
        action="{{ route('pos.index') }}"
        method="GET">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search products..."
                class="rounded-xl
                       border border-[#ECE8DF]
                       bg-white
                       px-5
                       py-3
                       shadow-sm
                       focus:border-[#76953B]
                       focus:ring-[#76953B]">

            <select
                name="category"
                class="rounded-xl
                       border border-[#ECE8DF]
                       bg-white
                       px-5
                       py-3
                       shadow-sm
                       focus:border-[#76953B]
                       focus:ring-[#76953B]">

                <option value="">

                    All Categories

                </option>

                @foreach($categories as $cat)

                    <option
                        value="{{ $cat->id }}"
                        {{ $category == $cat->id ? 'selected' : '' }}>

                        {{ $cat->name }}

                    </option>

                @endforeach

            </select>

            <button
                type="submit"
                class="rounded-xl
                       bg-[#76953B]
                       text-white
                       font-semibold
                       transition
                       duration-300
                       hover:bg-[#688533]
                       hover:shadow-md">

                Filter Products

            </button>

        </div>

    </form>



    <div class="grid lg:grid-cols-3 gap-8">

        {{-- PRODUCTS --}}
        <div class="lg:col-span-2">

            <h2
                class="text-xl
                       font-bold
                       text-[#202020]
                       mb-5">

                Available Products

            </h2>

            <div class="grid md:grid-cols-2 gap-6">





            @forelse($products as $product)

            <div
                class="bg-white
                    border border-[#ECE8DF]
                    rounded-[24px]
                    shadow-sm
                    overflow-hidden
                    transition-all
                    duration-300
                    hover:-translate-y-1
                    hover:scale-[1.02]
                    hover:shadow-xl">

                {{-- Header --}}
                <div class="bg-[#76953B] px-5 py-3">

                    <h2 class="text-white font-semibold">

                        {{ $product->category->name }}

                    </h2>

                </div>



                {{-- Body --}}
                <div class="px-6 py-5">

                    {{-- Image --}}
                    <div class="flex justify-center">

                        <div
                            class="w-[110px]
                                h-[110px]
                                rounded-full
                                bg-[#F8F6F0]
                                flex
                                items-center
                                justify-center">

                            <img
                                src="{{ asset('images/products/' . \Illuminate\Support\Str::slug($product->name) . '.png') }}"
                                alt="{{ $product->name }}"
                                class="w-[90px] h-[90px] object-contain">

                        </div>

                    </div>



                    {{-- Name --}}
                    <h3
                        class="mt-5
                            text-center
                            text-[19px]
                            font-bold
                            text-[#202020]">

                        {{ $product->name }}

                    </h3>



                    {{-- Price --}}
                    <p
                        class="mt-2
                            text-center
                            text-2xl
                            font-bold
                            text-[#76953B]">

                        Rp {{ number_format($product->price,0,',','.') }}

                    </p>



                    {{-- Stock --}}
                    <div class="mt-3 flex justify-center">

                        @if($product->stock > 5)

                            <span
                                class="px-4 py-1
                                    rounded-full
                                    bg-[#EEF5E6]
                                    text-[#76953B]
                                    text-xs
                                    font-semibold">

                                Stock : {{ $product->stock }}

                            </span>

                        @elseif($product->stock > 0)

                            <span
                                class="px-4 py-1
                                    rounded-full
                                    bg-yellow-100
                                    text-yellow-700
                                    text-xs
                                    font-semibold">

                                Low Stock : {{ $product->stock }}

                            </span>

                        @else

                            <span
                                class="px-4 py-1
                                    rounded-full
                                    bg-red-100
                                    text-red-600
                                    text-xs
                                    font-semibold">

                                Out of Stock

                            </span>

                        @endif

                    </div>



                    {{-- Button --}}
                    <div class="mt-6">

                        @if($product->stock > 0)

                            <form
                                action="{{ route('pos.add',$product) }}"
                                method="POST">

                                @csrf

                                <button
                                    type="submit"
                                    class="w-full
                                        rounded-xl
                                        bg-[#76953B]
                                        py-3
                                        text-white
                                        font-semibold
                                        transition
                                        duration-300
                                        hover:bg-[#688533]
                                        hover:shadow-md">

                                    Add to Cart

                                </button>

                            </form>

                        @else

                            <button
                                disabled
                                class="w-full
                                    rounded-xl
                                    bg-gray-300
                                    py-3
                                    text-white
                                    font-semibold
                                    cursor-not-allowed">

                                Out of Stock

                            </button>

                        @endif

                    </div>

                </div>

            </div>

            @empty

            <div class="col-span-full flex justify-center">

                <div
                    class="w-full
                        max-w-md
                        bg-white
                        border
                        border-[#ECE8DF]
                        rounded-[24px]
                        shadow-sm
                        py-10
                        px-8
                        text-center">

                    <div
                        class="mx-auto
                            w-16
                            h-16
                            rounded-full
                            bg-[#EEF5E6]
                            flex
                            items-center
                            justify-center">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.8"
                            stroke="currentColor"
                            class="w-8 h-8 text-[#76953B]">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M20.25 7.5L12 3 3.75 7.5 12 12l8.25-4.5V7.5M3.75 7.5V16.5L12 21l8.25-4.5V7.5"/>

                        </svg>

                    </div>

                    <h2
                        class="mt-5
                            text-xl
                            font-bold
                            text-[#202020]">

                        No Products Found

                    </h2>

                    <p
                        class="mt-2
                            text-sm
                            text-gray-500">

                        Try another keyword or category.

                    </p>

                </div>

            </div>

            @endforelse

            </div>

            </div>














            {{-- CART --}}
            <div>

                <div
                    class="bg-white
                        border border-[#ECE8DF]
                        rounded-[24px]
                        shadow-sm
                        p-6
                        sticky
                        top-5">

                    <div class="flex items-center justify-between mb-6">

                        <h2 class="text-xl font-bold text-[#202020]">

                            Shopping Cart

                        </h2>

                        <span
                            class="px-3 py-1
                                rounded-full
                                bg-[#EEF5E6]
                                text-[#76953B]
                                text-xs
                                font-semibold">

                            {{ count($cart) }} Items

                        </span>

                    </div>



                    @php

                        $total = 0;

                    @endphp



                    @if(count($cart) > 0)

                        <div class="space-y-4">

                            @foreach($cart as $id => $item)

                            @php

                                $subtotal = $item['price'] * $item['qty'];

                                $total += $subtotal;

                            @endphp

                            <div
                                class="border border-[#ECE8DF]
                                    rounded-2xl
                                    p-4">

                                <div class="flex justify-between">

                                    <div>

                                        <h3 class="font-semibold text-[#202020]">

                                            {{ $item['name'] }}

                                        </h3>

                                        <p class="text-sm text-gray-500 mt-1">

                                            Rp {{ number_format($item['price'],0,',','.') }}

                                        </p>

                                    </div>

                                    <form
                                        action="{{ route('pos.remove',$id) }}"
                                        method="POST">

                                        @csrf

                                        <button
                                            class="text-red-500 hover:text-red-700">

                                            ✕

                                        </button>

                                    </form>

                                </div>



                                <div class="mt-4 flex items-center justify-between">

                                    <div class="flex items-center gap-2">

                                        <form
                                            action="{{ route('pos.decrease',$id) }}"
                                            method="POST">

                                            @csrf

                                            <button
                                                class="w-8 h-8
                                                    rounded-lg
                                                    bg-gray-200
                                                    hover:bg-gray-300">

                                                -

                                            </button>

                                        </form>



                                        <span
                                            class="w-8 text-center font-semibold">

                                            {{ $item['qty'] }}

                                        </span>



                                        <form
                                            action="{{ route('pos.increase',$id) }}"
                                            method="POST">

                                            @csrf

                                            <button
                                                class="w-8 h-8
                                                    rounded-lg
                                                    bg-[#76953B]
                                                    text-white
                                                    hover:bg-[#688533]">

                                                +

                                            </button>

                                        </form>

                                    </div>



                                    <span
                                        class="font-bold
                                            text-[#76953B]">

                                        Rp {{ number_format($subtotal,0,',','.') }}

                                    </span>

                                </div>

                            </div>

                            @endforeach

                        </div>



                        <div
                            class="border-t
                                border-[#ECE8DF]
                                mt-6
                                pt-6">

                            <div class="flex justify-between">

                                <span class="font-semibold text-[#202020]">

                                    Total

                                </span>

                                <span
                                    class="text-2xl
                                        font-bold
                                        text-[#76953B]">

                                    Rp {{ number_format($total,0,',','.') }}

                                </span>

                            </div>

                        </div>










                        {{-- Payment Method --}}
                        <form
                            action="{{ route('pos.checkout') }}"
                            method="POST"
                            class="mt-6">

                            @csrf

                            <label
                                class="block
                                    text-sm
                                    font-semibold
                                    text-[#202020]
                                    mb-3">

                                Payment Method

                            </label>

                            <div class="space-y-3">

                                <label
                                    class="flex items-center gap-3
                                        rounded-xl
                                        border border-[#ECE8DF]
                                        p-3
                                        hover:bg-[#F8F6F0]">

                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="Cash"
                                        checked>

                                    <span>Cash</span>

                                </label>

                                <label
                                    class="flex items-center gap-3
                                        rounded-xl
                                        border border-[#ECE8DF]
                                        p-3
                                        hover:bg-[#F8F6F0]">

                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="QRIS">

                                    <span>QRIS</span>

                                </label>

                                <label
                                    class="flex items-center gap-3
                                        rounded-xl
                                        border border-[#ECE8DF]
                                        p-3
                                        hover:bg-[#F8F6F0]">

                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="Debit Card">

                                    <span>Debit Card</span>

                                </label>

                                <label
                                    class="flex items-center gap-3
                                        rounded-xl
                                        border border-[#ECE8DF]
                                        p-3
                                        hover:bg-[#F8F6F0]">

                                    <input
                                        type="radio"
                                        name="payment_method"
                                        value="E-Wallet">

                                    <span>E-Wallet</span>

                                </label>

                            </div>



                            <button
                                type="submit"
                                class="w-full
                                    mt-6
                                    rounded-xl
                                    bg-[#76953B]
                                    py-3
                                    text-white
                                    font-semibold
                                    transition
                                    duration-300
                                    hover:bg-[#688533]
                                    hover:shadow-md">

                                Checkout

                            </button>

                        </form>

                    @else

                        {{-- Empty Cart --}}
                        <div
                            class="text-center
                                py-10">

                            <div
                                class="mx-auto
                                    w-16
                                    h-16
                                    rounded-full
                                    bg-[#EEF5E6]
                                    flex
                                    items-center
                                    justify-center">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.8"
                                    stroke="currentColor"
                                    class="w-8 h-8 text-[#76953B]">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3.75 6.75h16.5l-1.5 10.5H5.25L3.75 6.75zm3-3h10.5"/>

                                </svg>

                            </div>

                            <h3
                                class="mt-5
                                    text-lg
                                    font-bold
                                    text-[#202020]">

                                Your Cart is Empty

                            </h3>

                            <p
                                class="mt-2
                                    text-sm
                                    text-gray-500">

                                Add products to start a new transaction.

                            </p>

                        </div>

                    @endif

                </div>

            </div>

            </div>

</div>

@endsection  