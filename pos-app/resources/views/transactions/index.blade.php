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

                    Sales Management

                </span>

                <h1
                    class="mt-2
                           text-[42px]
                           font-black
                           text-[#202020]">

                    Transaction History

                </h1>

                <p
                    class="mt-2
                           text-[15px]
                           leading-7
                           text-gray-500
                           max-w-lg">

                    Review completed transactions, payment history,
                    and monitor sales activity.

                </p>

            </div>

        </div>

    </section>



    {{-- TOP INFO --}}

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">

        {{-- Total Transactions --}}
        <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

            <p class="text-xs text-gray-500">

                Total Transactions

            </p>

            <h2 class="mt-1 text-[28px] font-bold text-[#202020]">

                {{ $transactions->count() }}

            </h2>

        </div>



        {{-- Revenue --}}
        <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

            <p class="text-xs text-gray-500">

                Total Revenue

            </p>

            <h2 class="mt-1 text-[26px] font-bold text-[#76953B]">

                Rp {{ number_format($transactions->sum('total_price'),0,',','.') }}

            </h2>

        </div>



        {{-- Today --}}
        <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

            <p class="text-xs text-gray-500">

                Today's Transactions

            </p>

            <h2 class="mt-1 text-[28px] font-bold text-[#76953B]">

                {{ $transactions->where('date','>=',now()->startOfDay())->count() }}

            </h2>

        </div>



        {{-- Payment Types --}}
        <div class="bg-white border border-[#ECE8DF] rounded-xl shadow-sm px-4 py-3">

            <p class="text-xs text-gray-500">

                Payment Methods

            </p>

            <h2 class="mt-1 text-[28px] font-bold text-[#202020]">

                4

            </h2>

        </div>

    </div>



    {{-- SEARCH --}}

    <form
        action="{{ route('transactions.index') }}"
        method="GET">

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Search invoice..."
                class="rounded-xl
                       border border-[#ECE8DF]
                       bg-white
                       py-2.5
                       px-5
                       shadow-sm
                       focus:border-[#76953B]
                       focus:ring-[#76953B]">

            <select
                name="payment"
                class="rounded-xl
                       border border-[#ECE8DF]
                       bg-white
                       py-2.5
                       px-5
                       shadow-sm
                       focus:border-[#76953B]
                       focus:ring-[#76953B]">

                <option value="">All Payment Methods</option>

                <option value="Cash"
                    {{ $payment=='Cash' ? 'selected':'' }}>

                    Cash

                </option>

                <option value="QRIS"
                    {{ $payment=='QRIS' ? 'selected':'' }}>

                    QRIS

                </option>

                <option value="Debit Card"
                    {{ $payment=='Debit Card' ? 'selected':'' }}>

                    Debit Card

                </option>

                <option value="E-Wallet"
                    {{ $payment=='E-Wallet' ? 'selected':'' }}>

                    E-Wallet

                </option>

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

                Filter Transactions

            </button>

        </div>

    </form>


        {{-- TRANSACTION CARDS --}}

        <div class="space-y-4">

        @forelse($transactions as $transaction)

        <div
            class="bg-white
                border border-[#ECE8DF]
                rounded-[24px]
                shadow-sm
                px-6 py-4
                transition-all
                duration-300
                hover:-translate-y-1
                hover:shadow-xl">

            <div class="flex justify-between items-center">

                <div>

                    <h2
                        class="text-[22px]
                            font-bold
                            text-[#202020]">

                        {{ $transaction->invoice_number }}

                    </h2>

                    <p
                        class="mt-1
                            text-sm
                            text-gray-500">

                        {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y | H:i') }}

                    </p>

                </div>

                <span
                    class="inline-flex
                        items-center
                        rounded-full
                        bg-[#EEF5E6]
                        px-2.5 py-1
                        text-xs
                        font-semibold
                        text-[#76953B]">

                    Completed

                </span>

            </div>



            <div class="grid md:grid-cols-3 gap-8 mt-5">

                <div>

                    <p
                        class="text-xs
                            text-gray-500">

                        Cashier

                    </p>

                    <h3
                        class="mt-0
                            text-[17px]
                            font-bold
                            text-[#202020]">

                        {{ $transaction->user->name }}

                    </h3>

                </div>



                <div>

                    <p
                        class="text-xs
                            text-gray-500">

                        Payment Method

                    </p>

                    <span
                        class="inline-flex
                            mt-0
                            rounded-full
                            bg-[#F5F7EE]
                            px-3 py-1
                            text-sm
                            font-semibold
                            text-[#76953B]">

                        {{ $transaction->payment_method }}

                    </span>

                </div>



                <div>

                    <p
                        class="text-xs
                            text-gray-500">

                        Total Payment

                    </p>

                    <h3
                        class="mt-1
                            text-[28px]
                            font-bold
                            text-[#76953B]">

                        Rp {{ number_format($transaction->total_price,0,',','.') }}

                    </h3>

                </div>

            </div>


            <div
                class="mt-3
                    flex
                    justify-end">

                <a
                    href="{{ route('pos.invoice',$transaction) }}"
                    class="inline-flex
                        items-center
                        justify-center
                        rounded-xl
                        bg-[#76953B]
                        px-5 py-2
                        text-white
                        font-semibold
                        transition
                        duration-300
                        hover:bg-[#688533]
                        hover:shadow-md">

                    View Invoice

                </a>

            </div>

        </div>

        @empty

            <div class="flex justify-center">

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
                            d="M9 12h6m-3-3v6m9-3A9 9 0 1112 3a9 9 0 010 18z"/>

                    </svg>

                </div>

                <h2
                    class="mt-5
                        text-xl
                        font-bold
                        text-[#202020]">

                    No Transactions Found

                </h2>

                <p
                    class="mt-2
                        text-sm
                        text-gray-500">

                    There are no transaction records matching your search.

                </p>

                <a
                    href="{{ route('pos.index') }}"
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

                    Create Transaction

                </a>

            </div>

        </div>

@endforelse

</div>

@endsection