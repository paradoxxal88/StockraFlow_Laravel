<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        $suppliers  = Supplier::where('status', 'active')->get();
        return view('inventory.products.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'            => 'required|string|max:50|unique:products,sku',
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'category_id'    => 'required|exists:categories,id',
            'brand'          => 'nullable|string|max:100',
            'model_number'   => 'nullable|string|max:100',
            'unit'           => 'nullable|string|max:30',
            'unit_price'     => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'min_stock'      => 'required|integer|min:0',
            'reorder_qty'    => 'nullable|integer|min:0',
            'supplier_ids'   => 'nullable|array',
            'supplier_ids.*' => 'exists:suppliers,id',
        ]);

        $stock     = (int) $validated['stock'];
        $min_stock = (int) $validated['min_stock'];

        $validated['status']     = $stock === 0 ? 'out_of_stock' : ($stock <= $min_stock ? 'low_stock' : 'active');
        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();

        $supplierIds = $validated['supplier_ids'] ?? [];
        unset($validated['supplier_ids']);

        $product = Product::create($validated);

        if ($supplierIds) {
            $product->suppliers()->attach($supplierIds);
        }

        return redirect()->route('inventory.index')->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $suppliers  = Supplier::where('status', 'active')->get();
        return view('inventory.products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'sku'            => 'required|string|max:50|unique:products,sku,' . $product->id,
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string',
            'category_id'    => 'required|exists:categories,id',
            'brand'          => 'nullable|string|max:100',
            'model_number'   => 'nullable|string|max:100',
            'unit'           => 'nullable|string|max:30',
            'unit_price'     => 'required|numeric|min:0',
            'min_stock'      => 'required|integer|min:0',
            'reorder_qty'    => 'nullable|integer|min:0',
            'supplier_ids'   => 'nullable|array',
            'supplier_ids.*' => 'exists:suppliers,id',
        ]);

        $currentStock = $product->stock;
        $min_stock    = (int) $validated['min_stock'];

        $validated['status']     = $currentStock === 0 ? 'out_of_stock' : ($currentStock <= $min_stock ? 'low_stock' : 'active');
        $validated['updated_by'] = auth()->id();

        $supplierIds = $validated['supplier_ids'] ?? [];
        unset($validated['supplier_ids']);

        $product->update($validated);
        $product->suppliers()->sync($supplierIds);

        return redirect()->route('inventory.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if ($product->stockMovements()->exists()) {
            return back()->with('error', 'Cannot delete — stock movement history exists. Set status to Inactive instead.');
        }

        $product->suppliers()->detach();
        $product->delete();

        return redirect()->route('inventory.index')->with('success', 'Product deleted.');
    }
}
