<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit' => ['nullable', 'string', 'max:32'],
            'unit_custom' => ['nullable', 'string', 'max:32'],
        ]);

        $unit = $data['unit_custom'] ?: ($data['unit'] ?? null);

        Stock::create([
            'name' => $data['name'],
            'quantity' => $data['quantity'],
            'unit' => $unit,
        ]);

        return back()->with('status', 'Stock added');
    }

    public function destroy(Stock $stock): RedirectResponse
    {
        $stock->delete();
        return back()->with('status', 'Stock deleted');
    }
}
