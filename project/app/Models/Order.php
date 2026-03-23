<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public const PAYMENT_METHODS = [
        'cod' => 'Cash on Delivery',
        'gcash' => 'GCash',
        'bank_transfer' => 'Bank Transfer',
        'card' => 'Card / Debit / Credit',
    ];

    public const DELIVERY_OPTIONS = [
        'standard' => 'Standard Delivery',
        'express' => 'Express Delivery',
        'pickup' => 'Store Pickup',
    ];

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'address_line_1',
        'address_line_2',
        'city',
        'province',
        'postal_code',
        'payment_method',
        'delivery_option',
        'notes',
        'total_amount',
        'status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? ucfirst(str_replace('_', ' ', (string) $this->payment_method));
    }

    public function getDeliveryOptionLabelAttribute(): string
    {
        return self::DELIVERY_OPTIONS[$this->delivery_option] ?? ucfirst(str_replace('_', ' ', (string) $this->delivery_option));
    }

    public function getFormattedAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address_line_1,
            $this->address_line_2,
            trim(implode(', ', array_filter([$this->city, $this->province]))),
            $this->postal_code,
        ]);

        return implode(', ', $parts);
    }
}
