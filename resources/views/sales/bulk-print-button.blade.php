<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Sales Report</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Bangla_LA.png') }}">

    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm 10mm;
            }

            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-bar {
                display: none !important;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }

            .page-footer {
                position: fixed;
                bottom: -8mm;
                left: 0;
                right: 0;
            }
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 9pt;
            color: #1a1a1a;
            background: #fff;
            margin: 0 auto;
            padding: 20px;
            max-width: 1150px;
            line-height: 1.4;
        }

        .print-bar {
            text-align: right;
            margin-bottom: 14px;
        }

        .print-btn {
            background: #111827;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 9px 18px;
            font-size: 10pt;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0,0,0,0.15);
        }

        .print-btn:hover {
            background: #1f2937;
        }

        /* ---------- Letterhead ---------- */
        .report-header {
            display: flex;
            align-items: center;
            padding-bottom: 14px;
            margin-bottom: 4px;
            border-bottom: 2.5px solid #111827;
        }

        .logo-box {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 14px;
            flex-shrink: 0;
        }

        .logo-box img {
            max-width: 58px;
            max-height: 58px;
            object-fit: contain;
        }

        .company-name {
            font-family: 'Times New Roman', serif;
            font-size: 17pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #111827;
        }

        .company-address {
            font-size: 8pt;
            color: #4b5563;
            margin-top: 2px;
        }

        .report-meta {
            margin-left: auto;
            text-align: right;
            font-size: 8pt;
            color: #374151;
        }

        .report-meta div {
            margin-bottom: 2px;
        }

        .report-meta b {
            color: #111827;
        }

        .header-divider {
            height: 4px;
            background: linear-gradient(to right, #111827 0%, #6b7280 60%, transparent 100%);
            margin-bottom: 16px;
        }

        .report-title-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            margin-bottom: 14px;
        }

        .report-title {
            font-size: 14pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #111827;
        }

        .report-subtitle {
            font-size: 8pt;
            color: #6b7280;
            font-style: italic;
        }

        /* ---------- Summary strip ---------- */
        .summary-strip {
            display: flex;
            gap: 14px;
            margin-bottom: 18px;
        }

        .summary-item {
            flex: 1;
            border: 1px solid #e5e7eb;
            border-left: 3px solid #111827;
            border-radius: 4px;
            padding: 8px 14px;
            background: #f9fafb;
        }

        .summary-item .label {
            font-size: 7.5pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
            margin-bottom: 3px;
        }

        .summary-item .value {
            font-size: 12pt;
            font-weight: 700;
            color: #111827;
        }

        /* ---------- Table ---------- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        thead th {
            background: #111827;
            color: #fff;
            border: 1px solid #111827;
            padding: 7px 8px;
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            text-align: center;
            white-space: nowrap;
        }

        .sale-group-row td {
            background: #eef1f5;
            border: 1px solid #d1d5db;
            padding: 6px 8px;
            font-size: 8.5pt;
            font-weight: 700;
            color: #111827;
        }

        .sale-group-row .meta-sep {
            color: #9ca3af;
            font-weight: 400;
            margin: 0 6px;
        }

        .item-row td {
            border-left: 1px solid #e5e7eb;
            border-right: 1px solid #e5e7eb;
            border-bottom: 1px solid #f0f0f0;
            padding: 4px 8px;
            font-size: 8pt;
            vertical-align: middle;
        }

        .item-row:nth-child(even) td {
            background: #fafafa;
        }

        .sale-total-row td {
            border: 1px solid #d1d5db;
            border-top: 1.5px solid #9ca3af;
            padding: 5px 8px;
            font-size: 8.5pt;
            font-weight: 700;
            background: #f3f4f6;
            color: #111827;
        }

        .col-no { width: 3%; text-align: center; color: #9ca3af; }
        .col-product { width: 30%; text-align: left; }
        .col-qty { width: 6%; text-align: center; }
        .col-price { width: 12%; text-align: right; }
        .col-disc { width: 10%; text-align: right; color: #b91c1c; }
        .col-amount { width: 12%; text-align: right; font-weight: 600; }

        .status-pill {
            display: inline-block;
            padding: 2px 10px;
            border-radius: 10px;
            font-size: 7pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            background: #e5e7eb;
            color: #374151;
        }

        /* ---------- Grand Total ---------- */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 6px;
            margin-bottom: 30px;
        }

        .grand-total-table {
            width: 340px;
            border-collapse: collapse;
            border: 1px solid #111827;
        }

        .grand-total-table td {
            padding: 7px 12px;
            font-size: 9pt;
            border-bottom: 1px solid #e5e7eb;
        }

        .grand-total-table tr:last-child td {
            border-bottom: none;
        }

        .grand-total-table .label {
            font-weight: 600;
            background: #f9fafb;
            text-align: left;
            color: #4b5563;
        }

        .grand-total-table .value {
            text-align: right;
            font-weight: 700;
            color: #111827;
        }

        .grand-total-table .grand-row .label,
        .grand-total-table .grand-row .value {
            background: #111827;
            color: #fff;
            font-size: 10.5pt;
        }

        /* ---------- Signature ---------- */
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 10px;
        }

        .signature-block {
            width: 200px;
            text-align: center;
            font-size: 8pt;
            color: #4b5563;
        }

        .signature-line {
            border-top: 1px solid #111827;
            margin-bottom: 5px;
            padding-top: 32px;
        }

        /* ---------- Footer ---------- */
        .page-footer {
            display: flex;
            justify-content: space-between;
            font-size: 7pt;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 6px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="print-bar">
        <button class="print-btn" onclick="window.print()">🖨️ Print Report</button>
    </div>

    <!-- Letterhead -->
    <div class="report-header">
        @if(\App\Models\Setting::get('store_logo'))
            <div class="logo-box">
                <img src="{{ \App\Models\Setting::get('store_logo') }}" alt="Logo">
            </div>
        @else
            <div class="logo-box">
                <img src="{{ asset('images/Bangla_LA.png') }}" alt="Logo">
            </div>
        @endif

        <div>
            <div class="company-name">{{ \App\Models\Setting::get('store_name', config('app.name')) }}</div>
            <div class="company-address">
                {{ \App\Models\Setting::get('store_address', 'Default Address No. 1') }} &nbsp;·&nbsp;
                Phone: {{ \App\Models\Setting::get('store_phone', '-') }}
            </div>
        </div>

        <div class="report-meta">
            <div><b>Report Generated:</b> {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</div>
            <div><b>Prepared By:</b> {{ Auth::user()->name ?? '-' }}</div>
            <div><b>Reference:</b> BLK-{{ strtoupper(Str::random(6)) }}</div>
        </div>
    </div>
    <div class="header-divider"></div>

    <div class="report-title-row">
        <div class="report-title">Bulk Sales Report</div>
        <div class="report-subtitle">Consolidated invoice detail &amp; totals</div>
    </div>

    <!-- Quick summary strip -->
    <div class="summary-strip">
        <div class="summary-item">
            <div class="label">Invoices</div>
            <div class="value">{{ $sales->count() }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Total Items Sold</div>
            <div class="value">{{ $sales->sum(fn($s) => $s->items->sum('quantity')) }}</div>
        </div>
        <div class="summary-item">
            <div class="label">Total Discount</div>
            <div class="value">@money($sales->sum('global_discount') + $sales->sum(fn($s) => $s->items->sum('discount')))</div>
        </div>
        <div class="summary-item">
            <div class="label">Grand Total</div>
            <div class="value">@money($sales->sum('total'))</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="col-no">#</th>
                <th class="col-product">Product</th>
                <th class="col-qty">Qty</th>
                <th class="col-price">Price</th>
                <th class="col-disc">Discount</th>
                <th class="col-amount">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sales as $sale)
                <!-- Sale group header row -->
                <tr class="sale-group-row">
                    <td colspan="6">
                        Invoice #{{ $sale->invoice_number }}
                        <span class="meta-sep">|</span> {{ \Carbon\Carbon::parse($sale->sale_date)->format('d M Y') }}
                        <span class="meta-sep">|</span> Customer: {{ $sale->customer->name ?? 'Guest' }}
                        <span class="meta-sep">|</span> Served by: {{ $sale->creator->name ?? '-' }}
                        <span class="meta-sep">|</span>
                        <span class="status-pill">{{ $sale->status?->label() ?? $sale->status }}</span>
                    </td>
                </tr>

                <!-- Item rows -->
                @foreach($sale->items as $index => $item)
                    <tr class="item-row">
                        <td class="col-no">{{ $index + 1 }}</td>
                        <td class="col-product">{{ $item->product->name ?? '-' }}</td>
                        <td class="col-qty">{{ $item->quantity }}</td>
                        <td class="col-price">@money($item->unit_price)</td>
                        <td class="col-disc">{{ $item->discount > 0 ? '-' . format_money($item->discount) : '—' }}</td>
                        <td class="col-amount">@money($item->subtotal)</td>
                    </tr>
                @endforeach

                <!-- Per-sale total row -->
                <tr class="sale-total-row">
                    <td colspan="4"></td>
                    <td style="text-align:right;">
                        Sale Total
                        @if($sale->global_discount > 0)
                            <br><span style="font-weight:400; font-size:7.5pt; color:#6b7280;">(after -@money($sale->global_discount) discount)</span>
                        @endif
                    </td>
                    <td style="text-align:right;">@money($sale->total)</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Grand Total -->
    <div class="totals-section">
        <table class="grand-total-table">
            <tr>
                <td class="label">Total Invoices</td>
                <td class="value">{{ $sales->count() }}</td>
            </tr>
            <tr>
                <td class="label">Total Items Sold</td>
                <td class="value">{{ $sales->sum(fn($s) => $s->items->sum('quantity')) }}</td>
            </tr>
            <tr>
                <td class="label">Total Discount Applied</td>
                <td class="value">-@money($sales->sum('global_discount') + $sales->sum(fn($s) => $s->items->sum('discount')))</td>
            </tr>
            <tr class="grand-row">
                <td class="label">Grand Total</td>
                <td class="value">@money($sales->sum('total'))</td>
            </tr>
        </table>
    </div>

    <!-- Signature -->
    <div class="signature-section">
        <div class="signature-block">
            <div class="signature-line">Prepared By</div>
        </div>
        <div class="signature-block">
            <div class="signature-line">Checked By</div>
        </div>
        <div class="signature-block">
            <div class="signature-line">Approved By</div>
        </div>
    </div>

    <div class="page-footer">
        <span>{{ \App\Models\Setting::get('store_name', config('app.name')) }} — Bulk Sales Report</span>
        <span>Generated on {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</span>
    </div>

</body>
</html>