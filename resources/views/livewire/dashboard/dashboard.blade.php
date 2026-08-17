<div>
    <div class="space-y-6">
        <!-- Filter Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-card p-4 rounded-lg border border-border shadow-sm">
        <div>
            <h2 class="text-lg font-semibold text-foreground">Overview</h2>
            <p class="text-sm text-muted-foreground">Monitor your business performance at a glance.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <!-- Period Selector -->
            <select wire:model.live="dateFilter" class="h-9 w-[180px] rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                @foreach(\App\Enums\DatePeriod::cases() as $period)
                    <option value="{{ $period->value }}">{{ $period->label() }}</option>
                @endforeach
            </select>

            <!-- Custom Date Range -->
            <!-- Custom Date Range (Flatpickr) -->
            <div x-show="$wire.dateFilter === 'custom'" x-transition class="flex items-center gap-2"
                 x-data="{
                     init() {
                         flatpickr(this.$refs.picker, {
                             mode: 'range',
                             dateFormat: 'Y-m-d',
                             defaultDate: [this.$wire.customStartDate, this.$wire.customEndDate],
                             onChange: (selectedDates, dateStr, instance) => {
                                 if (selectedDates.length === 2) {
                                     this.$wire.updateCustomRange(
                                         instance.formatDate(selectedDates[0], 'Y-m-d'),
                                         instance.formatDate(selectedDates[1], 'Y-m-d')
                                     );
                                 }
                             }
                         });
                     }
                 }"
            >
                <input x-ref="picker" type="text" class="h-9 w-[240px] rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" placeholder="Select date range...">
            </div>

             <!-- Refresh Button -->
             <button wire:click="$refresh" class="print:hidden inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 border border-input bg-background hover:bg-accent hover:text-accent-foreground h-9 w-9">
                <x-heroicon-o-arrow-path wire:loading.class="animate-spin" class="h-4 w-4" />
            </button>
            
            <!-- Print Button -->
            <button onclick="window.print()" class="print:hidden inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 bg-primary text-primary-foreground hover:bg-primary/90 h-9 px-4 py-2 gap-2">
                <x-heroicon-o-printer class="h-4 w-4" />
                <span class="hidden sm:inline">Print Report</span>
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <!-- Total Sales -->
        <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
            <div class="p-4 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Total Sales</h3>
                <x-heroicon-o-banknotes class="h-4 w-4 text-muted-foreground" />
            </div>
            <div class="p-4 pt-0">
                <div class="text-xl sm:text-2xl font-bold">
                    @money($stats['total_sales'] ?? 0)
                </div>
                <p class="text-xs text-muted-foreground mt-1">
                    {{ $stats['sales_count'] ?? 0 }} transaction{{ ($stats['sales_count'] ?? 0) === 1 ? '' : 's' }}
                    @if(($stats['sales_count'] ?? 0) > 0)
                        &middot; avg @money(($stats['total_sales'] ?? 0) / $stats['sales_count'])
                    @endif
                </p>
                <div id="salesSparkline" class="w-full h-8 -mx-1 mt-2"></div>
            </div>
        </div>

        <!-- Gross Profit -->
        <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
            <div class="p-4 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Gross Profit</h3>
                <x-heroicon-o-arrow-trending-up class="h-4 w-4 text-muted-foreground" />
            </div>
            <div class="p-4 pt-0">
                <div class="text-xl sm:text-2xl font-bold">
                    @money($stats['gross_profit'] ?? 0)
                </div>
                <p class="text-xs text-muted-foreground mt-1">
                    @if(($stats['total_sales'] ?? 0) > 0)
                        {{ number_format((($stats['gross_profit'] ?? 0) / $stats['total_sales']) * 100, 1) }}% margin &middot;
                    @endif
                    estimated based on COGS
                </p>
            </div>
        </div>

        <!-- Net Cash Flow -->
        <div class="rounded-xl border bg-card text-card-foreground shadow-sm">
            <div class="p-4 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Net Cash Flow</h3>
                 <x-heroicon-o-currency-dollar class="h-4 w-4 text-muted-foreground" />
            </div>
            <div class="p-4 pt-0">
                <div class="text-xl sm:text-2xl font-bold {{ ($stats['net_cash_flow'] ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                    @money($stats['net_cash_flow'] ?? 0)
                </div>
                <div class="flex justify-between text-[11px] sm:text-xs text-muted-foreground mt-1">
                    <span class="text-emerald-600 flex items-center gap-1" title="Total Income">
                        <x-heroicon-s-arrow-up class="w-3 h-3" /> @money($stats['income'] ?? 0)
                    </span>
                    <span class="text-red-600 flex items-center gap-1" title="Total Expense">
                        <x-heroicon-s-arrow-down class="w-3 h-3" /> @money($stats['expense'] ?? 0)
                    </span>
                </div>
                <!-- Income vs Expense ratio bar -->
                @php
                    $incomeVal = $stats['income'] ?? 0;
                    $expenseVal = $stats['expense'] ?? 0;
                    $ratioTotal = $incomeVal + $expenseVal;
                    $incomePct = $ratioTotal > 0 ? ($incomeVal / $ratioTotal) * 100 : 50;
                @endphp
                <div class="w-full h-1.5 rounded-full bg-red-200 overflow-hidden mt-2">
                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $incomePct }}%"></div>
                </div>
            </div>
        </div>

         <!-- Low Stock Alert -->
         <div class="rounded-xl border bg-card text-card-foreground shadow-sm group relative">
            <div class="p-4 flex flex-row items-center justify-between space-y-0 pb-2">
                <h3 class="tracking-tight text-sm font-medium">Low Stock Alert</h3>
                <x-heroicon-o-exclamation-triangle class="h-4 w-4 {{ count($lowStockProducts) > 0 ? 'text-orange-500' : 'text-muted-foreground' }}" />
            </div>
            <div class="p-4 pt-0">
                <div class="text-xl sm:text-2xl font-bold">
                    {{ count($lowStockProducts) }}
                </div>
                <p class="text-xs text-muted-foreground mt-1">
                    @if(count($lowStockProducts) > 0)
                        item{{ count($lowStockProducts) === 1 ? '' : 's' }} need reordering
                    @else
                        all items well stocked
                    @endif
                </p>
                @if(count($lowStockProducts) > 0)
                    <ul class="mt-2 space-y-1 max-h-16 overflow-hidden">
                        @foreach(array_slice($lowStockProducts, 0, 3) as $item)
                            <li class="text-[11px] text-muted-foreground truncate flex justify-between gap-2">
                                <span class="truncate">{{ $item['name'] ?? $item['product_name'] ?? 'Unnamed item' }}</span>
                                <span class="shrink-0 font-medium text-orange-600">{{ $item['stock'] ?? $item['current_stock'] ?? '?' }} left</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <!-- Sales Trend -->
        <div class="col-span-1 lg:col-span-2 rounded-xl border bg-card text-card-foreground shadow-sm break-inside-avoid">
            <div class="p-4 flex flex-row items-start justify-between pb-2 gap-2">
                <div class="flex flex-col space-y-1.5">
                    <h3 class="font-semibold leading-none tracking-tight">Sales Trend</h3>
                    <p class="text-xs text-muted-foreground">Daily sales performance.</p>
                </div>
                <div id="salesTrendSummary" class="text-right text-xs text-muted-foreground shrink-0"></div>
            </div>
            <div class="p-4 pt-0" wire:ignore>
                <div id="salesChart" class="w-full h-[250px]"></div>
            </div>
        </div>

        <!-- Cash Flow -->
        <div class="col-span-1 rounded-xl border bg-card text-card-foreground shadow-sm break-inside-avoid">
            <div class="p-4 flex flex-col space-y-1.5 pb-2">
                <h3 class="font-semibold leading-none tracking-tight">Income vs Expense</h3>
                <p class="text-xs text-muted-foreground">Financial overview.</p>
            </div>
            <div class="p-4 pt-0" wire:ignore>
                <div id="cashFlowChart" class="w-full h-[250px]"></div>
            </div>
        </div>
    </div>

    <!-- Data Tables Section -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        <!-- Recent Sales -->
        <div class="col-span-1 lg:col-span-2 rounded-xl border bg-card text-card-foreground shadow-sm break-inside-avoid">
            <div class="p-4 flex flex-col space-y-1.5 border-b">
                <h3 class="font-semibold leading-none tracking-tight">Recent Sales</h3>
                <p class="text-xs text-muted-foreground">Latest transactions overview.</p>
            </div>
            <div class="p-0">
                <div class="relative w-full overflow-auto max-h-[300px]">
                    <table class="w-full caption-bottom text-sm">
                        <thead class="[&_tr]:border-b sticky top-0 bg-card z-10">
                            <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                <th class="h-10 px-4 text-left align-middle font-medium text-muted-foreground">Invoice</th>
                                <th class="h-10 px-4 text-right align-middle font-medium text-muted-foreground">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="[&_tr:last-child]:border-0 bg-transparent">
                            @forelse($recentSales as $sale)
                                <tr class="border-b transition-colors hover:bg-muted/50 data-[state=selected]:bg-muted">
                                    <td class="px-4 py-2 align-middle font-medium">
                                        {{ $sale['invoice_number'] }}
                                        <div class="text-[11px] text-muted-foreground font-normal">{{ $sale['customer']['name'] ?? 'Guest' }}</div>
                                    </td>
                                    <td class="px-4 py-2 align-middle text-right font-medium text-emerald-600">@money($sale['total'])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="p-8 text-center">
                                        <x-heroicon-o-inbox class="h-8 w-8 mx-auto text-muted-foreground/50 mb-2" />
                                        <p class="text-muted-foreground text-sm">No sales recorded for this period.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Expense Breakdown -->
        <div class="col-span-1 rounded-xl border bg-card text-card-foreground shadow-sm break-inside-avoid">
            <div class="p-4 flex flex-col space-y-1.5 pb-2">
                <h3 class="font-semibold leading-none tracking-tight">Expense Breakdown</h3>
                <p class="text-xs text-muted-foreground">Category distribution.</p>
            </div>
            <div class="p-4 pt-0" wire:ignore>
                <div id="expenseChart" class="w-full h-[250px] flex items-center justify-center"></div>
            </div>
        </div>
    </div>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-2">
        <!-- Top Selling Products -->
        <div class="col-span-1 rounded-xl border bg-card text-card-foreground shadow-sm break-inside-avoid">
            <div class="p-4 flex flex-col space-y-1.5 border-b">
                <h3 class="font-semibold leading-none tracking-tight">Top Products</h3>
                <p class="text-xs text-muted-foreground">Best selling items.</p>
            </div>
             <div class="p-4 pt-4 max-h-[300px] overflow-auto">
                @php
                    $maxSold = collect($topProducts)->max('total_sold') ?: 1;
                @endphp
                <div class="space-y-4">
                    @forelse($topProducts as $index => $product)
                        <div class="flex items-center gap-3">
                            <span class="flex items-center justify-center w-5 h-5 rounded-full bg-muted text-[10px] font-semibold text-muted-foreground shrink-0">{{ $index + 1 }}</span>
                            <div class="space-y-1 flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-medium leading-none truncate" title="{{ $product['product_name'] }}">{{ $product['product_name'] }}</p>
                                    <span class="text-xs font-semibold text-muted-foreground shrink-0">{{ $product['total_sold'] }} sold</span>
                                </div>
                                <p class="text-[11px] text-muted-foreground">{{ $product['sku'] }}</p>
                                <div class="w-full h-1 rounded-full bg-muted overflow-hidden">
                                    <div class="h-full bg-sky-500 rounded-full" style="width: {{ ($product['total_sold'] / $maxSold) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                         <div class="text-center py-6">
                            <x-heroicon-o-cube class="h-6 w-6 mx-auto text-muted-foreground/50 mb-2" />
                            <p class="text-xs text-muted-foreground">No product sales yet for this period.</p>
                         </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Top Customers -->
        <div class="col-span-1 rounded-xl border bg-card text-card-foreground shadow-sm break-inside-avoid">
            <div class="p-4 flex flex-col space-y-1.5 border-b">
                <h3 class="font-semibold leading-none tracking-tight">Top Customers</h3>
                <p class="text-xs text-muted-foreground">By highest revenue.</p>
            </div>
             <div class="p-4 pt-4 max-h-[300px] overflow-auto">
                @php
                    $maxSpent = collect($topCustomers)->max('total_spent') ?: 1;
                @endphp
                <div class="space-y-4">
                    @forelse($topCustomers as $index => $customer)
                        <div class="flex items-center gap-3">
                            <span class="flex items-center justify-center w-5 h-5 rounded-full bg-muted text-[10px] font-semibold text-muted-foreground shrink-0">{{ $index + 1 }}</span>
                            <div class="space-y-1 flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-sm font-medium leading-none truncate" title="{{ $customer['customer_name'] }}">{{ $customer['customer_name'] }}</p>
                                    <span class="text-xs font-semibold text-emerald-600 shrink-0">@money($customer['total_spent'])</span>
                                </div>
                                <p class="text-[11px] text-muted-foreground">{{ $customer['phone'] }}</p>
                                <div class="w-full h-1 rounded-full bg-muted overflow-hidden">
                                    <div class="h-full bg-emerald-500 rounded-full" style="width: {{ ($customer['total_spent'] / $maxSpent) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                    @empty
                         <div class="text-center py-6">
                            <x-heroicon-o-users class="h-6 w-6 mx-auto text-muted-foreground/50 mb-2" />
                            <p class="text-xs text-muted-foreground">No customer purchases yet for this period.</p>
                         </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        @page { size: landscape; margin: 1cm; }
        body { background-color: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .print\:hidden { display: none !important; }
        .bg-card { border: 1px solid #e2e8f0; box-shadow: none !important; }
        .grid { gap: 1rem !important; }
        /* Prevent charts and cards from breaking across pages */
        .break-inside-avoid { break-inside: avoid; page-break-inside: avoid; }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('livewire:initialized', () => {
        let salesChart = null;
        let cashFlowChart = null;
        let salesSparkline = null;
        
        const currencySymbol = "{{ \App\Models\Setting::get('currency_symbol', 'Rp') }}";
        const currencyPosition = "{{ \App\Models\Setting::get('currency_position', 'left') }}";

        const formatMoney = (val) => {
            let num = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(val);
            return currencyPosition === 'left' ? currencySymbol + ' ' + num : num + ' ' + currencySymbol;
        };

        const shortMoney = (val) => {
            if (val >= 1000000) return (val / 1000000).toFixed(1) + 'M';
            if (val >= 1000) return (val / 1000).toFixed(0) + 'k';
            return val;
        };

        const updateSalesTrendSummary = (data) => {
            const el = document.querySelector('#salesTrendSummary');
            if (!el) return;

            // Built with createElement/textContent rather than an HTML string,
            // since literal tag markup inside a <script> block can confuse
            // Livewire's root-element detector.
            while (el.firstChild) el.removeChild(el.firstChild);

            if (!data || data.length === 0) {
                return;
            }
            const total = data.reduce((a, b) => a + Number(b || 0), 0);
            const avg = total / data.length;
            const first = Number(data[0] || 0);
            const last = Number(data[data.length - 1] || 0);
            const changeClass = last >= first ? 'text-emerald-600' : 'text-red-600';
            const arrow = last >= first ? '\u2191' : '\u2193';

            const totalLine = document.createElement('div');
            totalLine.append('Total ');
            const totalAmount = document.createElement('span');
            totalAmount.className = 'font-semibold text-foreground';
            totalAmount.textContent = formatMoney(total);
            totalLine.append(totalAmount);

            const avgLine = document.createElement('div');
            avgLine.className = changeClass;
            avgLine.textContent = `${arrow} Avg ${formatMoney(Math.round(avg))}/day`;

            el.append(totalLine, avgLine);
        };

        const initCharts = (data) => {
            // Sales Chart
            const salesOptions = {
                series: [{
                    name: 'Sales',
                    data: data.sales.data
                }],
                chart: {
                    type: 'area',
                    height: 250,
                    toolbar: { show: false },
                    fontFamily: 'inherit',
                    parentHeightOffset: 0
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 2 },
                xaxis: {
                    categories: data.sales.labels,
                    axisBorder: { show: false },
                    axisTicks: { show: false },
                    labels: {
                        style: { cssClass: 'text-[10px] text-muted-foreground' }
                    }
                },
                yaxis: {
                    labels: {
                        style: { cssClass: 'text-[10px] text-muted-foreground' }
                    }
                },
                tooltip: {
                    y: {
                        formatter: function (val) {
                             return formatMoney(val);
                        }
                    }
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 1,
                        opacityFrom: 0.7,
                        opacityTo: 0.2,
                        stops: [0, 90, 100]
                    }
                },
                colors: ['#0ea5e9'], // Sky 500
            };

            // Cash Flow Chart
            const cashFlowOptions = {
                series: [{
                    name: 'Income',
                    data: data.cashFlow.income
                }, {
                    name: 'Expense',
                    data: data.cashFlow.expense
                }],
                chart: {
                    type: 'bar',
                    height: 250,
                    toolbar: { show: false },
                    fontFamily: 'inherit',
                    parentHeightOffset: 0
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    },
                },
                dataLabels: { enabled: false },
                stroke: { show: true, width: 2, colors: ['transparent'] },
                xaxis: {
                    categories: data.cashFlow.labels,
                    labels: {
                        style: { cssClass: 'text-[10px] text-muted-foreground' }
                    }
                },
                yaxis: {
                    labels: {
                        style: { cssClass: 'text-[10px] text-muted-foreground' },
                        formatter: (val) => shortMoney(val)
                    }
                },
                colors: ['#10b981', '#ef4444'], // Emerald 500, Red 500
                fill: { opacity: 1 },
                tooltip: {
                    y: {
                        formatter: function (val) {
                             return formatMoney(val);
                        }
                    }
                }
            };

            // Total Sales sparkline (mini trend inside the stat card)
            const sparklineOptions = {
                series: [{
                    name: 'Sales',
                    data: data.sales.data
                }],
                chart: {
                    type: 'area',
                    height: 32,
                    sparkline: { enabled: true },
                    fontFamily: 'inherit'
                },
                stroke: { curve: 'smooth', width: 1.5 },
                fill: {
                    type: 'gradient',
                    gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 }
                },
                colors: ['#0ea5e9'],
                tooltip: {
                    fixed: { enabled: false },
                    y: { formatter: (val) => formatMoney(val) },
                    marker: { show: false }
                }
            };

            // Expense Breakdown Chart
            const hasExpenseData = data.expense.series && data.expense.series.length > 0;
            const expenseOptions = {
                series: hasExpenseData ? data.expense.series.map(Number) : [1],
                labels: hasExpenseData ? data.expense.labels : ['No Data'],
                chart: {
                    type: 'donut',
                    height: 250,
                    fontFamily: 'inherit',
                    parentHeightOffset: 0
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '65%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    formatter: (w) => hasExpenseData
                                        ? formatMoney(w.globals.seriesTotals.reduce((a, b) => a + b, 0))
                                        : 'No data'
                                }
                            }
                        }
                    }
                },
                dataLabels: { enabled: false },
                colors: hasExpenseData ? ['#ef4444', '#f97316', '#f59e0b', '#84cc16', '#06b6d4', '#6366f1'] : ['#e5e7eb'],
                tooltip: {
                    enabled: hasExpenseData,
                    y: {
                        formatter: function (val) {
                             return formatMoney(val);
                        }
                    }
                },
                legend: {
                    position: 'bottom',
                    offsetY: 0,
                    height: 60,
                }
            };

            if (salesChart) salesChart.destroy();
            if (cashFlowChart) cashFlowChart.destroy();
            if (salesSparkline) salesSparkline.destroy();
            if (window.expenseChartInst) window.expenseChartInst.destroy();

            salesChart = new ApexCharts(document.querySelector("#salesChart"), salesOptions);
            salesChart.render();

            cashFlowChart = new ApexCharts(document.querySelector("#cashFlowChart"), cashFlowOptions);
            cashFlowChart.render();

            const sparkEl = document.querySelector("#salesSparkline");
            if (sparkEl) {
                salesSparkline = new ApexCharts(sparkEl, sparklineOptions);
                salesSparkline.render();
            }
            
            window.expenseChartInst = new ApexCharts(document.querySelector("#expenseChart"), expenseOptions);
            window.expenseChartInst.render();

            updateSalesTrendSummary(data.sales.data);
        };

        // Initial Load
        initCharts({
            sales: @json($salesChart),
            cashFlow: @json($cashFlowChart),
            expense: @json($expenseChart)
        });



        // Listen for server-side updates
        Livewire.on('stats-updated', (data) => {
             initCharts(data[0]); // data is array of args
        });
    });
</script>
</div>