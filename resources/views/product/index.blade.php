<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Master Product</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <div class="container mx-auto p-6 max-w-5xl">
        <h1 class="text-2xl font-semibold mb-4">Overview</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
            <div class="rounded border bg-white p-4">
                <div class="text-sm text-gray-500 mb-2">Produk Dimiliki (hasil konversi)</div>
                @if(($ownedInventories ?? collect())->isEmpty())
                    <div class="text-sm text-gray-500">Belum ada produk yang dimiliki.</div>
                @else
                    <ul class="text-sm space-y-1">
                        @foreach($ownedInventories as $inv)
                            <li class="flex justify-between">
                                <span class="font-medium">{{ $inv->product?->name }}</span>
                                <span>{{ rtrim(rtrim(number_format($inv->quantity, 3, '.', ''), '0'), '.') }} {{ $inv->product?->quantity_unit }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="rounded border bg-white p-4">
                <div class="text-sm text-gray-500 mb-2">Stok Bahan Dimiliki</div>
                @if(($stocks ?? collect())->isEmpty())
                    <div class="text-sm text-gray-500">Belum ada stok.</div>
                @else
                    <ul class="text-sm space-y-1">
                        @foreach($stocks as $s)
                            <li class="flex justify-between">
                                <span class="font-medium">{{ $s->name }}</span>
                                <span>{{ rtrim(rtrim(number_format($s->quantity, 3, '.', ''), '0'), '.') }} {{ $s->unit }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        @if (session('conversion_notices'))
            <div class="mb-4 rounded border border-blue-300 bg-blue-50 p-3 text-sm text-blue-900">
                <ul class="list-disc ml-5">
                    @foreach (session('conversion_notices') as $note)
                        <li>{{ $note }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h2 class="text-xl font-semibold mb-3">Konversi Batch</h2>
        <form action="{{ route('conversion.store') }}" method="POST" class="mb-10" id="conversion-form">
            @csrf
            <div id="conv-rows" class="space-y-3">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end conv-row" data-index="0">
                    <div class="md:col-span-8">
                        <label class="block text-sm font-medium mb-1">Pilih Produk</label>
                        <select name="items[0][product_id]" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">- pilih -</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium mb-1">Kuantitas</label>
                        <input type="number" step="1" min="0" name="items[0][quantity]" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="0" />
                    </div>
                    <div class="md:col-span-1">
                        <button type="button" class="w-full inline-flex items-center justify-center rounded border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 add-row">+</button>
                    </div>
                </div>
            </div>
            <template id="conv-row-template">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end conv-row" data-index="__INDEX__">
                    <div class="md:col-span-8">
                        <select name="items[__INDEX__][product_id]" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">- pilih -</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3">
                        <input type="number" step="1" min="0" name="items[__INDEX__][quantity]" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="0" />
                    </div>
                    <div class="md:col-span-1 flex gap-1">
                        <button type="button" class="flex-1 inline-flex items-center justify-center rounded border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 add-row">+</button>
                        <button type="button" class="flex-1 inline-flex items-center justify-center rounded border border-red-300 px-3 py-2 text-sm text-red-700 hover:bg-red-50 remove-row">-</button>
                    </div>
                </div>
            </template>
            <div class="mt-4">
                <button type="submit" class="inline-flex items-center rounded bg-emerald-600 px-4 py-2 text-white hover:bg-emerald-700">Proses Konversi</button>
            </div>
        </form>

        <h2 class="text-2xl font-semibold mb-4">Master Product</h2>

        @if (session('status'))
            <div class="mb-4 rounded border border-green-300 bg-green-50 p-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded border border-red-300 bg-red-50 p-3 text-sm text-red-800">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-12 items-end">
            @csrf
            <div class="md:col-span-4">
                <label class="block text-sm font-medium mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: Baju Gamis" required />
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Satuan</label>
                <select name="quantity_unit" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">- pilih -</option>
                    @foreach ($quantityUnits as $u)
                        <option value="{{ $u }}" @selected(old('quantity_unit')===$u)>{{ strtoupper($u) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-12">
                <button type="submit" class="inline-flex items-center rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Tambah Produk</button>
            </div>
        </form>

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($products as $i => $p)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $i+1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium">{{ $p->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ $p->quantity_unit ?: '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-500">{{ $p->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('products.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus produk ini? Atribut terkait juga akan terhapus.');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="inline-flex items-center rounded bg-red-600 px-3 py-1.5 text-white text-xs hover:bg-red-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada data produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <hr class="my-10" />

        <h2 class="text-xl font-semibold mb-3">Atribut Bahan per Produk</h2>

        @if(($products->count() ?? 0) === 0)
            <div class="mb-6 rounded border border-yellow-300 bg-yellow-50 p-3 text-sm text-yellow-900">
                Tambahkan produk terlebih dahulu untuk mengelola atribut bahan.
            </div>
        @else
            <form action="{{ route('products.index') }}" method="GET" class="mb-6 flex gap-3 items-end">
                <div class="flex-1 max-w-md">
                    <label class="block text-sm font-medium mb-1">Pilih Produk</label>
                    <select name="product_id" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" @selected(($selectedProductId ?? 0) == $prod->id)>{{ $prod->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button class="inline-flex items-center rounded bg-gray-800 px-4 py-2 text-white hover:bg-black">Lihat</button>
                </div>
            </form>

            <form action="{{ route('attributes.store') }}" method="POST" class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-12 items-end">
                @csrf
                <input type="hidden" name="product_id" value="{{ $selectedProductId }}" />

                <div class="md:col-span-6">
                    <label class="block text-sm font-medium mb-1">Pilih Bahan dari Stok</label>
                    <select name="stock_id" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                        <option value="">- pilih stok -</option>
                        @foreach(($stocks ?? collect()) as $s)
                            <option value="{{ $s->id }}" @selected(old('stock_id')==$s->id)>
                                {{ $s->name }} ({{ rtrim(rtrim(number_format($s->quantity, 3, '.', ''), '0'), '.') }} {{ $s->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3">
                    <label class="block text-sm font-medium mb-1">Jumlah</label>
                    <input type="number" step="0.001" name="quantity" value="{{ old('quantity', 1) }}" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required />
                </div>

                <div class="md:col-span-3"></div>

                <div class="md:col-span-12">
                    <button type="submit" class="inline-flex items-center rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Tambah Bahan</button>
                </div>
            </form>

            <div class="overflow-x-auto bg-white rounded shadow">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bahan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse(($attributes ?? collect()) as $i => $a)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700">{{ $i+1 }}</td>
                                <td class="px-4 py-3 text-sm font-medium">{{ $a->stock?->name ?? $a->name }}</td>
                                <td class="px-4 py-3 text-sm">{{ rtrim(rtrim(number_format($a->quantity, 3, '.', ''), '0'), '.') }}</td>
                                <td class="px-4 py-3 text-sm">{{ $a->unit ?: '-' }}</td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ $a->created_at?->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('attributes.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus atribut ini?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button class="inline-flex items-center rounded bg-red-600 px-3 py-1.5 text-white text-xs hover:bg-red-700">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada atribut untuk produk ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif

        <hr class="my-10" />

        <h2 class="text-xl font-semibold mb-3">Stok Bahan Dimiliki</h2>

        <form action="{{ route('stocks.store') }}" method="POST" class="mb-8 grid grid-cols-1 gap-4 md:grid-cols-12 items-end">
            @csrf

            <div class="md:col-span-5">
                <label class="block text-sm font-medium mb-1">Nama Bahan</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Contoh: Kain" required />
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium mb-1">Jumlah</label>
                <input type="number" step="0.001" name="quantity" value="{{ old('quantity', 1) }}" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required />
            </div>

            <div class="md:col-span-3">
                <label class="block text-sm font-medium mb-1">Satuan (pilih)</label>
                <select name="unit" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">- pilih -</option>
                    @foreach (($stockUnits ?? []) as $u)
                        <option value="{{ $u }}" @selected(old('unit')===$u)>{{ strtoupper($u) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-1">
                <label class="block text-sm font-medium mb-1">atau</label>
                <input type="text" name="unit_custom" value="{{ old('unit_custom') }}" class="w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Custom" />
            </div>

            <div class="md:col-span-12">
                <button type="submit" class="inline-flex items-center rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Tambah Stok</button>
            </div>
        </form>

        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Bahan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Satuan</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dibuat</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse(($stocks ?? collect()) as $i => $s)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-700">{{ $i+1 }}</td>
                            <td class="px-4 py-3 text-sm font-medium">{{ $s->name }}</td>
                            <td class="px-4 py-3 text-sm">{{ rtrim(rtrim(number_format($s->quantity, 3, '.', ''), '0'), '.') }}</td>
                            <td class="px-4 py-3 text-sm">{{ $s->unit ?: '-' }}</td>
                            <td class="px-4 py-3 text-xs text-gray-500">{{ $s->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('stocks.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus stok ini?');" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="inline-flex items-center rounded bg-red-600 px-3 py-1.5 text-white text-xs hover:bg-red-700">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
