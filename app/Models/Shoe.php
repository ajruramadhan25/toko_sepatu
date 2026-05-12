<?php

namespace App\Models;

use App\Models\ShoeVariant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shoe extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'brand',
        'type',
        'description',
        'price',
        'stock',
        'image',
        'sizes',
    ];

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    public function variants()
    {
        return $this->hasMany(ShoeVariant::class);
    }
}
