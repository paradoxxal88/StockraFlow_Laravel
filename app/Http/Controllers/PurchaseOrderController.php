<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(auth()->user()->per_page ?? 25, 100);

        $pos = PurchaseOrder::with(['supplier', 'createdBy'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when(!auth()->user()->isAdmin(), fn($q) => $q->where('created_by', auth()->id()))
            ->latest()
            ->paginate($perPage);

        $base = auth()->user()->isAdmin()
            ? PurchaseOrder::query()
            : PurchaseOrder::where('created_by', auth()->id());

        $stats = [
            'total'    => (clone $base)->count(),
            'pending'  => (clone $base)->where('status', 'submitted')->count(),
            'approved' => (clone $base)->where('status', 'approved')->count(),
            'received' => (clone $base)->where('status', 'received')->count(),
        ];

        return view('purchase-orders.index', compact('pos', 'stats'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 'active')->get();
        $products  = Product::where('status', '!=', 'out_of_stock')->get();
        return view('purchase-orders.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'          => 'required|exists:suppliers,id',
            'notes'                => 'nullable|string',
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'items.*.unit_price'   => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            // Race-condition-safe PO number: lock the last row to serialize generation
            $last = PurchaseOrder::lockForUpdate()->orderByDesc('id')->first();
            $seq  = $last ? ((int) substr($last->po_number, -3)) + 1 : 1;
            $poNumber = 'PO-' . date('Y') . '-' . str_pad($seq, 3, '0', STR_PAD_LEFT);

            $po = PurchaseOrder::create([
                'po_number'    => $poNumber,
                'supplier_id'  => $request->supplier_id,
                'created_by'   => auth()->id(),
                'status'       => $request->action === 'submit' ? 'submitted' : 'draft',
                'notes'        => $request->notes,
                'submitted_at' => $request->action === 'submit' ? now() : null,
            ]);

            $total = 0;
            foreach ($request->items as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'product_id'        => $item['product_id'],
                    'quantity'          => $item['quantity'],
                    'unit_price'        => $item['unit_price'],
                ]);
                $total += $item['quantity'] * $item['unit_price'];
            }

            $po->update(['total_amount' => $total]);

            if ($request->action === 'submit') {
                \App\Models\Notification::create([
                    'user_id'        => auth()->id(),
                    'type'           => 'po_submitted',
                    'title'          => 'PO Submitted',
                    'message'        => "Your Purchase Order {$po->po_number} was submitted for approval.",
                    'reference_type' => 'App\Models\PurchaseOrder',
                    'reference_id'   => $po->id,
                    'is_read'        => false,
                ]);
            }
        });

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order created.');
    }

    public function show(PurchaseOrder $purchase_order)
    {
        $purchase_order->load(['supplier', 'createdBy', 'approvedBy', 'items.product']);
        return view('purchase-orders.show', compact('purchase_order'));
    }

    public function edit(PurchaseOrder $purchase_order)
    {
        abort_unless(
            $purchase_order->created_by === auth()->id() || auth()->user()->isAdmin(),
            403
        );

        $purchase_order->load(['supplier', 'createdBy', 'approvedBy', 'items.product']);
        $suppliers = Supplier::where('status', 'active')->get();
        $products  = Product::where('status', '!=', 'out_of_stock')->get();

        return view('purchase-orders.edit', compact('purchase_order', 'suppliers', 'products'));
    }

    public function update(Request $request, PurchaseOrder $purchase_order)
    {
        abort_unless($purchase_order->status === 'draft', 403);
        abort_unless(
            $purchase_order->created_by === auth()->id() || auth()->user()->isAdmin(),
            403
        );

        $request->validate([
            'supplier_id'          => 'required|exists:suppliers,id',
            'notes'                => 'nullable|string',
            'items'                => 'required|array|min:1',
            'items.*.product_id'   => 'required|exists:products,id',
            'items.*.quantity'     => 'required|integer|min:1',
            'items.*.unit_price'   => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $purchase_order) {
            $newStatus = $request->action === 'submit' ? 'submitted' : 'draft';

            $purchase_order->update([
                'supplier_id'  => $request->supplier_id,
                'notes'        => $request->notes,
                'status'       => $newStatus,
                'submitted_at' => $newStatus === 'submitted' ? now() : null,
            ]);

            $purchase_order->items()->delete();

            $total = 0;
            foreach ($request->items as $item) {
                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchase_order->id,
                    'product_id'        => $item['product_id'],
                    'quantity'          => $item['quantity'],
                    'unit_price'        => $item['unit_price'],
                ]);
                $total += $item['quantity'] * $item['unit_price'];
            }

            $purchase_order->update(['total_amount' => $total]);

            if ($request->action === 'submit') {
                \App\Models\Notification::create([
                    'user_id'        => auth()->id(),
                    'type'           => 'po_submitted',
                    'title'          => 'PO Submitted',
                    'message'        => "Your Purchase Order {$purchase_order->po_number} was submitted for approval.",
                    'reference_type' => 'App\Models\PurchaseOrder',
                    'reference_id'   => $purchase_order->id,
                    'is_read'        => false,
                ]);
            }
        });

        return redirect()->route('purchase-orders.show', $purchase_order)
            ->with('success', 'Purchase order updated.');
    }

    public function destroy(PurchaseOrder $purchase_order)
    {
        abort_unless($purchase_order->status === 'draft', 403);
        abort_unless(
            $purchase_order->created_by === auth()->id() || auth()->user()->isAdmin(),
            403
        );

        $purchase_order->items()->delete();
        $purchase_order->delete();

        return redirect()->route('purchase-orders.index')
            ->with('success', 'Purchase order deleted.');
    }

    public function approve(PurchaseOrder $purchase_order)
    {
        abort_unless($purchase_order->status === 'submitted', 422, 'Only submitted orders can be approved.');

        $purchase_order->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        \App\Models\Notification::create([
            'user_id'        => $purchase_order->created_by,
            'type'           => 'po_approved',
            'title'          => 'PO Approved',
            'message'        => "Your Purchase Order {$purchase_order->po_number} has been approved.",
            'reference_type' => 'App\Models\PurchaseOrder',
            'reference_id'   => $purchase_order->id,
            'is_read'        => false,
        ]);

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order approved.');
    }

    public function reject(Request $request, PurchaseOrder $purchase_order)
    {
        abort_unless($purchase_order->status === 'submitted', 422, 'Only submitted orders can be rejected.');

        $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $purchase_order->update([
            'status'           => 'rejected',
            'approved_by'      => auth()->id(),
            'approved_at'      => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        \App\Models\Notification::create([
            'user_id'        => $purchase_order->created_by,
            'type'           => 'po_rejected',
            'title'          => 'PO Rejected',
            'message'        => "Your Purchase Order {$purchase_order->po_number} was rejected.",
            'reference_type' => 'App\Models\PurchaseOrder',
            'reference_id'   => $purchase_order->id,
            'is_read'        => false,
        ]);

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase order rejected.');
    }
}
