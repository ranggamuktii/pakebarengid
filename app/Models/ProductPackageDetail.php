<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPackageDetail extends Model
{
    protected $fillable = ['product_package_id', 'duration_value', 'duration_unit', 'price', 'is_active'];
    public function package()
    {
        return $this->belongsTo(ProductPackage::class, 'product_package_id');
    }
}
