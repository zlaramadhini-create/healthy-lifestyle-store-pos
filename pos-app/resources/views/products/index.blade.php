@extends('layouts.app')

@section('content')

<div class="space-y-5">

    {{-- HERO --}}
    <section class="bg-white border border-[#ECE8DF] rounded-[26px] shadow-sm px-8 py-5">

        <div class="flex items-center justify-between">

            <div>

                <span
                    class="inline-flex items-center rounded-full bg-[#EEF5E6]
                    px-4 py-2 text-[11px] font-bold uppercase tracking-[2px]
                    text-[#76953B]">

                    Product Management

                </span>

                <h1 class="mt-2 text-[42px] font-black text-[#202020]">

                    Products

                </h1>

                <p class="mt-2 text-[15px] leading-7 text-gray-500 max-w-lg">

                    Manage products, organize inventory, and keep your healthy
                    lifestyle store up to date.

                </p>

            </div>

            <a
                href="{{ route('products.create') }}"
                class="inline-flex items-center justify-center
                       rounded-xl bg-[#76953B]
                       px-6 py-3
                       text-white font-semibold
                       transition duration-300
                       hover:bg-[#688533]
                       hover:shadow-md">

                Add Product

            </a>

        </div>

    </section>



    {{-- TOP INFO --}}
    <div class="flex flex-col xl:flex-row gap-4">

        <div class="flex-1">

            <div class="grid grid-cols-2 lg:grid-cols-5 gap-3">

                {{-- Total Products --}}
                <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

                    <p class="text-xs text-gray-500">

                        Total Products

                    </p>

                    <h2 class="mt-1 text-[28px] font-bold text-[#202020]">

                        {{ $totalProducts }}

                    </h2>

                </div>

                @foreach($categoryStatistics as $stat)

                <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

                    <div class="flex items-center justify-between">

                        <div>

                            <p class="text-xs text-gray-500">

                                {{ $stat->name }}

                            </p>

                            <h2 class="mt-1 text-2xl font-bold text-[#76953B]">

                                {{ $stat->products_count }}

                            </h2>

                            <p class="text-[11px] text-[#76953B]">

                                Products

                            </p>

                        </div>

                        <div class="w-11 h-11 rounded-full bg-[#EEF5E6] flex items-center justify-center">

                            @switch($stat->name)

                                @case('Healthy Food')
                                    <img src="{{ asset('images/categories/healthy-food.png') }}" class="w-[25px] h-[25px] object-contain">
                                @break

                                @case('Healthy Drink')
                                    <img src="{{ asset('images/categories/healthy-drink.png') }}" class="w-[25px] h-[25px] object-contain">
                                @break

                                @case('Supplement')
                                    <img src="{{ asset('images/categories/supplement.png') }}" class="w-[25px] h-[25px] object-contain">
                                @break

                                @case('Organic Snacks')
                                    <img src="{{ asset('images/categories/organic-snacks.png') }}" class="w-[25px] h-[25px] object-contain">
                                @break

                            @endswitch

                        </div>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>



    {{-- SEARCH --}}
    <form action="{{ route('products.index') }}" method="GET">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search products..."
                class="rounded-xl border border-[#ECE8DF]
                       bg-white py-2.5 px-5 shadow-sm
                       focus:border-[#76953B]
                       focus:ring-[#76953B]">

            <select
                name="category"
                class="rounded-xl border border-[#ECE8DF]
                       bg-white py-2.5 px-5 shadow-sm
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
                       transition duration-300
                       hover:bg-[#688533]
                       hover:shadow-md">

                Filter Products

            </button>

        </div>

    </form>



    {{-- PRODUCT CARDS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 justify-items-center">

        @forelse($products as $product)


        <div
            class="w-full max-w-[300px]
                bg-white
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

                <h2 class="text-white font-semibold text-[16px]">

                    {{ $product->category->name }}

                </h2>

            </div>



            {{-- Body --}}
            <div class="px-6 py-5">

                {{-- Product Image --}}
                <div class="flex justify-center">

                    <div
                        class="w-[112px]
                            h-[112px]
                            rounded-full
                            bg-[#F8F6F0]
                            flex
                            items-center
                            justify-center">

                        <img
                            src="{{ asset('images/products/' . \Illuminate\Support\Str::slug($product->name) . '.png') }}"
                            alt="{{ $product->name }}"
                            class="w-[98px] h-[98px] object-contain">

                    </div>

                </div>



                {{-- Product Name --}}
                <h3
                    class="mt-5
                        text-center
                        text-[18px]
                        font-bold
                        text-[#202020]">

                    {{ $product->name }}

                </h3>



                {{-- Price --}}
                <p
                    class="mt-2
                           text-center
                           text-[#76953B]
                           text-2xl
                           font-bold">

                    Rp {{ number_format($product->price,0,',','.') }}

                </p>



                {{-- Stock --}}
                <div class="mt-3 flex justify-center">

                    <span
                        class="px-4 py-1
                               rounded-full
                               bg-[#EEF5E6]
                               text-[#76953B]
                               text-xs
                               font-semibold">

                        Stock : {{ $product->stock }}

                    </span>

                </div>



                {{-- Buttons --}}
                <div class="mt-5 flex justify-center gap-3">

                    <a
                        href="{{ route('products.edit',$product) }}"
                        class="inline-flex
                            items-center
                            justify-center
                            gap-2
                            w-[94px]
                            h-[38px]
                            rounded-xl
                            bg-[#76953B]
                            text-white
                            text-sm
                            font-semibold
                            transition
                            hover:bg-[#688533]">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor"
                            class="w-4 h-4">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M16.862 4.487a2.25 2.25 0 113.182 3.182L7.5 20.213l-4.5.75.75-4.5L16.862 4.487z"/>

                        </svg>

                        Edit

                    </a>



                    <form
                        action="{{ route('products.destroy',$product) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this product?')">

                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="inline-flex
                                items-center
                                justify-center
                                gap-2
                                w-[94px]
                                h-[38px]
                                rounded-xl
                                border
                                border-red-300
                                bg-white
                                text-red-500
                                text-sm
                                font-semibold
                                transition
                                hover:bg-red-50">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                                stroke="currentColor"
                                class="w-4 h-4">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 7.5h12M9.75 7.5V6a2.25 2.25 0 012.25-2.25h0A2.25 2.25 0 0114.25 6v1.5m-7.5 0v10.125A2.625 2.625 0 009.375 20.25h5.25a2.625 2.625 0 002.625-2.625V7.5M10.5 11.25v5.25m3-5.25v5.25"/>

                            </svg>

                            Delete

                        </button>

                    </form>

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

                There are no products available yet.

            </p>

            <a
                href="{{ route('products.create') }}"
                class="inline-flex
                    items-center
                    justify-center
                    mt-6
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

                Add Product

            </a>

        </div>

    </div>

@endforelse

</div>

@endsection