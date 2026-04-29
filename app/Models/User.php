<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'username',
        'email',
        'password',
        'role',
        'status',
        'avatar',
        'per_page',
        'timezone',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'created_by');
    }

    public function approvedOrders()
    {
        return $this->hasMany(PurchaseOrder::class, 'approved_by');
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'received_by');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getInitialsAttribute(): string
    {
        if ($this->first_name) {
            return strtoupper(substr($this->first_name, 0, 1) . substr($this->last_name ?? '', 0, 1));
        }
        return strtoupper(substr($this->name, 0, 2));
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->first_name) {
            return trim($this->first_name . ' ' . $this->last_name);
        }
        return $this->name;
    }
}
