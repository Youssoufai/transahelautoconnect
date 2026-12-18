<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Product::query();

        if ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('quantity', 'desc')->get();

        return view('inventory', [
            'products' => $products,
            'search' => $search,
            'inventoryStats' => [
                'totalProducts' => Product::count(),
                'inStockProducts' => Product::where('quantity', '>', 10)->count(),
                'lowStockProducts' => Product::whereBetween('quantity', [1, 10])->count(),
                'outOfStockProducts' => Product::where('quantity', 0)->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $validated = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['cost_price'] = 0;

        Product::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Product added successfully.');
    }

    public function update(Request $request, Product $inventory)
    {
        $this->authorize('update', $inventory);

        $validated = $request->validate($this->rules($inventory));

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $inventory->update($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Product updated successfully.');
    }

    public function stockIn(Request $request, Product $inventory)
    {
        $this->authorize('update', $inventory);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $inventory->increment('quantity', $validated['quantity']);
        $inventory->forceFill(['last_updated_by' => auth()->id()])->save();

        return redirect()->route('inventory.index')
            ->with('success', 'Stock received successfully.');
    }

    public function stockOut(Request $request, Product $inventory)
    {
        $this->authorize('update', $inventory);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:'.$inventory->quantity],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $inventory->decrement('quantity', $validated['quantity']);
        $inventory->forceFill(['last_updated_by' => auth()->id()])->save();

        return redirect()->route('inventory.index')
            ->with('success', 'Stock removed successfully.');
    }

    public function destroy(Product $inventory)
    {
        $this->authorize('delete', $inventory);

        $inventory->delete();

        return redirect()->route('inventory.index')
            ->with('success', 'Product deleted successfully.');
    }

    protected function rules(?Product $product = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'sku' => [
                'required',
                'string',
                'max:255',
                $product
                    ? Rule::unique('products', 'sku')->ignore($product->id)
                    : Rule::unique('products', 'sku'),
            ],
            'category' => ['nullable', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }
}
