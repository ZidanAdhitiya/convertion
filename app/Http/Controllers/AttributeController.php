<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Stock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AttributeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:product,id'],
            'stock_id' => ['required', 'integer', 'exists:stocks,id'],
            'quantity' => ['required', 'numeric', 'min:0'],
        ]);

        $stock = Stock::findOrFail($data['stock_id']);

        ProductAttribute::create([
            'product_id' => $data['product_id'],
            'stock_id' => $stock->id,
            'name' => $stock->name,
            'quantity' => $data['quantity'],
            'unit' => $stock->unit,
        ]);

        return back()->with('status', 'Attribute added');
    }

    public function destroy(ProductAttribute $attribute): RedirectResponse
    {
        $attribute->delete();
        return back()->with('status', 'Attribute deleted');
    }
}
