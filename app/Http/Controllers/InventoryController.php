<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%')
                    ->orWhere('brand', 'like', '%' . $request->search . '%');
            })
            ->when($request->category_id, fn($q) => $q->where('category_id', $request->category_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status));

        $products   = $query->paginate(min(auth()->user()->per_page ?? 25, 100))->withQueryString();
        $categories = Category::all();

        $stats = [
            'total'        => Product::count(),
            'active'       => Product::where('status', 'active')->count(),
            'low_stock'    => Product::where('status', 'low_stock')->count(),
            'out_of_stock' => Product::where('status', 'out_of_stock')->count(),
        ];

        return view('inventory.index', compact('products', 'categories', 'stats'));
    }

    public function lowStock(Request $request)
    {
        $products = Product::with('category')
            ->whereIn('status', ['low_stock', 'out_of_stock'])
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('sku', 'like', '%' . $request->search . '%')
                    ->orWhere('brand', 'like', '%' . $request->search . '%');
            })
            ->orderBy('stock')
            ->paginate(min(auth()->user()->per_page ?? 25, 100))
            ->withQueryString();

        $categories = Category::all();

        return view('inventory.low-stock', compact('products', 'categories'));
    }
}
