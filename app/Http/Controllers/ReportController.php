<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $perPage = auth()->user()->per_page ?? 25;

        // Tab 1 — Stock Levels
        $stockByCategory = Category::withSum('products as total_stock', 'stock')
            ->withCount([
                'products as active_count'        => fn($q) => $q->where('status', 'active'),
                'products as low_stock_count'     => fn($q) => $q->where('status', 'low_stock'),
                'products as out_of_stock_count'  => fn($q) => $q->where('status', 'out_of_stock'),
            ])
            ->get();

        $statusSummary = [
            'active'        => Product::where('status', 'active')->count(),
            'low_stock'     => Product::where('status', 'low_stock')->count(),
            'out_of_stock'  => Product::where('status', 'out_of_stock')->count(),
        ];

        $lowStockTable = Product::with('category')
            ->whereIn('status', ['low_stock', 'out_of_stock'])
            ->orderBy('stock')
            ->paginate($perPage)
            ->withQueryString();

        // Tab 2 — PO History
        $suppliers = Supplier::orderBy('company_name')->get();

        $purchaseOrders = PurchaseOrder::with(['supplier', 'createdBy'])
            ->when($request->po_status, fn($q) => $q->where('status', $request->po_status))
            ->when($request->supplier_id, fn($q) => $q->where('supplier_id', $request->supplier_id))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        // Tab 3 — Audit Trail
        $products = Product::orderBy('name')->get();

        $movements = StockMovement::with(['product', 'user'])
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->when($request->product_id, fn($q) => $q->where('product_id', $request->product_id))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return view('reports.index', compact(
            'stockByCategory',
            'statusSummary',
            'lowStockTable',
            'suppliers',
            'purchaseOrders',
            'products',
            'movements'
        ));
    }

    public function export()
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['id', 'product_sku', 'product_name', 'user_name', 'type', 'quantity', 'reason', 'created_at']);

            StockMovement::with(['product', 'user'])->chunk(200, function ($movements) use ($handle) {
                foreach ($movements as $m) {
                    fputcsv($handle, [
                        $m->id,
                        $m->product->sku ?? '',
                        $m->product->name ?? '',
                        $m->user->name ?? '',
                        $m->type,
                        $m->quantity,
                        $m->reason,
                        $m->created_at->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($handle);
        }, 'stock-movements-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
