<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\DeliveryItem;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $deliveries = Delivery::with(['purchaseOrder.supplier', 'receivedBy'])
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when(auth()->user()->role === 'staff', fn($q) => $q->where('received_by', auth()->id()))
            ->latest()
            ->paginate(min(auth()->user()->per_page ?? 25, 100));

        return view('deliveries.index', compact('deliveries'));
    }

    public function create()
    {
        $approved_pos = PurchaseOrder::where('status', 'approved')
            ->with(['supplier', 'items.product'])
            ->get();

        return view('deliveries.create', compact('approved_pos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'purchase_order_id'        => 'required|exists:purchase_orders,id',
            'notes'                    => 'nullable|string',
            'items'                    => 'required|array|min:1',
            'items.*.product_id'       => 'required|exists:products,id',
            'items.*.received_qty'     => 'required|integer|min:0',
        ]);

        // Load PO items indexed by product_id so we can look up ordered qty
        $poItems = PurchaseOrderItem::where('purchase_order_id', $request->purchase_order_id)
            ->get()
            ->keyBy('product_id');

        // Guard: received_qty must not exceed the ordered quantity from the PO item
        foreach ($request->items as $index => $item) {
            $orderedQty = $poItems[$item['product_id']]->quantity ?? 0;
            if ((int)$item['received_qty'] > $orderedQty) {
                return back()->withErrors([
                    "items.{$index}.received_qty" => "Received quantity cannot exceed ordered quantity ({$orderedQty}).",
                ])->withInput()->with('error', 'One or more received quantities exceed the ordered amount.');
            }
        }

        DB::transaction(function () use ($request) {
            $isPartial = false;

            $delivery = Delivery::create([
                'purchase_order_id' => $request->purchase_order_id,
                'received_by'       => auth()->id(),
                'status'            => 'pending',
                'notes'             => $request->notes,
                'delivered_at'      => now(),
            ]);

            foreach ($request->items as $item) {
                $poItem = $poItems[$item['product_id']];

                DeliveryItem::create([
                    'delivery_id'            => $delivery->id,
                    'purchase_order_item_id' => $poItem->id,
                    'received_qty'           => $item['received_qty'],
                ]);

                $product = \App\Models\Product::lockForUpdate()->find($item['product_id']);
                $product->stock += $item['received_qty'];
                $product->status = $product->stock <= 0 ? 'out_of_stock'
                    : ($product->stock <= $product->min_stock ? 'low_stock' : 'active');
                $product->save();

                StockMovement::create([
                    'product_id'  => $item['product_id'],
                    'user_id'     => auth()->id(),
                    'type'        => 'in',
                    'quantity'    => $item['received_qty'],
                    'reason'      => 'delivery',
                    'delivery_id' => $delivery->id,
                ]);

                if ($item['received_qty'] < $poItem->quantity) {
                    $isPartial = true;
                }
            }

            $delivery->update(['status' => $isPartial ? 'partial' : 'received']);

            // Only mark PO as 'received' when fully received.
            // If partial, PO stays 'approved' so another delivery can be recorded.
            PurchaseOrder::find($request->purchase_order_id)->update([
                'status'      => $isPartial ? 'approved' : 'received',
                'received_at' => $isPartial ? null : now(),
            ]);

            $admins = \App\Models\User::where('role', 'admin')->get();
            $po = PurchaseOrder::find($request->purchase_order_id);
            foreach ($admins as $admin) {
                \App\Models\Notification::create([
                    'user_id'        => $admin->id,
                    'type'           => 'delivery_received',
                    'title'          => 'Delivery Received',
                    'message'        => "Delivery recorded for Purchase Order {$po->po_number}.",
                    'reference_type' => 'App\Models\Delivery',
                    'reference_id'   => $delivery->id,
                    'is_read'        => false,
                ]);
            }

            // Notify staff who created the PO
            if ($po->created_by && !\App\Models\User::find($po->created_by)->isAdmin()) {
                \App\Models\Notification::create([
                    'user_id'        => $po->created_by,
                    'type'           => 'delivery_received',
                    'title'          => 'Delivery Received',
                    'message'        => "Your Purchase Order {$po->po_number} was received.",
                    'reference_type' => 'App\Models\Delivery',
                    'reference_id'   => $delivery->id,
                    'is_read'        => false,
                ]);
            }
        });

        return redirect()->route('deliveries.index')->with('success', 'Delivery recorded. Stock updated.');
    }

    public function show(Delivery $delivery)
    {
        $delivery->load(['purchaseOrder.supplier', 'receivedBy', 'items.purchaseOrderItem.product']);
        return view('deliveries.show', compact('delivery'));
    }
}