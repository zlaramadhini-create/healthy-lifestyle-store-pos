<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>

        Invoice {{ $transaction->invoice_number }}

    </title>

    <script>

        window.onload = function () {

            window.print();

        }

    </script>

    <style>

        *{

            margin:0;
            padding:0;
            box-sizing:border-box;

        }

        @page{

            size:A4;
            margin:18mm;

        }

        html,
        body{

            width:210mm;
            min-height:297mm;

            font-family:Arial, Helvetica, sans-serif;

            background:#fff;
            color:#000;

            font-size:13px;
            line-height:1.55;

        }

        .container{

            width:100%;

        }

        .header{

            text-align:center;

            margin-bottom:28px;

        }

        .header h1{

            font-size:32px;

            font-weight:900;

            letter-spacing:.5px;

            margin-bottom:8px;

        }

        .header p{

            font-size:14px;

            letter-spacing:5px;

            text-transform:uppercase;

        }

        hr{

            border:none;

            border-top:2px solid #000;

            margin-top:18px;

        }

        .invoice-title{

            font-size:21px;

            font-weight:900;

            margin:34px 0 24px;

        }

        .info{

            display:flex;

            justify-content:space-between;

            gap:70px;

            margin-bottom:26px;

        }

        .column{

            width:50%;

        }

        .row{

            display:flex;

            align-items:center;

            margin-bottom:12px;

        }

        .label{

            width:120px;

            font-weight:bold;

        }

        .colon{

            width:18px;

            text-align:center;

            font-weight:bold;

        }

        .value{

            flex:1;

        }

        table{

            width:100%;

            border-collapse:collapse;

            margin-top:14px;

        }

        thead tr{

            border-bottom:2px solid #000;

        }

        thead th{

            padding:12px 10px;

            font-size:14px;

            font-weight:700;

        }

        tbody td{

            padding:16px 10px;

            border-bottom:1px solid #d9d9d9;

            vertical-align:middle;

        }

        .left{

            text-align:left;

        }

        .center{

            text-align:center;

        }

        .right{

            text-align:right;

        }

        .summary{

            width:420px;

            margin-left:auto;

            margin-top:28px;

        }

        .summary-row{

            display:flex;

            justify-content:space-between;

            padding:8px 0;

        }

        .grand{

            border-top:3px solid #000;

            margin-top:8px;

            padding-top:16px;

            font-size:18px;

            font-weight:900;

        }

        .footer{

            margin-top:50px;

        }

        .footer hr{

            margin-bottom:18px;

        }

        .footer-content{

            display:flex;

            justify-content:space-between;

            align-items:flex-end;

        }

        .store{

            font-size:17px;

            font-weight:900;

            margin-top:8px;

        }

        .print-date{

            text-align:right;

        }

    </style>

</head>

<body>

<div class="container">

{{-- HEADER --}}
    <div class="header">

        <h1>

            Healthy Lifestyle Store

        </h1>

        <p>

            Official Sales Invoice

        </p>

        <hr>

    </div>


    {{-- INVOICE TITLE --}}
    <div class="invoice-title">

        Invoice #{{ $transaction->invoice_number }}

    </div>


    {{-- INFORMATION --}}
    <div class="info">

        {{-- LEFT --}}
        <div class="column">

            <div class="row">

                <div class="label">

                    Date

                </div>

                <div class="colon">:</div>

                <div class="value">

                    {{ \Carbon\Carbon::parse($transaction->date)->format('d F Y') }}

                </div>

            </div>

            <div class="row">

                <div class="label">

                    Time

                </div>

                <div class="colon">:</div>

                <div class="value">

                    {{ \Carbon\Carbon::parse($transaction->date)->format('H:i') }} WIB

                </div>

            </div>

        </div>


        {{-- RIGHT --}}
        <div class="column">

            <div class="row">

                <div class="label">

                    Cashier

                </div>

                <div class="colon">:</div>

                <div class="value">

                    {{ $transaction->user->name }}

                </div>

            </div>

            <div class="row">

                <div class="label">

                    Payment

                </div>

                <div class="colon">:</div>

                <div class="value">

                    {{ $transaction->payment_method }}

                </div>

            </div>

        </div>

    </div>


    @php

        $grandTotal = 0;

    @endphp

    {{-- ORDER DETAILS --}}
    <table>

    <thead>

        <tr>

            <th class="left" style="width:46%;">

                Product

            </th>

            <th class="center" style="width:12%;">

                Qty

            </th>

            <th class="right" style="width:20%;">

                Price

            </th>

            <th class="right" style="width:22%;">

                Subtotal

            </th>

        </tr>

    </thead>

    <tbody>

        @foreach($transaction->transactionDetails as $detail)

        @php

            $grandTotal += $detail->subtotal;

        @endphp

        <tr>

            <td class="left">

                {{ $detail->product->name }}

            </td>

            <td class="center">

                {{ $detail->qty }}

            </td>

            <td class="right">

                Rp {{ number_format($detail->price,0,',','.') }}

            </td>

            <td class="right">

                <strong>

                    Rp {{ number_format($detail->subtotal,0,',','.') }}

                </strong>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>


{{-- PAYMENT SUMMARY --}}
    <div class="summary">

        <div class="summary-row">

            <span>

                Subtotal

            </span>

            <span>

                Rp {{ number_format($grandTotal,0,',','.') }}

            </span>

        </div>

        <div class="summary-row">

            <span>

                Tax

            </span>

            <span>

                Rp 0

            </span>

        </div>

        <div class="summary-row grand">

            <span>

                TOTAL PAYMENT

            </span>

            <span>

                Rp {{ number_format($grandTotal,0,',','.') }}

            </span>

        </div>

    </div>


    {{-- FOOTER --}}
    <div class="footer">

    <hr>

    <div class="footer-content">

        <div>

            <div>

                Thank you for shopping with us.

            </div>

            <div class="store">

                Healthy Lifestyle Store

            </div>

        </div>

        <div class="print-date">

            Printed on:
            {{ now()->format('d F Y') }} | {{ now()->format('H:i') }} WIB

        </div>

    </div>

</div>

</div>

</body>

</html>