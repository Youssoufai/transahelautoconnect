<x-app-layout>
@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div x-data="inventoryModal()" class="space-y-8">

    {{-- HEADER --}}
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">

        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Inventory Management
            </h1>
            <p class="text-slate-500 mt-1">
                Manage products and stock levels
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 items-start sm:items-center">
            <form method="GET" action="{{ route('inventory.index') }}" class="flex items-center gap-2">
                <input
                    type="search"
                    name="search"
                    value="{{ old('search', $search ?? '') }}"
                    placeholder="Search by name, SKU or category"
                    class="rounded-xl border border-slate-300 px-4 py-3 w-72 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">
                <button type="submit" class="rounded-xl bg-slate-900 text-white px-5 py-3">Search</button>
            </form>

            @if(Auth::user()->isSuperAdmin())
                <button
                    @click="openCreate('{{ route('inventory.store') }}')"
                    class="bg-yellow-400 text-white px-5 py-3 rounded-xl w-full sm:w-auto">
                    + Add Inventory
                </button>
            @endif
        </div>

    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-3xl p-5 shadow-sm">
            <p class="text-slate-500">Total Products</p>
            <p class="text-3xl font-bold mt-3">{{ number_format($inventoryStats['totalProducts']) }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow-sm">
            <p class="text-slate-500">Low Stock</p>
            <p class="text-3xl font-bold mt-3 text-yellow-600">{{ number_format($inventoryStats['lowStockProducts']) }}</p>
        </div>
        <div class="bg-white rounded-3xl p-5 shadow-sm">
            <p class="text-slate-500">Out of Stock</p>
            <p class="text-3xl font-bold mt-3 text-red-600">{{ number_format($inventoryStats['outOfStockProducts']) }}</p>
        </div>
    </div>

    @if(!empty($search))
        <div class="mt-3 rounded-3xl bg-yellow-50 border border-yellow-100 p-4 text-sm text-slate-700">
            Showing results for "{{ $search }}" — {{ $products->count() }} products found.
        </div>
    @endif

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">

        <table class="w-full">

            <thead class="bg-slate-50">
                <tr>
                    <th class="p-4 text-left">Product</th>
                    <th class="p-4 text-left">SKU</th>
                    <th class="p-4 text-left">Category</th>
                    <th class="p-4 text-left">Qty</th>
                    <th class="p-4 text-left">Price</th>
                    <th class="p-4 text-left">Status</th>
                    <th class="p-4 text-right">Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $product)

                <tr class="border-t">

                    <td class="p-4 flex gap-3 items-center">
                       <img
    src="{{ Storage::url($product->image) }}"
    class="w-12 h-12 rounded-lg object-cover"
