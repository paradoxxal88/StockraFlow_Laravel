<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryItem extends Model
{
    protected $fillable = [
        'delivery_id',
        'purchase_order_item_id',
        'received_qty',
    ];

    // Accessor: read ordered_qty transparently via the FK relation
    public function getOrderedQtyAttribute(): int
    {
        return $this->purchaseOrderItem?->quantity ?? 0;
    }

    // Accessor: read product transparently via the PO item
    public function getProductAttribute()
    {
        return $this->purchaseOrderItem?->product;
    }

    public function delivery()
    {
        return $this->belongsTo(Delivery::class);
    }

    public function purchaseOrderItem()
    {
        return $this->belongsTo(PurchaseOrderItem::class);
    }

    // Keep backward-compatible product() as a direct relation for places that eager-load it
    public function productRelation()
    {
        return $this->hasOneThrough(
            Product::class,
            PurchaseOrderItem::class,
            'id',            // FK on purchase_order_items
            'id',            // FK on products
            'purchase_order_item_id', // local key on delivery_items
            'product_id'     // local key on purchase_order_items
        );
    }
}
