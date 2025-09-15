<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPackage extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'type',
        'is_enabled',
        'is_default',
        'sort_order',
        'price_per_seat',
        'price_total',
        'seats',
        'duration_value',
        'duration_unit'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
