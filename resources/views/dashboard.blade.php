<x-app-layout>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-slate-500">Total Products</p>
                <h2 class="text-4xl font-bold mt-2">{{ number_format($totalProducts) }}</h2>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-slate-500">Total Stock Quantity</p>
                <h2 class="text-4xl font-bold text-slate-900 mt-2">{{ number_format($totalQuantity) }}</h2>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-slate-500">Low Stock Products</p>
                <h2 class="text-4xl font-bold text-yellow-500 mt-2">{{ number_format($lowStockProducts) }}</h2>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <p class="text-slate-500">Out of Stock Products</p>
                <h2 class="text-4xl font-bold text-red-500 mt-2">{{ number_format($outOfStockProducts) }}</h2>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-slate-500">Stock Distribution</p>
                    <h3 class="text-xl font-semibold mt-1">Current product stock status</h3>
                </div>
                <span class="text-sm text-slate-400">Updated now</span>
            </div>

            @php
                $max = max($inStockProducts, $lowStockProducts, $outOfStockProducts, 1);
            @endphp

            <div class="mt-8 grid grid-cols-3 gap-4 items-end">
                <div class="text-center">
                    <div class="mx-auto w-14 rounded-3xl bg-green-500 transition-all" style="height: {{ max(64, ($inStockProducts / $max) * 180) }}px;"></div>
                    <p class="mt-4 text-sm text-slate-500">In stock</p>
                    <p class="font-semibold text-slate-900">{{ $inStockProducts }}</p>
                </div>

                <div class="text-center">
                    <div class="mx-auto w-14 rounded-3xl bg-yellow-500 transition-all" style="height: {{ max(64, ($lowStockProducts / $max) * 180) }}px;"></div>
                    <p class="mt-4 text-sm text-slate-500">Low stock</p>
                    <p class="font-semibold text-slate-900">{{ $lowStockProducts }}</p>
                </div>

                <div class="text-center">
                    <div class="mx-auto w-14 rounded-3xl bg-red-500 transition-all" style="height: {{ max(64, ($outOfStockProducts / $max) * 180) }}px;"></div>
                    <p class="mt-4 text-sm text-slate-500">Out of stock</p>
                    <p class="font-semibold text-slate-900">{{ $outOfStockProducts }}</p>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-6 bg-white rounded-2xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-slate-500">Inventory summary</p>
                <h3 class="text-xl font-semibold">Live product stock overview</h3>
            </div>
            <div class="flex items-center gap-3 text-sm text-slate-500">
                <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-green-500"></span> In stock</span>
                <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-yellow-500"></span> Low stock</span>
                <span class="inline-flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-red-500"></span> Out of stock</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
            <div class="rounded-3xl bg-slate-50 p-5">
                <p class="text-slate-500">Healthy stock</p>
                <p class="mt-4 text-3xl font-bold text-green-700">{{ number_format($inStockProducts) }}</p>
            </div>
            <div class="rounded-3xl bg-slate-50 p-5">
                <p class="text-slate-500">Needs restock</p>
                <p class="mt-4 text-3xl font-bold text-yellow-700">{{ number_format($lowStockProducts) }}</p>
            </div>
            <div class="rounded-3xl bg-slate-50 p-5">
                <p class="text-slate-500">Unavailable</p>
                <p class="mt-4 text-3xl font-bold text-red-700">{{ number_format($outOfStockProducts) }}</p>
            </div>
        </div>
    </div>

</x-app-layout>
