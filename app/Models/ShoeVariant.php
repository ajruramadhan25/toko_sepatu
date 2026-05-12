<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoeVariant extends Model
{
    use HasFactory;

    protected $fillable = [
        'shoe_id',
        'name',
        'price',
        'stock',
        'image',
    ];

    public function shoe()
    {
        return $this->belongsTo(Shoe::class);
    }

    public function sizes()
    {
        return $this->hasMany(ShoeVariantSize::class);
    }
}
