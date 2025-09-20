<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPackageDetail extends Model
{
    protected $fillable = [
        'product_package_id',
        'duration_value',
        'duration_unit',
        'price',
        'is_active',
        'is_popular',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'is_popular' => 'boolean',
    ];

    public function package()
    {
        return $this->belongsTo(ProductPackage::class, 'product_package_id');
    }
}
