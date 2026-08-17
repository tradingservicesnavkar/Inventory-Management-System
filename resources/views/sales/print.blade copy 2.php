<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bangla LA Express Supermarket #{{ $sale->invoice_number }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Bangla_LA.png') }}">
    <style>
        :root {
            --brand-navy: #0d2b4e;
            --brand-navy-light: #133a63;
            --brand-gold: #c8952f;
            --brand-gold-light: #e6c580;
            --text-dark: #1c1c1c;
            --border-soft: #d7dde3;
            --row-stripe: #f4f7fa;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 0;
            }
            body {
                margin: 12mm 14mm;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .print-bar {
                display: none !important;
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.4;
            color: var(--text-dark);
            max-width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            padding: 16px;
        }

        .container {
            width: 100%;
            display: flex;
            flex-direction: column;
            min-height: calc(297mm - 32px);
        }

        /* PRINT BUTTON BAR (screen only) */
        .print-bar {
            max-width: 210mm;
            margin: 0 auto 12px auto;
            text-align: right;
        }

        .print-btn {
            background: var(--brand-navy);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-size: 11pt;
            font-family: Arial, sans-serif;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }

        .print-btn:hover {
            background: var(--brand-navy-light);
        }

        /* HEADER */
        .header {
            display: flex;
            width: 100%;
            justify-content: space-between;
            align-items: center;
            background: var(--brand-navy);
            color: #fff;
            padding: 18px 22px;
            border-radius: 8px 8px 0 0;
            border-bottom: 4px solid var(--brand-gold);
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .logo-box {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 14px;
            flex-shrink: 0;
            background: #fff;
            border-radius: 8px;
            padding: 4px;
        }

        .logo-box img {
            max-width: 52px;
            max-height: 52px;
            object-fit: contain;
        }

        .logo-box.placeholder {
            font-size: 20pt;
            font-weight: bold;
            font-family: 'Times New Roman', serif;
            color: var(--brand-navy);
        }

        .company-info {
            text-align: left;
        }

        .company-name {
            font-family: 'Times New Roman', serif;
            font-size: 20pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 3px;
            color: #fff;
        }

        .company-name .cr-no {
            font-size: 9pt;
            font-weight: 400;
            color: var(--brand-gold-light);
            margin-top: 3px;
            letter-spacing: 0.3px;
        }

        .company-address {
            font-size: 9pt;
            color: #e6ecf3;
        }

        .header-right {
            text-align: right;
            font-size: 9.5pt;
            color: #fff;
        }

        .header-row {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 6px;
        }

        .header-label {
            white-space: nowrap;
            margin-right: 8px;
            color: var(--brand-gold-light);
            font-weight: 600;
        }

        .header-value {
            min-width: 130px;
            text-align: right;
        }

        /* INVOICE BAND */
        .invoice-row {
            background: var(--row-stripe);
            border: 1px solid var(--border-soft);
            border-top: none;
            padding: 10px 22px;
            font-weight: bold;
            font-size: 10.5pt;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .invoice-label {
            font-style: italic;
            color: var(--brand-navy);
            letter-spacing: 0.4px;
        }

        .invoice-value {
            color: var(--brand-navy);
            border-bottom: 2px dotted var(--brand-gold);
            padding: 0 6px 2px 6px;
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid var(--border-soft);
            margin-top: 18px;
        }

        th {
            border: none;
            padding: 10px 8px;
            text-align: center;
            font-weight: 600;
            background: var(--brand-navy);
            color: #fff;
            font-size: 9.5pt;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        th:first-child { border-radius: 0; }

        td {
            border-bottom: 1px solid var(--border-soft);
            padding: 8px;
            font-size: 10pt;
            vertical-align: middle;
            height: 20px;
        }

        tbody tr:nth-child(even) {
            background: var(--row-stripe);
        }

        .col-name { width: 38%; text-align: left; }
        .col-qty { width: 8%; text-align: center; }
        .col-price { width: 18%; text-align: right; }
        .col-disc { width: 16%; text-align: right; }
        .col-total { width: 20%; text-align: right; font-weight: 600; color: var(--brand-navy); }

        /* FOOTER */
        .footer {
            display: flex;
            flex-direction: column;
            margin-top: 16px;
            flex-grow: 1;
        }

        .footer-right {
            width: 100%;
            margin-left: auto;
            max-width: 320px;
            align-self: flex-end;
        }

        .amount-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            font-size: 10.5pt;
        }

        .amount-row.total-highlight {
            background: var(--brand-navy);
            color: #fff;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 12pt;
            font-weight: bold;
            margin: 6px 0;
        }

        .amount-label {
            text-align: left;
        }

        .amount-value {
            text-align: right;
            min-width: 90px;
        }

        .words-box {
            margin-top: 14px;
            background: #fdf6ea;
            border: 1px dashed var(--brand-gold);
            border-radius: 6px;
            padding: 10px 14px;
            font-size: 9.5pt;
            color: var(--brand-navy);
        }

        .words-box strong {
            color: var(--brand-gold);
            text-transform: uppercase;
            font-size: 8.5pt;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 3px;
        }

        .footer-center {
            width: 100%;
            margin-top: 20px;
        }

        .disclaimer-box {
            border: 1px solid var(--border-soft);
            border-radius: 6px;
            padding: 10px;
            font-size: 9pt;
            text-align: center;
            background: var(--row-stripe);
            color: #555;
            width: 100%;
        }

        .footer-left {
            width: 100%;
            text-align: center;
            font-size: 9pt;
            margin-top: 10px;
        }

        .signature-space {
            position: relative;
            height: 80px;
            margin-top: 10px;
            z-index: 1;
        }

        .signature-space img {
            position: absolute;
            left: 84%;
            top: -85%;
            opacity: .8;
            transform: translate(-50%, -50%) rotate(10deg);
            width: 190px;
            z-index: 2;
        }

        .thank-you {
            text-align: center;
            margin-top: auto;
            padding-top: 20px;
            font-size: 9pt;
            color: var(--brand-navy);
            font-style: italic;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    @php
        /**
         * Convert a numeric amount into English words, e.g. 1245.50
         * -> "One Thousand Two Hundred Forty Five Riyals and Fifty Dirhams"
         * Adjust the major/minor unit labels below to match your currency.
         */
        function amountToWords($amount, $majorUnit = 'Riyals', $minorUnit = 'Dirhams')
        {
            $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
                'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
                'Seventeen', 'Eighteen', 'Nineteen'];
            $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

            $convertBelowThousand = function ($num) use ($ones, $tens, &$convertBelowThousand) {
                if ($num == 0) return '';
                if ($num < 20) return $ones[$num] . ' ';
                if ($num < 100) return $tens[intdiv($num, 10)] . ' ' . $convertBelowThousand($num % 10);
                return $ones[intdiv($num, 100)] . ' Hundred ' . $convertBelowThousand($num % 100);
            };

            $convertWhole = function ($num) use (&$convertWhole, $convertBelowThousand) {
                if ($num == 0) return 'Zero';
                $segments = [
                    [1000000000, 'Billion'],
                    [1000000, 'Million'],
                    [1000, 'Thousand'],
                ];
                $result = '';
                foreach ($segments as [$value, $label]) {
                    if ($num >= $value) {
                        $result .= $convertBelowThousand(intdiv($num, $value)) . $label . ' ';
                        $num %= $value;
                    }
                }
                $result .= $convertBelowThousand($num);
                return trim(preg_replace('/\s+/', ' ', $result));
            };

            $amount = round((float) $amount, 2);
            $whole = (int) floor($amount);
            $fraction = (int) round(($amount - $whole) * 100);

            $words = $convertWhole($whole) . ' ' . $majorUnit;
            if ($fraction > 0) {
                $words .= ' and ' . $convertWhole($fraction) . ' ' . $minorUnit;
            }
            return $words . ' Only';
        }
    @endphp

    <!-- Print Button (hidden when printing) -->
    <div class="print-bar">
        <button class="print-btn" onclick="window.print()">🖨️ Print</button>
    </div>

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
                        <img src="{{ asset('images/Navkar.png') }}" alt="Logo">
                    </div>
                @endif
                <div class="company-info">
                    <div class="company-name">
                        {{ \App\Models\Setting::get('store_name', config('app.name')) }}
                        <div class="cr-no">C.R. No: 231172</div>
                    </div>
                    <div class="company-address">
                        {{ \App\Models\Setting::get('store_address', 'Default Address No. 1') }}<br>
                        Phone. {{ \App\Models\Setting::get('store_phone', '-') }}
                    </div>
                </div>
            </div>

            <div class="header-right">
                <div class="header-row">
                    <span class="header-label">Date</span>
                    <span class="header-value">{{ $sale->sale_date->locale('en')->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
                <div class="header-row">
                    <span class="header-label">Time</span>
                    <span class="header-value">{{ $sale->created_at->timezone('Asia/Qatar')->format('H:i') }}</span>
                </div>
                <div class="header-row">
                    <span class="header-label">Dear,</span>
                    <span class="header-value">{{ $sale->customer->name ?? 'Guest' }}</span>
                </div>
            </div>
        </div>

        <!-- Invoice No Line -->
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
                @php
                    $finalPrice = $item->unit_price - $item->discount;
                @endphp

                <tr>
                    <td class="col-name">{{ $item->product->name }}</td>
                    <td class="col-qty">{{ $item->quantity }}</td>
                    <td class="col-price">@money($item->unit_price)</td>
                    <td class="col-disc">{!! $item->discount > 0 ? "<span>" . format_money($item->discount) . "</span>" : '-' !!}</td>
                    <td class="col-total">@money($item->subtotal)</td>
                </tr>
                @endforeach

                {{-- Fill empty rows to maintain size --}}
                @for($i = 0; $i < max(0, 12 - count($sale->items)); $i++)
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

                <div class="amount-row total-highlight">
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
            </div>

            <div class="words-box">
                <strong>Amount in Words</strong>
                {{ amountToWords($sale->total) }}
            </div>

            <div class="footer-left">
                <div class="signature-space">
                    <!-- <img src="{{ asset('images/Stamp.png') }}" alt="Stamp"> -->
                </div>
            </div>

            <div class="footer-center">
                <div class="disclaimer-box">
                    Please check that the goods are in good condition when received. Purchased goods cannot be returned.
                </div>
            </div>

            <div class="thank-you">Thank you for shopping with us!</div>
        </div>
    </div>

</body>
</html>