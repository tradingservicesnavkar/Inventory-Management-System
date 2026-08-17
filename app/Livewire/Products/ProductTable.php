<?php

namespace App\Livewire\Products;

use App\Models\Product;
use App\Services\ProductService;
use App\Exceptions\ProductException;
use Illuminate\Database\Eloquent\Builder;
use PowerComponents\LivewirePowerGrid\Button;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\Traits\WithExport;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\Components\SetUp\Exportable;

final class ProductTable extends PowerGridComponent
{
    use WithExport;

    public string $tableName = 'product-table';
    public string $sortField = 'created_at';
    public string $sortDirection = 'desc';

    /**
     * Tailwind badge palette used to give each category a stable, distinct
     * color so the table reads faster at a glance.
     */
    private const CATEGORY_PALETTE = [
        'bg-sky-100 text-sky-700',
        'bg-violet-100 text-violet-700',
        'bg-amber-100 text-amber-700',
        'bg-emerald-100 text-emerald-700',
        'bg-rose-100 text-rose-700',
        'bg-indigo-100 text-indigo-700',
        'bg-teal-100 text-teal-700',
        'bg-fuchsia-100 text-fuchsia-700',
    ];

    public function boot(): void
    {
        config(['livewire-powergrid.filter' => 'outside']);
    }

