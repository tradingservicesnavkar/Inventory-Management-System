<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Sales Print</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Bangla_LA.png') }}">

    <style>
        @media print {
            @page {
                size: A5 portrait;
                margin: 0;
            }

            body {
                margin: 5mm 8mm;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-bar {
                display: none !important;
            }

            .sale-page {
                page-break-after: always;
            }

            .sale-page:last-child {
                page-break-after: auto;
            }
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            line-height: normal;
            color: #000;
            max-width: 148mm;
            margin: 0 auto;
            background: #fff;
            padding: 10px;
        }

        .sale-page {
            margin-bottom: 18px;
        }

        .container {
            width: 100%;
            border: 0px solid #000;
        }

        .print-bar {
            max-width: 148mm;
            margin: 0 auto 10px auto;
            text-align: right;
        }

        .print-btn {
            background: #1f2937;
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 8px 16px;
            font-size: 10pt;
            font-family: Arial, sans-serif;
            cursor: pointer;
        }

        .print-btn:hover {
            background: #374151;
        }

        .header {
            display: flex;
            width: 100%;
            margin-bottom: 2px;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
        }

        .header-left {
            width: 60%;
            display: flex;
            align-items: center;
        }

        .logo-box {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 8px;
            flex-shrink: 0;
        }

        .logo-box img {
            max-width: 50px;
            max-height: 50px;
            object-fit: contain;
        }

        .logo-box.placeholder {
            border: 3px double #000;
            font-size: 20pt;
            font-weight: bold;
            font-family: 'Times New Roman', serif;
        }

        .company-info {
            text-align: left;
        }

        .company-name {
            font-family: 'Times New Roman', serif;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .company-desc {
            font-size: 7.5pt;
            margin-bottom: 2px;
        }

        .company-address {
            font-size: 7.5pt;
        }

        .header-right {
            width: 40%;
            text-align: right;
            padding-left: 10px;
            font-size: 8pt;
        }

        .header-row {
            display: flex;
            margin-bottom: 4px;
            align-items: flex-end;
        }

        .header-right .header-row {
            justify-content: flex-end !important;
        }

        .header-label {
            white-space: nowrap;
            margin-right: 5px;
        }

        .header-value {
            border-bottom: 1px dotted #000;
            flex-grow: 1;
            padding-left: 5px;
        }

        .header-right .header-value {
            flex-grow: 0;
            min-width: 90px;
        }

        .invoice-row {
            margin-top: 2px;
            margin-bottom: 5px;
            font-weight: bold;
            font-size: 8pt;
            display: flex;
            align-items: center;
        }

        .invoice-label {
            margin-right: 5px;
            font-style: italic;
        }

        .invoice-value {
            border-bottom: 1px dotted #000;
            min-width: 100px;
            display: inline-block;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000;
            margin-bottom: 5px;
        }

        th {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            font-weight: bold;
            background: #f0f0f0;
            font-size: 7.5pt;
            white-space: nowrap;
        }

        td {
            border-left: 1px solid #000;
            border-right: 1px solid #000;
            border-bottom: 1px solid #000;
            padding: 3px 4px;
            font-size: 7.5pt;
            vertical-align: middle;
            height: 16px;
        }

        .col-name { width: 38%; text-align: left; }
        .col-qty { width: 8%; text-align: center; }
        .col-price { width: 18%; text-align: right; }
        .col-disc { width: 16%; text-align: right; }
        .col-total { width: 20%; text-align: right; }

        .footer {
            display: flex;
            flex-direction: column;
            margin-top: 5px;
        }

        .footer-right {
            width: 100%;
            margin-bottom: 8px;
        }

        .amount-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            font-size: 9pt;
            font-weight: bold;
        }

        .amount-label {
            text-align: left;
        }

        .amount-value {
            text-align: right;
            border-bottom: 1px solid #ccc;
            min-width: 80px;
        }

        .footer-center {
            width: 100%;
            margin-bottom: 8px;
        }

        .disclaimer-box {
            border: 1px solid #000;
            border-radius: 5px;
            padding: 6px;
            font-size: 7.5pt;
            text-align: center;
            background: #f5f5f5;
            width: 100%;
        }

        .footer-left {
            width: 100%;
            text-align: center;
            font-size: 8pt;
        }

        .signature-space {
            position: relative;
            height: 70px;
            margin-top: 5px;
            z-index: 1;
        }

        .signature-space img {
            position: absolute;
            left: 84%;
            top: -85%;
            transform: translate(-50%, -50%) rotate(10deg);
            width: 90px;
            z-index: 2;
        }
    </style>
</head>
<body>

    <div class="print-bar">
        <button class="print-btn" onclick="window.print()">🖨️ Print</button>
    </div>

    @foreach($sales as $sale)
        <div class="sale-page">
            <div class="container">
                <!-- Header -->
                <div class="header">
                    <div class="header-left">
                        @if(\App\Models\Setting::get('store_logo'))
                            <div class="logo-box">
                                <img src="{{ \App\Models\Setting::get('store_logo') }}" alt="Logo">
                            </div>
                        @else
                            <div class="logo-box placeholder">
                                <img src="{{ asset('images/Bangla_LA.png') }}" alt="Logo">
                            </div>
                        @endif

                        <div class="company-info">
                            <div class="company-name">{{ \App\Models\Setting::get('store_name', config('app.name')) }}</div>
                            <div class="company-address">
                                {{ \App\Models\Setting::get('store_address', 'Default Address No. 1') }}<br>
                                Phone. {{ \App\Models\Setting::get('store_phone', '-') }}
                            </div>
                        </div>
                    </div>

                    <div class="header-right">
                        <div class="header-row">
                            <span class="header-label">Date</span>
                            <span class="header-value">
                                {{ \Carbon\Carbon::parse($sale->sale_date)->locale('en')->isoFormat('dddd, D MMMM Y') }}
                            </span>
                        </div>
                        <div class="header-row">
                            <span class="header-label">Time</span>
                            <span class="header-value">
                                {{ \Carbon\Carbon::parse($sale->created_at)->format('H:i') }}
                            </span>
                        </div>
                        <div class="header-row">
                            <span class="header-label">Dear,</span>
                            <span class="header-value">{{ $sale->customer->name ?? 'Guest' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Invoice No -->
                <div class="invoice-row">
                    <span class="invoice-label">INVOICE / RECEIPT / CASH No.</span>
                    <span class="invoice-value">{{ $sale->invoice_number }}</span>
                </div>

                <!-- Table -->
                <table>
                    <thead>
                        <tr>
                            <th class="col-name">Product Name</th>
                            <th class="col-qty">Qty</th>
                            <th class="col-price">Price</th>
                            <th class="col-disc">Discount</th>
                            <th class="col-total">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sale->items as $item)
                            <tr>
                                <td class="col-name">{{ $item->product->name ?? '-' }}</td>
                                <td class="col-qty">{{ $item->quantity }}</td>
                                <td class="col-price">@money($item->unit_price)</td>
                                <td class="col-disc">
                                    {!! $item->discount > 0 ? "<span>" . format_money($item->discount) . "</span>" : '-' !!}
                                </td>
                                <td class="col-total">@money($item->subtotal)</td>
                            </tr>
                        @endforeach

                        @for($i = 0; $i < max(0, 8 - count($sale->items)); $i++)
                            <tr>
                                <td>&nbsp;</td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endfor
                    </tbody>
                </table>

                <!-- Footer -->
                <div class="footer">
                    <div class="footer-right">
                        <div class="amount-row">
                            <span class="amount-label">Subtotal</span>
                            <span class="amount-value">@money($sale->total + $sale->global_discount)</span>
                        </div>

                        @if($sale->global_discount > 0)
                            <div class="amount-row">
                                <span class="amount-label">Extra Discount</span>
                                <span class="amount-value">- @money($sale->global_discount)</span>
                            </div>
                        @endif

                        <div class="amount-row">
                            <span class="amount-label">Total</span>
                            <span class="amount-value">@money($sale->total)</span>
                        </div>

                        <div class="amount-row">
                            <span class="amount-label">Cash Received</span>
                            <span class="amount-value">@money($sale->cash_received)</span>
                        </div>

                        <div class="amount-row">
                            <span class="amount-label">Change</span>
                            <span class="amount-value">@money($sale->change)</span>
                        </div>

                        <div class="footer-left">
                            <div class="signature-space">
                                <img src="{{ asset('images/Stamp.png') }}" alt="Stamp">
                            </div>
                        </div>
                    </div>

                    <div class="footer-center">
                        <div class="disclaimer-box">
                            Please check that the goods are in good condition when received. Purchased goods cannot be returned.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

</body>
</html>