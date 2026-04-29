<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Product;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $suppliers = Supplier::with('products')->withCount('purchaseOrders')
            ->when($request->search, fn($q) => $q->where('company_name', 'like', '%'.$request->search.'%'))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->paginate(min(auth()->user()->per_page ?? 25, 100));

        $stats = [
            'total'     => Supplier::count(),
            'active'    => Supplier::where('status', 'active')->count(),
            'total_pos' => PurchaseOrder::count(),
        ];

        return view('suppliers.index', compact('suppliers', 'stats'));
    }

    public function create()
    {
        return redirect()->route('suppliers.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:255',
            'phone'        => 'nullable|string|max:50',
            'address'      => 'nullable|string',
            'status'       => 'required|in:active,inactive',
            'products'     => 'nullable|array',
            'products.*'   => 'exists:products,id',
        ]);

        $productIds = $validated['products'] ?? [];
        unset($validated['products']);

        $supplier = Supplier::create($validated);

        if ($productIds) {
            $supplier->products()->attach($productIds);
        }

        return redirect()->route('suppliers.index')->with('success', 'Supplier created.');
    }

    public function show(Supplier $supplier)
    {
        return redirect()->route('suppliers.index');
    }

    public function edit(Supplier $supplier)
    {
        return redirect()->route('suppliers.index');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'nullable|string|max:255',
            'email'        => 'nullable|email|max:255',
            'phone'        => 'nullable|string|max:50',
            'address'      => 'nullable|string',
            'status'       => 'required|in:active,inactive',
            'products'     => 'nullable|array',
            'products.*'   => 'exists:products,id',
        ]);

        $productIds = $validated['products'] ?? [];
        unset($validated['products']);

        $supplier->update($validated);

        if ($request->has('products')) {
            $supplier->products()->sync($productIds);
        }

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->purchaseOrders()->exists()) {
            return redirect()->route('suppliers.index')
                ->with('error', "Cannot delete '{$supplier->company_name}' — it has purchase orders on record. Remove or reassign those POs first.");
        }

        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted.');
    }
}