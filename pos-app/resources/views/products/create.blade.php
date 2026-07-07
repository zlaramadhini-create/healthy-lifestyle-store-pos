@extends('layouts.app')

@section('content')

<div class="space-y-5">

    {{-- HERO --}}
    <section class="bg-white border border-[#ECE8DF] rounded-[26px] shadow-sm px-8 py-5">

        <div class="flex items-center justify-between">

            <div>

                <span
                    class="inline-flex items-center rounded-full
                           bg-[#EEF5E6]
                           px-4 py-2
                           text-[11px]
                           font-bold
                           uppercase
                           tracking-[2px]
                           text-[#76953B]">

                    Product Management

                </span>

                <h1 class="mt-2 text-[42px] font-black text-[#202020]">

                    Add Product

                </h1>

                <p class="mt-2 text-[15px] leading-7 text-gray-500 max-w-lg">

                    Add a new healthy lifestyle product to your inventory.

                </p>

            </div>

            <a
                href="{{ route('products.index') }}"
                class="inline-flex
                       items-center
                       justify-center
                       rounded-xl
                       border
                       border-[#76953B]
                       px-6
                       py-3
                       font-semibold
                       text-[#76953B]
                       transition
                       duration-300
                       hover:bg-[#EEF5E6]">

                Back

            </a>

        </div>

    </section>



    {{-- FORM --}}
    <section
        class="bg-white
               border
               border-[#ECE8DF]
               rounded-[24px]
               shadow-sm
               p-8">

        @if($errors->any())

        <div
            class="mb-8
                   rounded-xl
                   border
                   border-red-200
                   bg-red-50
                   px-5
                   py-4">

            <p class="font-semibold text-red-600 mb-2">

                Please fix the following errors:

            </p>

            <ul class="list-disc ml-5 text-sm text-red-500">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

        @endif



        <form
            action="{{ route('products.store') }}"
            method="POST">

            @csrf



            <div class="grid md:grid-cols-2 gap-6">

                {{-- CATEGORY --}}
                <div>

                    <label
                        class="block
                               mb-2
                               text-sm
                               font-semibold
                               text-[#202020]">

                        Category

                    </label>

                    <select
                        name="category_id"
                        class="w-full
                               rounded-xl
                               border
                               border-[#ECE8DF]
                               bg-white
                               px-4
                               py-3
                               focus:border-[#76953B]
                               focus:ring-[#76953B]">

                        <option value="">

                            Select Category

                        </option>

                        @foreach($categories as $category)

                            <option
                                value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                </div>



                {{-- PRODUCT NAME --}}
                <div>

                    <label
                        class="block
                               mb-2
                               text-sm
                               font-semibold
                               text-[#202020]">

                        Product Name

                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter product name"
                        class="w-full
                               rounded-xl
                               border
                               border-[#ECE8DF]
                               px-4
                               py-3
                               focus:border-[#76953B]
                               focus:ring-[#76953B]">

                </div>



                {{-- PRICE --}}
                <div>

                    <label
                        class="block
                               mb-2
                               text-sm
                               font-semibold
                               text-[#202020]">

                        Price

                    </label>

                    <input
                        type="number"
                        name="price"
                        value="{{ old('price') }}"
                        placeholder="Enter product price"
                        class="w-full
                               rounded-xl
                               border
                               border-[#ECE8DF]
                               px-4
                               py-3
                               focus:border-[#76953B]
                               focus:ring-[#76953B]">

                </div>



                {{-- STOCK --}}
                <div>

                    <label
                        class="block
                               mb-2
                               text-sm
                               font-semibold
                               text-[#202020]">

                        Stock

                    </label>

                    <input
                        type="number"
                        name="stock"
                        value="{{ old('stock') }}"
                        placeholder="Enter available stock"
                        class="w-full
                               rounded-xl
                               border
                               border-[#ECE8DF]
                               px-4
                               py-3
                               focus:border-[#76953B]
                               focus:ring-[#76953B]">

                </div>

            </div>



            {{-- BUTTONS --}}

            <div
                class="mt-8
                       flex
                       items-center
                       justify-end
                       gap-3">

                <a
                    href="{{ route('products.index') }}"
                    class="inline-flex
                           items-center
                           justify-center
                           rounded-xl
                           border
                           border-[#ECE8DF]
                           bg-white
                           px-6
                           py-3
                           text-[#202020]
                           font-semibold
                           transition
                           duration-300
                           hover:bg-gray-50">

                    Cancel

                </a>

                <button
                    type="submit"
                    class="inline-flex
                           items-center
                           justify-center
                           rounded-xl
                           bg-[#76953B]
                           px-8
                           py-3
                           text-white
                           font-semibold
                           transition
                           duration-300
                           hover:bg-[#688533]
                           hover:shadow-md">

                    Save Product

                </button>

            </div>

        </form>

    </section>

</div>

@endsection