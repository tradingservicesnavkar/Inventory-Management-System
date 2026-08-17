<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $storeName }}</title>
    <style>
        :root {
            --ink: #1a1a1a;
            --muted: #6b6b6b;
            --faint: #9a9a9a;
            --rule: #1f1f1f;
            --hair: #e2e2e2;
            --accent: #0b4f6c;
            --accent-light: #e7f1f5;
            --teal: #0e7c86;
            --gold: #b8862c;
            --gold-light: #fbf1de;
            --income: #0f7a4a;
            --income-light: #e5f5ec;
            --expense: #b3261e;
            --expense-light: #fbe9e8;
            --paper: #ffffff;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            line-height: 1.55;
            color: var(--ink);
            margin: 0;
            padding: 0 48px 44px;
            background: var(--paper);
        }

        .top-bar {
            height: 8px;
            margin: 0 -48px 34px;
            background: linear-gradient(90deg, var(--accent) 0%, var(--teal) 55%, var(--gold) 100%);
        }

        /* ===== Header ===== */
        .header-container {
            border-bottom: 3px solid var(--accent);
            padding-bottom: 18px;
            margin-bottom: 22px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .company-info h1 {
            margin: 0 0 6px 0;
            font-size: 21px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: var(--ink);
        }
        .company-info p {
            margin: 1px 0;
            font-size: 10.5px;
            color: var(--muted);
        }
        .report-meta { text-align: right; }
        .report-title {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            color: #fff;
            background: var(--accent);
            padding: 5px 12px;
            border-radius: 3px;
            margin-bottom: 9px;
        }
        .meta-item {
            font-size: 10.5px;
            color: var(--muted);
            margin: 1px 0;
        }
        .meta-item strong { color: var(--ink); font-weight: 600; }

        /* ===== Period banner ===== */
        .period-banner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--accent-light);
            border-left: 4px solid var(--teal);
            border-radius: 4px;
            padding: 10px 16px;
            margin-bottom: 22px;
            font-size: 11px;
        }
        .period-banner .label {
            color: var(--teal);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 9.5px;
            font-weight: 700;
            margin-right: 6px;
        }
        .period-banner .value { font-weight: 600; color: var(--ink); }

        /* ===== Table ===== */
        table { width: 100%; border-collapse: collapse; margin-bottom: 22px; }
        thead th {
            padding: 10px 6px;
            text-align: left;
            font-weight: 700;
            font-size: 9.5px;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #fff;
            background: var(--accent);
        }
        thead th:first-child { border-radius: 3px 0 0 0; }
        thead th:last-child { border-radius: 0 3px 0 0; }
        tbody td {
            padding: 9px 6px;
            border-bottom: 1px solid var(--hair);
            vertical-align: top;
            color: var(--ink);
            font-size: 11.5px;
        }
        tbody tr:nth-child(even) { background-color: #f5f9fa; }
        tbody tr:hover { background-color: var(--accent-light); }
        tbody tr:last-child td { border-bottom: 2px solid var(--accent); }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .mono { font-family: 'Courier New', Courier, monospace; font-size: 11.5px; }

        .row-index { color: var(--faint); font-size: 10.5px; }
        .category-name { font-weight: 600; color: var(--accent); }
        .sub-line { font-size: 9.5px; color: var(--teal); margin-top: 3px; line-height: 1.4; }
        .sub-line.ref { color: #aaa; }

        /* ===== Badges ===== */
        .badge {
            display: inline-block;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 3px;
        }
        .badge-income { color: #fff; background: var(--income); }
        .badge-expense { color: #fff; background: var(--expense); }

        /* ===== Summary ===== */
        .summary-section {
            display: flex;
            justify-content: flex-end;
            margin-top: 8px;
            page-break-inside: avoid;
        }
        .summary-table {
            width: 46%;
            border-collapse: collapse;
            background: #fbfbfc;
            border: 1px solid var(--hair);
            border-radius: 6px;
            overflow: hidden;
        }
        .summary-table td {
            padding: 8px 14px;
            border: none;
            border-bottom: 1px solid var(--hair);
            font-size: 11px;
        }
        .summary-table tr:last-of-type td:not(.summary-row-total td) { border-bottom: none; }
        .summary-table .label-cell { color: var(--muted); }
        .summary-table .amount-cell { text-align: right; font-family: 'Courier New', Courier, monospace; }
        .summary-row-total td {
            border-bottom: none;
            border-top: 2px solid var(--gold);
            background: var(--gold-light);
            padding-top: 12px;
            padding-bottom: 12px;
            font-size: 15px;
            font-weight: 700;
        }
        .summary-row-total .label-cell { color: var(--ink); }
        .amount-positive { color: var(--income); font-weight: 600; }
        .amount-negative { color: var(--expense); font-weight: 600; }
        .summary-row-total .amount-cell { color: var(--gold); }

        /* ===== Signatures ===== */
        .signature-area {
            margin-top: 70px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .signature-box { width: 28%; text-align: center; }
        .signature-box .role-label {
            font-size: 10.5px;
            font-weight: 600;
            color: var(--accent);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .signature-line {
            margin-top: 60px;
            border-top: 2px solid var(--teal);
            width: 85%;
            margin-left: auto;
            margin-right: auto;
        }
        .signature-box .role-sub {
            font-size: 9.5px;
            color: var(--muted);
            margin-top: 6px;
        }

        /* ===== Footer ===== */
        .doc-footer {
            margin-top: 40px;
            padding-top: 12px;
            border-top: 2px solid var(--accent-light);
            font-size: 9px;
            color: var(--faint);
            text-align: center;
        }

        @media print {
            body { padding: 0 6mm; margin: 0; }
            .no-print { display: none !important; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .top-bar { margin: 0 -6mm 30px; }
            .badge-income { color: #fff !important; background: var(--income) !important; }
            .badge-expense { color: #fff !important; background: var(--expense) !important; }
            .header-container { border-bottom: 3px solid var(--accent) !important; }
            thead th { background: var(--accent) !important; color: #fff !important; }
            tbody td { border-bottom: 1px solid #ccc !important; }
            .summary-row-total td { border-top: 2px solid var(--gold) !important; background: var(--gold-light) !important; }
        }

        .btn-print {
            background-color: #2563eb;
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn-print:hover { background-color: #1d4ed8; }
    </style>
</head>
<body>

    <div class="top-bar"></div>

    <div class="no-print" style="text-align: right; margin-bottom: 20px;">
        <button onclick="window.print()" class="btn-print">🖨️ Print Report</button>
    </div>

    <div class="header-container">
        <div class="company-info">
            <h1>{{ $storeName }}</h1>
            <p>{{ $storeAddress }}</p>
            @if($storePhone !== '-')
                <p>Telp: {{ $storePhone }}</p>
            @endif
        </div>
        <div class="report-meta">
            <div class="report-title">Cash Flow Report</div>
            <div class="meta-item">Printed: <strong>{{ now()->setTimezone('Asia/Qatar')->translatedFormat('d F Y, H:i') }}</strong></div>
            <div class="meta-item">By: <strong>{{ auth()->user()->name ?? 'Admin' }}</strong></div>
        </div>
    </div>

    <div class="period-banner">
        <div><span class="label">Reporting Period</span><span class="value">{{ $periodText }}</span></div>
        <div><span class="label">Opening Balance</span><span class="value">{{ \Carbon\Carbon::parse($openingBalanceDate)->format('d M Y') }}</span></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">Date</th>
                <th width="10%">Type</th>
                <th width="18%">Category</th>
                <th width="40%">Description</th>
                <th width="15%" class="text-right">Buying Price</th>
                <th width="15%" class="text-right">Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cashFlows as $index => $cf)
                <tr>
                    <td class="text-center row-index">{{ $index + 1 }}</td>
                    <td>{{ $cf->transaction_date->format('d M Y') }}</td>

                    <td>
                        @if($cf->category->type === \App\Enums\FinanceCategoryType::Income)
                            <span class="badge badge-income">Income</span>
                        @else
                            <span class="badge badge-expense">Expense</span>
                        @endif
                    </td>

                    <td class="category-name">
                        {{ $cf->category->name ?? '-' }}
                    </td>

                    <td>
                        {{ $cf->description }}

                        @if($cf->reference instanceof \App\Models\Sale)
                            @foreach($cf->reference->items as $item)
                                <div class="sub-line">
                                    {{ $item->product->name ?? '-' }} &mdash; Cost Price: @money($item->cost_price)
                                </div>
                            @endforeach
                        @endif

                        @if($cf->external_reference)
                            <div class="sub-line">Ref: {{ $cf->external_reference }}</div>
                        @else
                            <div class="sub-line ref">Ref: {{ $cf->code }}</div>
                        @endif
                    </td>

                    <td class="text-right mono">
                        @if($cf->reference instanceof \App\Models\Sale)
                            {{ number_format(
                                $cf->reference->items->sum(fn($item) => $item->cost_price * $item->quantity),
                                0,
                                ',',
                                '.'
                            ) }}
                        @else
                            &mdash;
                        @endif
                    </td>

                    <td class="text-right mono">
                        {{ number_format($cf->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 34px; color: #888;">
                        No transactions selected.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-section">
        <table class="summary-table">
            <tr>
                <td class="label-cell">Opening Balance ({{ \Carbon\Carbon::parse($openingBalanceDate)->format('d M Y') }})</td>
                <td class="amount-cell">{{ number_format($openingBalanceAmount, 0, ',') }}</td>
            </tr>
            <tr>
                <td class="label-cell">Total Buying Price</td>
                <td class="amount-cell">{{ number_format($totalBuyingPrice, 0, ',') }}</td>
            </tr>
            <tr>
                <td class="label-cell">Total Income</td>
                <td class="amount-cell amount-positive">+ {{ number_format($totalIncome, 0, ',') }}</td>
            </tr>
            <tr>
                <td class="label-cell">Total Expense</td>
                <td class="amount-cell amount-negative">- {{ number_format($totalExpense, 0, ',') }}</td>
            </tr>
            <tr class="summary-row-total">
                <td class="label-cell">Estimated Final Balance</td>
                <td class="amount-cell">QAR {{ number_format($estimatedFinalBalance, 0, ',') }}</td>
            </tr>
        </table>
    </div>

    <div class="signature-area">
        <div class="signature-box">
            <div class="role-label">Created By</div>
            <div class="signature-line"></div>
            <div class="role-sub">(Finance Admin)</div>
        </div>
        <div class="signature-box">
            <div class="role-label">Checked By</div>
            <div class="signature-line"></div>
            <div class="role-sub">(Ops Manager)</div>
        </div>
        <div class="signature-box">
            <div class="role-label">Approved By</div>
            <div class="signature-line"></div>
            <div class="role-sub">(Store Owner)</div>
        </div>
    </div>

    <div class="doc-footer">
        This is a system-generated report. Figures are estimates based on selected transactions and may be subject to review.
    </div>

</body>
</html>