    public function setUp(): array
    {
        $this->showCheckBox();

        return [
            PowerGrid::exportable('product_export_' . now()->format('Y_m_d'))
                ->type(Exportable::TYPE_XLS, Exportable::TYPE_CSV),

            PowerGrid::header()
                ->showSearchInput(),

            PowerGrid::footer()
                ->showPerPage(perPage: 10, perPageValues: [10, 25, 50, 100])
                ->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        return Product::query()
            ->select([
                'products.*',
                'categories.name as category_name_sql',
                'categories.slug as category_slug_sql',
                'units.symbol as unit_symbol_sql',
            ])
            ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
            ->leftJoin('units', 'units.id', '=', 'products.unit_id')
            ->with(['category', 'unit']);
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()
            ->add('id')
            ->add('sku')
            ->add('sku_badge', function (Product $model) {
                return '<span class="inline-block px-2 py-0.5 rounded-md text-xs font-mono font-medium bg-slate-100 text-slate-600">'
                    . e($model->sku) . '</span>';
            })
            ->add('name')
            ->add('name_formatted', function (Product $model) {
                $name = $model->is_active ? $model->name : '(DISCONTINUE) ' . $model->name;
                $qty = (int) $model->quantity;
                $min = (int) $model->min_stock;

                if ($qty <= 0) {
                    // Out of stock.
                    return '
                        <div class="px-3 py-1 rounded-md text-red-700 font-semibold"
                            style="background: linear-gradient(to left, rgba(239,68,68,0.35), rgba(239,68,68,0.08), transparent);">
                            ' . e($name) . '
                        </div>
                    ';
                }

                if ($qty === $min) {
                    // At the minimum stock threshold.
                    return '
                        <div class="px-3 py-1 rounded-md text-yellow-700 font-semibold"
                            style="background: linear-gradient(to left, rgba(234,179,8,0.35), rgba(234,179,8,0.08), transparent);">
                            ' . e($name) . '
                        </div>
                    ';
                }

                return e($name);
            })
            ->add('description')
            ->add('category_slug', fn(Product $model) => $model->category_slug_sql ?? '-')
            ->add('category_name', fn(Product $model) => $model->category_name_sql ?? '-')
            ->add('category_badge', function (Product $model) {
                $name = $model->category_name_sql ?? null;

                if (! $name) {
                    return '<span class="text-gray-400">&mdash;</span>';
                }

                $classes = self::CATEGORY_PALETTE[crc32($name) % count(self::CATEGORY_PALETTE)];

                return '<span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium ' . $classes . '">'
                    . e($name) . '</span>';
            })
            ->add('unit_symbol', fn(Product $model) => $model->unit_symbol_sql ?? '-')
            ->add('unit_badge', function (Product $model) {
                $symbol = $model->unit_symbol_sql ?? null;

                if (! $symbol) {
                    return '<span class="text-gray-400">&mdash;</span>';
                }

                return '<span class="inline-block px-2 py-0.5 rounded-md text-xs font-medium bg-cyan-50 text-cyan-700 border border-cyan-200">'
                    . e($symbol) . '</span>';
            })
            ->add('purchase_price_formatted', fn(Product $model) => format_money($model->purchase_price))
            ->add('selling_price_formatted', fn(Product $model) => format_money($model->selling_price))
            ->add('margin_formatted', function (Product $model) {
                // Calculate margin
                $margin = $model->selling_price - $model->purchase_price;
                $percentage = $model->purchase_price > 0 ? ($margin / $model->purchase_price) * 100 : 0;

                $isPositive = $margin >= 0;
                $textClass = $isPositive ? 'text-emerald-600' : 'text-red-600';
                $badgeClass = $isPositive ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700';
                $arrow = $isPositive ? '&uarr;' : '&darr;';

                return '<span class="font-semibold ' . $textClass . '">' . format_money($margin) . '</span> '
                    . '<span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded text-xs font-medium ' . $badgeClass . '">'
                    . $arrow . ' ' . round(abs($percentage), 1) . '%</span>';
            })
            ->add('quantity')
            ->add('quantity_badge', function (Product $model) {
                $qty = (int) $model->quantity;
                $min = (int) $model->min_stock;

                if ($qty <= 0) {
                    // No stock left at all.
                    $classes = 'bg-red-100 text-red-700';
                } elseif ($qty === $min) {
                    // Right at the minimum stock threshold.
                    $classes = 'bg-yellow-100 text-yellow-700';
                } else {
                    $classes = 'bg-emerald-100 text-emerald-700';
                }

                return '<span class="inline-flex items-center justify-center min-w-[2.5rem] px-2 py-0.5 rounded-full text-xs font-semibold '
                    . $classes . '">' . $qty . '</span>';
            })
            ->add('min_stock')
            ->add('is_active_label', function (Product $model) {
                return $model->is_active
                    ? '<div class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-emerald-50 text-emerald-600 text-xs font-medium"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>Active</div>'
                    : '<div class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-red-50 text-red-600 text-xs font-medium"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>Inactive</div>';
            })
            ->add('is_active_export', fn(Product $model) => $model->is_active ? 'true' : 'false')
            ->add('created_at')
            ->add('created_at_formatted', fn(Product $model) => $model->created_at->format('d/m/Y H:i'));
    }

    public function columns(): array
    {
        return [
            Column::action('Action'),

            Column::make('ID', 'id')
                ->hidden()
                ->visibleInExport(false),

            Column::make('SKU', 'sku_badge', 'sku')
                ->searchable()
                ->visibleInExport(false),

            Column::make('SKU', 'sku')
                ->hidden()
                ->visibleInExport(true),

            Column::make('Name', 'name_formatted', 'name')
                ->sortable()
                ->searchable()
                ->visibleInExport(false),

            Column::make('Name', 'name')
                ->hidden()
                ->visibleInExport(true),

            Column::make('Qty', 'quantity_badge', 'quantity')
                ->sortable()
                ->bodyAttribute('text-center')
                ->visibleInExport(false),

            Column::make('Qty', 'quantity')
                ->hidden()
                ->visibleInExport(true),

            Column::make('Category', 'category_badge', 'categories.name')
                ->sortable()
                ->searchable()
                ->visibleInExport(false),

            Column::make('Category', 'category_slug', 'category_id')
                ->hidden()
                ->visibleInExport(true),

            Column::make('Unit', 'unit_badge', 'units.symbol')
                ->sortable()
                ->searchable()
                ->visibleInExport(false),

            Column::make('Unit', 'unit_symbol', 'units.symbol')
                ->hidden()
                ->visibleInExport(true),

            // Column::make('Buying Price', 'purchase_price_formatted', 'purchase_price')
            //     ->sortable()
            //     ->bodyAttribute('text-right'),

            Column::make('Selling Price', 'selling_price_formatted', 'selling_price')
                ->sortable()
                ->bodyAttribute('text-right'),

            Column::make('Margin', 'margin_formatted')
                ->bodyAttribute('text-right')
                ->visibleInExport(false),

            Column::make('Min Qty', 'min_stock')
                ->sortable()
                ->bodyAttribute('text-center'),

            Column::make('Status', 'is_active_label', 'is_active')
                ->sortable()
                ->headerAttribute('text-center')
                ->bodyAttribute('text-center')
                ->visibleInExport(false),

            Column::make('Status', 'is_active_export', 'is_active')
                ->hidden()
                ->visibleInExport(true),

            // Exports
            Column::make('Description', 'description')
                ->hidden()
                ->visibleInExport(true),

            Column::make('Created At', 'created_at_formatted', 'created_at')
                ->hidden()
                ->visibleInExport(true),
        ];
    }

    public function filters(): array
    {
        return [
            Filter::multiSelectAsync('category_name', 'category_id')
                ->url(route('ajax.categories.search'))
                ->method('POST')
                ->optionValue('value')
                ->optionLabel('text'),

            Filter::multiSelectAsync('unit_symbol', 'unit_id')
                ->url(route('ajax.units.search'))
                ->method('POST')
                ->optionValue('value')
                ->optionLabel('text'),

            Filter::multiSelect('is_active_label', 'is_active')
                ->dataSource(collect([
                    ['value' => 1, 'text' => 'Active'],
                    ['value' => 0, 'text' => 'Inactive'],
                ]))
                ->optionValue('value')
                ->optionLabel('text'),
        ];
    }

  public function actions(Product $row): array
{
    $actions = [
        Button::add('view')
            ->slot('<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>')
            ->class('bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-md flex items-center justify-center')
            ->dispatch('show-product', ['product' => $row->id])
            ->tooltip('View Product'),
    ];

    if (auth()->user()->isAdmin()) {

        $actions[] = Button::add('edit')
            ->slot('<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>')
            ->class('bg-amber-500 hover:bg-amber-600 text-white p-2 rounded-md flex items-center justify-center')
            ->dispatch('edit-product', ['product' => $row->id])
            ->tooltip('Edit Product');

        $actions[] = Button::add('delete')
            ->slot('<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>')
            ->class('bg-red-500 hover:bg-red-600 text-white p-2 rounded-md flex items-center justify-center')
            ->dispatch('open-delete-modal', [
                'component' => 'products.product-table',
                'method' => 'delete',
                'params' => ['rowId' => $row->id],
                'title' => 'Delete Product?',
                'description' => "Are you sure you want to delete product '{$row->name}'? This action cannot be undone.",
            ])
            ->tooltip('Delete Product');
    }

    return $actions;
}



    #[\Livewire\Attributes\On('delete')]
public function delete($rowId, ProductService $service): void
{
    abort_unless(auth()->user()->isAdmin(), 403);

    $product = Product::find($rowId);

    if ($product) {
        try {
            $service->deleteProduct($product);
            $this->dispatch('toast', message: 'Product deleted successfully.', type: 'success');
        } catch (\Exception $e) {
            $message = $e instanceof ProductException
                ? $e->getMessage()
                : 'Failed to delete product: ' . $e->getMessage();

            $this->dispatch('toast', message: $message, type: 'error');
        }
    }
}
}