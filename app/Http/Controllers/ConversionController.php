<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Stock;
use App\Models\ProductInventory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConversionController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.product_id' => ['nullable', 'integer', 'exists:product,id'],
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
        ]);

        $items = collect($data['items'] ?? [])
            ->filter(fn ($row) => !empty($row['product_id']) && ($row['quantity'] ?? 0) > 0)
            ->map(fn ($row) => [
                'product_id' => (int)$row['product_id'],
                'quantity' => (float)$row['quantity'],
            ])->values();

        if ($items->isEmpty()) {
            return back()->with('status', 'Tidak ada item konversi yang diproses.');
        }

        $productIds = $items->pluck('product_id')->unique()->all();
        $products = Product::with(['attributes' => function ($q) {
            $q->orderBy('id');
        }])->whereIn('id', $productIds)->get()->keyBy('id');

        // Index stocks by id and by lower(name) for fallback
        $stocks = Stock::all();
        $stockById = $stocks->keyBy('id');
        $stockByName = $stocks->keyBy(fn ($s) => mb_strtolower($s->name));

        $notices = [];

        DB::transaction(function () use ($items, $products, &$stockById, &$stockByName, &$notices) {
            // We'll mutate $stockByName quantities in-memory first, then persist at the end
            foreach ($items as $row) {
                $prod = $products[$row['product_id']] ?? null;
                $desiredQty = (float)$row['quantity'];
                if (!$prod || $desiredQty <= 0) {
                    continue;
                }

                $attrs = $prod->attributes;
                if ($attrs->isEmpty()) {
                    // No materials required, record all as produced inventory
                    $inv = ProductInventory::firstOrNew(['product_id' => $prod->id]);
                    $inv->quantity = (float)($inv->quantity ?? 0) + $desiredQty;
                    $inv->save();
                    $notices[] = "Produk {$prod->name}: tidak membutuhkan bahan, dibuat {$desiredQty}.";
                    continue;
                }

                // Compute the maximum producible based on current in-memory stocks
                $maxProducible = INF;
                foreach ($attrs as $attr) {
                    $needPerUnit = (float)$attr->quantity;
                    if ($needPerUnit <= 0) {
                        // this material doesn't constrain production
                        continue;
                    }
                    $stock = null;
                    if ($attr->stock_id) {
                        $stock = $stockById[$attr->stock_id] ?? null;
                    }
                    if (!$stock) {
                        $key = mb_strtolower($attr->name);
                        $stock = $stockByName[$key] ?? null;
                    }
                    $available = $stock ? (float)$stock->quantity : 0.0;
                    $possibleByThis = floor($available / $needPerUnit);
                    $maxProducible = min($maxProducible, $possibleByThis);
                }

                if ($maxProducible === INF) {
                    $maxProducible = 0; // if all needs are <=0, treat as 0-constrained; though already handled above
                }

                $makeQty = min($desiredQty, $maxProducible);

                // Deduct stocks for the actual quantity to make
                if ($makeQty > 0) {
                    foreach ($attrs as $attr) {
                        $needPerUnit = (float)$attr->quantity;
                        if ($needPerUnit <= 0) {
                            continue;
                        }
                        $stock = null;
                        $nameKey = null;
                        if ($attr->stock_id) {
                            $stock = $stockById[$attr->stock_id] ?? null;
                        }
                        if (!$stock) {
                            $nameKey = mb_strtolower($attr->name);
                            $stock = $stockByName[$nameKey] ?? null;
                        }
                        if ($stock) {
                            $deduct = $needPerUnit * $makeQty;
                            $remaining = max(0, (float)$stock->quantity - $deduct);
                            $stock->quantity = $remaining;
                            if ($attr->stock_id) {
                                $stockById[$stock->id] = $stock; // update in-memory
                            } else if ($nameKey !== null) {
                                $stockByName[$nameKey] = $stock; // update in-memory
                            }
                        }
                    }

                    // Record produced inventory
                    $inv = ProductInventory::firstOrNew(['product_id' => $prod->id]);
                    $inv->quantity = (float)($inv->quantity ?? 0) + $makeQty;
                    $inv->save();
                }

                if ($makeQty < $desiredQty) {
                    $notices[] = "Produk {$prod->name}: diminta {$desiredQty}, hanya dibuat {$makeQty} karena bahan kurang.";
                } else {
                    $notices[] = "Produk {$prod->name}: berhasil dibuat {$makeQty}.";
                }
            }

            // Persist stock changes
            foreach ($stockByName as $stock) {
                if ($stock->isDirty('quantity')) {
                    $stock->save();
                }
            }
        });

        return back()->with('conversion_notices', $notices);
    }
}
