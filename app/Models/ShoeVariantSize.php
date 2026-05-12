<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShoeVariantSize extends Model
{
    use HasFactory;

    protected $fillable = [
        'shoe_variant_id',
        'size',
    ];

    public function variant()
    {
        return $this->belongsTo(ShoeVariant::class, 'shoe_variant_id');
    }
}
