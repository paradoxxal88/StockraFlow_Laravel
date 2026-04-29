<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'reason'     => 'required|in:customer_purchase,damaged_lost',
        ]);

        try {
            DB::transaction(function () use ($request) {
                $product = Product::lockForUpdate()->find($request->product_id);

                if ($product->stock < $request->quantity) {
                    throw new \Exception('Insufficient stock for this transaction. Available: ' . $product->stock);
                }

                $product->stock -= $request->quantity;
                $product->status = $product->stock <= 0 ? 'out_of_stock'
                    : ($product->stock <= $product->min_stock ? 'low_stock' : 'active');
                $product->save();

                StockMovement::create([
                    'product_id' => $request->product_id,
                    'user_id'    => auth()->id(),
                    'type'       => 'out',
                    'quantity'   => $request->quantity,
                    'reason'     => $request->reason,
                    'delivery_id'=> null,
                ]);
            });

            \App\Models\Notification::create([
                'user_id'        => auth()->id(),
                'type'           => 'stock_out_recorded',
                'title'          => 'Stock Out',
                'message'        => "You recorded a stock out of {$request->quantity} units.",
                'reference_type' => 'App\Models\Product',
                'reference_id'   => $request->product_id,
                'is_read'        => false,
            ]);

            // Fire low-stock alert to admins if stock is now at or below minimum
            $product = Product::find($request->product_id);
            if ($product && $product->stock <= $product->min_stock) {
                $admins = \App\Models\User::where('role', 'admin')->get();
                foreach ($admins as $admin) {
                    \App\Models\Notification::create([
                        'user_id'        => $admin->id,
                        'type'           => 'low_stock',
                        'title'          => 'Low Stock Alert',
                        'message'        => "{$product->name} (SKU: {$product->sku}) is low or out of stock. Current stock: {$product->stock}.",
                        'reference_type' => 'App\Models\Product',
                        'reference_id'   => $product->id,
                        'is_read'        => false,
                    ]);
                }
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with('success', 'Stock-out recorded.');
    }
}