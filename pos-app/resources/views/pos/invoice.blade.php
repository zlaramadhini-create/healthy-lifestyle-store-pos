@extends('layouts.app')

@section('content')

    {{-- PRINT HEADER --}}
    <div id="invoice-print-header" class="hidden">

        <div class="text-center">

            <h1 class="text-[38px] font-black tracking-wide">

                Healthy Lifestyle Store

            </h1>

            <p class="mt-1 text-[14px] uppercase tracking-[6px]">

                Official Sales Invoice

            </p>

        </div>

        <hr class="mt-6 border-black">

    </div>


    <div class="space-y-5">

    
    {{-- INVOICE INFORMATION --}}
        <section
            class="bg-white border border-[#ECE8DF] rounded-[24px] shadow-sm p-8">

            <h2 class="text-[34px] font-black mb-8">

                {{ $transaction->invoice_number }}

            </h2>

            <div class="grid grid-cols-2 gap-20">

            {{-- LEFT --}}

            <div class="space-y-4">

                <div class="flex">

                    <span class="w-28 font-bold">

                        Date

                    </span>

                    <span class="w-5 text-center">

                        :

                    </span>

                    <span>

                        {{ \Carbon\Carbon::parse($transaction->date)->format('d F Y') }}

                    </span>

                </div>

                <div class="flex">

                    <span class="w-28 font-bold">

                        Time

                    </span>

                    <span class="w-5 text-center">

                        :

                    </span>

                    <span>

                        {{ \Carbon\Carbon::parse($transaction->date)->format('H:i') }} WIB

                    </span>

                </div>

            </div>

            {{-- RIGHT --}}
            <div class="space-y-4">

                <div class="flex">

                    <span class="w-28 font-bold">

                        Cashier

                    </span>

                    <span class="w-5 text-center">

                        :

                    </span>

                    <span>

                        {{ $transaction->user->name }}

                    </span>

                </div>

                <div class="flex">

                    <span class="w-28 font-bold">

                        Payment

                    </span>

                    <span class="w-5 text-center">

                        :

                    </span>

                    <span>

                        {{ $transaction->payment_method }}

                    </span>

                </div>

            </div>

         </div>

        </section>


        {{-- ORDER DETAILS --}}
        <section
            class="bg-white
                border border-[#ECE8DF]
                rounded-[24px]
                shadow-sm
                p-8">

            <h2 class="text-[22px] font-black uppercase mb-5">

                Order Details

            </h2>

            <table class="w-full border-collapse">

                <thead>

                    <tr class="border-t-2 border-b-2 border-black">

                        <th class="text-left py-3 pl-2 w-[46%]">

                            Product

                        </th>

                        <th class="text-center w-[12%]">

                            Qty

                        </th>

                        <th class="text-right w-[20%]">

                            Price

                        </th>

                        <th class="text-right w-[22%]">

                            Subtotal

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @php
                        $grandTotal = 0;
                    @endphp

                    @foreach($transaction->transactionDetails as $detail)

                    @php
                        $grandTotal += $detail->subtotal;
                    @endphp

                        <tr class="border-b">

                            <td class="py-4 pl-2">

                                {{ $detail->product->name }}

                            </td>

                            <td class="text-center">

                                {{ $detail->qty }}

                            </td>

                            <td class="text-right">

                                Rp {{ number_format($detail->price,0,',','.') }}

                            </td>

                            <td class="text-right font-bold">

                                Rp {{ number_format($detail->subtotal,0,',','.') }}

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>


        {{-- PAYMENT SUMMARY --}}
            <div class="mt-8 flex justify-end">

                <div class="w-[420px]">

                    <div class="flex justify-between py-2">

                        <span>

                            Subtotal

                        </span>

                        <span>

                            Rp {{ number_format($grandTotal,0,',','.') }}

                        </span>

                    </div>

                    <div class="flex justify-between py-2">

                        <span>

                            Tax

                        </span>

                        <span>

                            Rp 0

                        </span>

                    </div>

                    <div class="border-t-[3px] border-black mt-2 pt-4">

                        <div class="flex justify-between items-center">

                            <span class="text-[18px] font-black uppercase">

                                Total Payment

                            </span>

                            <span class="text-[18px] font-black">

                                Rp {{ number_format($grandTotal,0,',','.') }}

                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </section>


    {{-- ACTION BUTTONS --}}
        <section
            id="invoice-actions"    
            class="bg-white
                   border border-[#ECE8DF]
                   rounded-[24px]
                   shadow-sm
                   px-6 py-5">

            <div class="flex flex-col md:flex-row gap-4">

                <button
                    onclick="window.open('{{ route('pos.print',$transaction) }}','_blank')"
                    class="flex-1
                        rounded-xl
                        bg-[#76953B]
                        py-3
                        text-white
                        font-semibold
                        transition
                        duration-300
                        hover:bg-[#688533]
                        hover:shadow-md">

                    Print Invoice

                </button>

                <a
                    href="{{ route('transactions.index') }}"
                    class="flex-1
                        rounded-xl
                        border
                        border-[#ECE8DF]
                        bg-white
                        py-3
                        text-center
                        font-semibold
                        text-[#202020]
                        transition
                        duration-300
                        hover:bg-[#F8F8F8]">

                    View Transactions

                </a>

                <a
                    href="{{ route('pos.index') }}"
                    class="flex-1
                        rounded-xl
                        bg-[#202020]
                        py-3
                        text-center
                        font-semibold
                        text-white
                        transition
                        duration-300
                        hover:bg-black">

                    Back to POS

                </a>

            </div>
        
        </section>


    {{-- PRINT FOOTER --}}
    <div id="invoice-footer" class="hidden">

                <hr class="mt-10 mb-5 border-black">

                <div class="flex justify-between text-sm">

                    <div>

                        <p class="font-semibold">
                            Healthy Lifestyle Store
                        </p>

                        <p>
                            Thank you for your purchase.
                        </p>

                    </div>

                    <div class="text-right">

                        <p>
                            Printed on : {{ now()->format('d F Y') }} | {{ now()->format('H:i') }} WIB
                        </p>

                    </div>

                </div>

            </div>

        </div>

@endsection

<style>

@media print{

@page{
    size:A4;
    margin:18mm;
}

html,
body{
    background:#fff !important;
    margin:0 !important;
    padding:0 !important;
    font-family:Arial, Helvetica, sans-serif !important;
    font-size:12pt;
    color:#000 !important;
}

#invoice-hero,
#invoice-actions,
#invoice-status{
    display:none !important;
}

#invoice-print-header{
    display:block !important;
    margin-bottom:30px;
}

#invoice-footer{
    display:block !important;
    margin-top:45px;
}

section{

    border:none !important;
    box-shadow:none !important;
    border-radius:0 !important;

    padding:0 !important;
    margin-bottom:28px !important;

    background:transparent !important;

}

table{

    width:100%;
    border-collapse:collapse;

}

thead th{

    text-transform:uppercase;
    font-size:12px;
    letter-spacing:1px;

    border-top:2px solid #000;
    border-bottom:2px solid #000;

    padding:10px 8px;

}

tbody td{

    padding:10px 8px;
    border-bottom:1px solid #d9d9d9;

}

tbody tr:last-child td{

    border-bottom:none;

}

img{

    display:none !important;

}

.space-y-5{

    gap:0 !important;

}

*{

    color:#000 !important;

}

}

</style>