>

                        <span class="font-semibold">{{ $product->name }}</span>
                    </td>

                    <td class="p-4">{{ $product->sku }}</td>
                    <td class="p-4">{{ $product->category }}</td>
                    <td class="p-4">{{ $product->quantity }}</td>
                    <td class="p-4">₦{{ number_format($product->selling_price) }}</td>

                    <td class="p-4">
                        @if($product->quantity > 10)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">In Stock</span>
                        @elseif($product->quantity > 0)
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">Low Stock</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">Out</span>
                        @endif
                    </td>

                    <td class="p-4 text-right">

                        <div x-data="{open:false}" class="relative inline-block text-left">

                            <button @click="open=!open" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-3 py-2 text-slate-700 hover:bg-slate-100">
                                ⋮
                            </button>

                            <div x-show="open"
                                 @click.away="open=false"
                                 class="absolute right-0 mt-2 min-w-[220px] bg-white border border-slate-200 shadow-xl rounded-2xl overflow-hidden z-50">

                                <div class="space-y-1 p-1">
                                    <button class="w-full text-left rounded-xl px-4 py-2 text-slate-800 hover:bg-slate-100">
                                        View
                                    </button>

                                    @if(Auth::user()->isSuperAdmin())
                                        <button
                                            @click="openEdit({{ Js::from($product) }}, '{{ route('inventory.update',$product) }}')"
                                            class="w-full text-left rounded-xl px-4 py-2 text-slate-800 hover:bg-slate-100">
                                            Edit
                                        </button>
                                    @endif

                                    <button
                                        @click="openStockIn({{ Js::from($product) }})"
                                        type="button"
                                        class="w-full text-left rounded-xl px-4 py-2 text-green-700 hover:bg-green-50">
                                        📥 Stock In
                                    </button>

                                    <button
                                        @click="openStockOut({{ Js::from($product) }})"
                                        class="w-full text-left rounded-xl px-4 py-2 text-red-700 hover:bg-red-50">
                                        📤 Stock Out
                                    </button>

                                    @if(Auth::user()->isSuperAdmin())
                                        <form method="POST"
                                              action="{{ route('inventory.destroy',$product->id) }}">
                                            @csrf
                                            @method('DELETE')

                                            <button class="w-full text-left rounded-xl px-4 py-2 text-red-600 hover:bg-red-50">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                        </div>

                    </td>

                </tr>

                @endforeach
            </tbody>

        </table>

    </div>

    {{-- Stock In Modal --}}
    <div
        x-show="stockInShow"
        x-cloak
        x-transition
        class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">

        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden">

            <div class="flex items-center justify-between px-8 py-6 border-b">
                <div>
                    <h2 class="text-2xl font-bold">📥 Stock In</h2>
                    <p class="text-sm text-slate-500">Receive stock for the selected product.</p>
                </div>

                <button @click="closeStockIn()" class="text-2xl">×</button>
            </div>

            <form method="POST" :action="stockInRoute()" class="space-y-6 p-8">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Product</label>
                        <input readonly :value="selectedProduct?.name" class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-slate-50" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Current Stock</label>
                        <input readonly :value="selectedProduct?.quantity" class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-slate-50" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Quantity to Add</label>
                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            x-model.number="stockIn.quantity"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Enter quantity">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Supplier (optional)</label>
                        <input
                            type="text"
                            name="supplier"
                            x-model="stockIn.supplier"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Supplier name">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Invoice No (optional)</label>
                        <input
                            type="text"
                            name="invoice"
                            x-model="stockIn.invoice"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Invoice reference">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Notes</label>
                        <input
                            type="text"
                            name="notes"
                            x-model="stockIn.notes"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Optional notes">
                    </div>
                </div>

                <div class="rounded-3xl bg-green-50 p-5">
                    <p class="text-sm text-green-600">Projected Quantity</p>
                    <h3 class="text-3xl font-bold text-green-700" x-text="Number(selectedProduct?.quantity ?? 0) + Number(stockIn.quantity ?? 0)"></h3>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="closeStockIn()" class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-yellow-400 text-slate-900 font-semibold hover:bg-yellow-500">Receive Stock</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Stock Out Modal --}}
    <div
        x-show="stockOutShow"
        x-cloak
        x-transition
        class="fixed inset-0 bg-black/40 flex items-center justify-center z-50 p-4">

        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden">

            <div class="flex items-center justify-between px-8 py-6 border-b">
                <div>
                    <h2 class="text-2xl font-bold">📤 Stock Out</h2>
                    <p class="text-sm text-slate-500">Remove stock from the selected product.</p>
                </div>

                <button @click="closeStockOut()" class="text-2xl">×</button>
            </div>

            <form method="POST" :action="stockOutRoute()" class="space-y-6 p-8">
                @csrf

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Product</label>
                        <input readonly :value="selectedProduct?.name" class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-slate-50" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Current Stock</label>
                        <input readonly :value="selectedProduct?.quantity" class="w-full rounded-xl border border-slate-300 px-4 py-3 bg-slate-50" />
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Quantity to Remove</label>
                        <input
                            type="number"
                            name="quantity"
                            min="1"
                            x-bind:max="selectedProduct?.quantity || 1"
                            x-model.number="stockOut.quantity"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Enter quantity">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Reason (optional)</label>
                        <input
                            type="text"
                            name="reason"
                            x-model="stockOut.reason"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Damaged, sold, waste">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Customer / Receiver</label>
                        <input
                            type="text"
                            name="customer"
                            x-model="stockOut.customer"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Customer name">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Invoice No (optional)</label>
                        <input
                            type="text"
                            name="invoice"
                            x-model="stockOut.invoice"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3"
                            placeholder="Invoice reference">
                    </div>
                </div>

                <div class="rounded-3xl bg-red-50 p-5">
                    <p class="text-sm text-red-600">Projected Quantity</p>
                    <h3 class="text-3xl font-bold text-red-700" x-text="Number(selectedProduct?.quantity ?? 0) - Number(stockOut.quantity ?? 0)"></h3>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="closeStockOut()" class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-red-500 text-white font-semibold hover:bg-red-600">Remove Stock</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL --}}
  {{-- MODAL --}}
<div
    x-show="show"
    x-cloak
    x-transition
    class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4 z-50">

    <div
        @click.away="close()"
        class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-8 py-6 border-b">

            <div>
                <h2
                    class="text-2xl font-bold text-slate-900"
                    x-text="isEdit ? 'Update Inventory Item' : 'Add New Inventory Item'">
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Manage your product information and stock levels
                </p>
            </div>

            <button
                @click="close()"
                class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-slate-100 transition">

                ✕

            </button>

        </div>

        {{-- Form --}}
        <form
            method="POST"
            :action="formAction"
            enctype="multipart/form-data">

            @csrf

            <template x-if="isEdit">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <div class="p-8 space-y-6">

                {{-- Product Name --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Product Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        x-model="form.name"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                        placeholder="Enter product name">
                </div>

                {{-- SKU + Category --}}
                <div class="grid grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            SKU
                        </label>

                        <input
                            type="text"
                            name="sku"
                            x-model="form.sku"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                            placeholder="SKU-001">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Category
                        </label>

                        <select
                            name="category"
                            x-model="form.category"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400">

                            <option value="">Select Category</option>
                            <option value="Cars">Car Accessories</option>
                            <option value="Kitchen">Kitchen</option>

                        </select>
                    </div>

                </div>

                {{-- Quantity + Price --}}
                <div class="grid grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Quantity
                        </label>

                        <input
                            type="number"
                            name="quantity"
                            x-model="form.quantity"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                            placeholder="0">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Selling Price (₦)
                        </label>

                        <input
                            type="number"
                            name="selling_price"
                            x-model="form.selling_price"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:border-yellow-400"
                            placeholder="0.00">
                    </div>

                </div>

                {{-- Image Upload --}}
                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Product Image
                    </label>

                    <div class="border-2 border-dashed border-slate-300 rounded-2xl p-6 text-center">

                        <input
                            type="file"
                            name="image"
                            class="block w-full text-sm text-slate-500">

                        <p class="text-xs text-slate-400 mt-2">
                            PNG, JPG, JPEG up to 2MB
                        </p>

                    </div>

                </div>

            </div>

            {{-- Footer --}}
            <div class="flex justify-end gap-3 px-8 py-5 bg-slate-50 border-t">

                <button
                    type="button"
                    @click="close()"
                    class="px-5 py-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-100">

                    Cancel

                </button>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-yellow-400 text-slate-900 font-semibold hover:bg-yellow-500 transition">

                    <span x-text="isEdit ? 'Update Product' : 'Save Product'"></span>

                </button>

            </div>

        </form>

    </div>

</div>

</div>

</x-app-layout>