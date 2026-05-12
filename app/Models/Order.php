<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'shipping_address',
        'customer_phone',
        'payment_method',
        'total',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getPaymentMethodLabelAttribute()
    {
        $methods = [
            'bca' => 'Bank BCA - Virtual Account',
            'mandiri' => 'Bank Mandiri - Virtual Account',
            'bni' => 'Bank BNI - Virtual Account',
            'bri' => 'Bank BRI - Virtual Account',
            'qris' => 'QRIS',
        ];

        return $methods[$this->payment_method] ?? ucfirst(str_replace('_', ' ', $this->payment_method ?? 'dummy'));
    }
}
