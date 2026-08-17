<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bangla La Express Supermarket #{{ $sale->invoice_number }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Bangla_LA.png') }}">
    <style>
        @media print {
            @page {
                size: A5 portrait;
                margin: 8mm 8mm 10mm 8mm;
            }
            body {
                margin: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .print-bar {
                display: none !important;
            }
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 8.5pt;
            line-height: 1.4;
            color: #2c3e50;
            max-width: 148mm; /* A5 standard width */
            margin: 0 auto;
            background: #fff;
            padding: 10px;
        }

        .container {
            width: 100%;
        }

        /* PRINT BUTTON BAR (screen only) */
        .print-bar {
            max-width: 148mm;
            margin: 0 auto 15px auto;
            text-align: right;
        }

        .print-btn {
            background: #1e3a8a;
            color: #fff;
            border: none;
            border-radius: 4px;
            padding: 8px 16px;
            font-size: 10pt;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s;
        }

        .print-btn:hover {
            background: #1d4ed8;
        }

        /* HEADER SECTION */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            border: none;
        }
        
        .header-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .logo-box {
            display: inline-block;
            vertical-align: middle;
            margin-right: 10px;
        }
        
        .logo-box img {
            max-width: 50px;
            max-height: 50px;
            object-fit: contain;
        }

        .logo-circle {
            width: 45px;
            height: 45px;
            background-color: #1e3a8a;
            color: #ffffff;
            border-radius: 50%;
            text-align: center;
            line-height: 45px;
            font-size: 16pt;
            font-weight: bold;
        }

        .company-info {
            display: inline-block;
            vertical-align: middle;
        }

        .company-name {
            font-family: 'Times New Roman', serif;
            font-size: 13pt;
            font-weight: 800;
            text-transform: uppercase;
            color: #1e3a8a;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .company-meta {
            font-size: 7.5pt;
            color: #64748b;
            line-height: 1.3;
            margin-top: 2px;
        }

        .invoice-title-container {
            text-align: right;
        }

        .invoice-title {
            font-size: 13pt;
            font-weight: 900;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0;
        }

        .invoice-number {
            font-size: 9.5pt;
            font-weight: bold;
            color: #2563eb;
            margin-top: 3px;
        }

        /* METADATA GRID */
        .meta-grid {
            width: 100%;
            border-collapse: collapse;
            background-color: #f8fafc;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .meta-grid td {
            padding: 8px 12px;
            border: none;
            font-size: 8pt;
            width: 33.33%;
        }

        .meta-label {
            font-size: 7pt;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            display: block;
            margin-bottom: 2px;
        }

        .meta-value {
            font-size: 8.5pt;
            font-weight: 600;
            color: #1e293b;
        }

        /* MAIN PRODUCTS TABLE */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .items-table th {
            background-color: #1e3a8a;
            color: #ffffff;
            font-weight: bold;
            font-size: 8pt;
            text-transform: uppercase;
            padding: 8px 10px;
            border: none;
            letter-spacing: 0.5px;
        }
        
        .items-table th.align-left { text-align: left; }
        .items-table th.align-center { text-align: center; }
        .items-table th.align-right { text-align: right; }

        .items-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 8pt;
            color: #334155;
            vertical-align: middle;
        }

        .items-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        .col-desc { width: 45%; text-align: left; }
        .col-qty { width: 10%; text-align: center; }
        .col-price { width: 15%; text-align: right; }
        .col-disc { width: 12%; text-align: right; color: #e11d48; }
        .col-amount { width: 18%; text-align: right; font-weight: 600; }

        /* BILLING SUMMARY SECTION */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .summary-table td {
            border: none;
            padding: 0;
            vertical-align: top;
        }

        .summary-left {
            width: 53%;
            padding-right: 20px;
        }

        .summary-right {
            width: 47%;
        }

        .words-card {
            background-color: #f1f5f9;
            border-left: 3px solid #3b82f6;
            padding: 8px 10px;
            border-radius: 0 4px 4px 0;
            font-size: 7.5pt;
            margin-bottom: 12px;
        }

        .words-title {
            font-weight: bold;
            color: #475569;
            text-transform: uppercase;
            font-size: 6.5pt;
            margin-bottom: 3px;
            letter-spacing: 0.5px;
        }

        .words-text {
            color: #1e293b;
            font-style: italic;
        }

        .disclaimer-text {
            font-size: 7pt;
            color: #64748b;
            line-height: 1.3;
        }

        .amount-row-table {
            width: 100%;
            border-collapse: collapse;
        }

        .amount-row-table td {
            padding: 4px 0;
            font-size: 8pt;
            color: #475569;
        }

        .amount-row-table tr.total-row td {
            font-size: 10pt;
            font-weight: bold;
            color: #1e3a8a;
            border-top: 1.5px solid #1e3a8a;
            border-bottom: 1.5px solid #1e3a8a;
            padding: 6px 0;
        }

        .amount-label {
            text-align: left;
        }

        .amount-value {
            text-align: right;
            font-weight: 600;
            color: #1e293b;
        }
        
        .total-row .amount-value {
            color: #1e3a8a;
        }

        /* SIGNATURE & STAMP STYLING */
        .stamp-container {
            height: 40px;
            position: relative;
        }
        
        .stamp-container img {
            position: absolute;
            right: 10px;
            top: -30px;
            opacity: 0.8;
            transform: rotate(8deg);
            width: 120px;
            z-index: 10;
        }

        /* FOOTER BRANDING */
        .footer-branding {
            text-align: center;
            margin-top: 25px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 10px;
            font-size: 7.5pt;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="print-bar">
        <button class="print-btn" onclick="window.print()">🖨️ Print Invoice</button>
    </div>

    <div class="container">
        <table class="header-table">
            <tr>
                <td>
                    <div class="logo-box">
                        @if(\App\Models\Setting::get('store_logo'))
                            <img src="{{ \App\Models\Setting::get('store_logo') }}" alt="Logo">
                        @else
                            <div class="logo-circle"> <img src="{{ asset('images/Navkar.png') }}" alt="Logo"></div>
                        @endif
                    </div>
                    <div class="company-info">
                        <h1 class="company-name">{{ \App\Models\Setting::get('store_name', config('app.name')) }}</h1>
                        <div class="company-meta">
                            C.R. No: 231172 &nbsp;|&nbsp; Phone: {{ \App\Models\Setting::get('store_phone', '-') }}<br>
                            {{ \App\Models\Setting::get('store_address', 'Al Wukair, Al Wakra Municipality, Qatar') }}
                        </div>
                    </div>
                </td>
                <td class="invoice-title-container">
                    <h2 class="invoice-title">Tax Invoice</h2>
                    <div class="invoice-number">#{{ $sale->invoice_number }}</div>
                </td>
            </tr>
        </table>

        <table class="meta-grid">
            <tr>
                <td>
                    <span class="meta-label">Date &amp; Time</span>
                    <span class="meta-value">{{ $sale->sale_date->locale('en')->isoFormat('D MMMM Y') }}, {{ $sale->created_at->timezone('Asia/Qatar')->format('H:i') }}</span>
                </td>
                <td>
                    <span class="meta-label">Customer</span>
                    <span class="meta-value">{{ $sale->customer->name ?? 'Guest / Cash Customer' }}</span>
                </td>
                <td>
                    <span class="meta-label">Payment Mode</span>
                    <span class="meta-value">Cash / POS Terminal</span>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th class="col-desc align-left">Product Name</th>
                    <th class="col-qty align-center">Qty</th>
                    <th class="col-price align-right">Price</th>
                    <th class="col-disc align-right">Disc.</th>
                    <th class="col-amount align-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td class="col-desc">{{ $item->product->name }}</td>
                    <td class="col-qty">{{ $item->quantity }}</td>
                    <td class="col-price">@money($item->unit_price)</td>
                    <td class="col-disc">
                        {!! $item->discount > 0 ? "<span>- " . format_money($item->discount) . "</span>" : '-' !!}
                    </td>
                    <td class="col-amount">@money($item->subtotal)</td>
                </tr>
                @endforeach

                {{-- Empty Spacer Rows to Fill the Page Height --}}
                @for($i = 0; $i < max(0, 5 - count($sale->items)); $i++)
                <tr>
                    <td class="col-desc">&nbsp;</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                @endfor
            </tbody>
        </table>

        <table class="summary-table">
            <tr>
                <td class="summary-left">
                    <div class="words-card">
                        <div class="words-title">Amount in Words</div>
                        <div class="words-text">
                            {{ ucfirst(Number::spell($sale->total)) }} Qatari Riyals Only
                        </div>
                    </div>
                    <div class="disclaimer-text">
                        <strong>Terms &amp; Conditions:</strong> Please check that the goods are in good condition when received. Purchased goods cannot be returned or replaced.
                    </div>
                    
                    @if(file_exists(public_path('images/Stamp.png')))
                    <div class="stamp-container">
                        <img src="{{ asset('images/Stamp.png') }}" alt="Authorized Stamp">
                    </div>
                    @endif
                </td>
                
                <td class="summary-right">
                    <table class="amount-row-table">
                        <tr>
                            <td class="amount-label">Subtotal</td>
                            <td class="amount-value">@money($sale->total + $sale->global_discount)</td>
                        </tr>

                        @if($sale->global_discount > 0)
                        <tr>
                            <td class="amount-label">Extra Discount</td>
                            <td class="amount-value">- @money($sale->global_discount)</td>
                        </tr>
                        @endif

                        <tr class="total-row">
                            <td class="amount-label">Total Amount</td>
                            <td class="amount-value">@money($sale->total)</td>
                        </tr>
                        <tr>
                            <td class="amount-label" style="padding-top: 8px;">Cash Paid</td>
                            <td class="amount-value" style="padding-top: 8px;">@money($sale->cash_received)</td>
                        </tr>
                        <tr>
                            <td class="amount-label">Balance Change</td>
                            <td class="amount-value">@money($sale->change)</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <div class="footer-branding">
            *** Thank You For Shopping At Navkar Trading and Services ***
        </div>
    </div>

</body>
</html>