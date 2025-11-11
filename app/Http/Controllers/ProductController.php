<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\ProductInventory;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()->latest()->get();

        $quantityUnits = ['pcs', 'lusin', 'set', 'box', 'pack'];
        $attributeUnits = ['pcs', 'meter', 'cm', 'm', 'gulung', 'roll', 'kg', 'gram', 'set', 'lusin', 'box', 'pack'];
        $stockUnits = $attributeUnits;

        $selectedProductId = (int) $request->query('product_id', $products->first()->id ?? 0);
        $selectedProduct = null;
        $attributes = collect();

        if ($selectedProductId) {
            $selectedProduct = Product::query()
                ->with([
                    'attributes' => function ($q) { $q->latest(); },
                    'attributes.stock'
                ])
                ->find($selectedProductId);
            $attributes = $selectedProduct?->attributes ?? collect();
        }

        $stocks = Stock::query()->latest()->get();
        $ownedInventories = ProductInventory::with('product')
            ->where('quantity', '>', 0)
            ->get()
            ->sortBy(fn ($inv) => $inv->product?->name ?? '');

        return view('product.index', compact(
            'products',
            'quantityUnits',
            'attributeUnits',
            'stockUnits',
            'selectedProduct',
            'attributes',
            'selectedProductId',
            'stocks',
            'ownedInventories'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'quantity_unit' => ['nullable', 'string', 'max:32'],
        ]);

        $payload = [
            'name' => $data['name'],
            'quantity_unit' => $data['quantity_unit'] ?? null,
        ];

        Product::create($payload);

        return back()->with('status', 'Product created');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        return back()->with('status', 'Product deleted');
    }
}

