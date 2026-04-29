<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'company_name',
        'contact_name',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_supplier');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
