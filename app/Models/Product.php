<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'slug',
        'name',
        'thumbnail',
        'photo',
        'about',
        'tagline',
        'price',
        'duration',
        'capacity',
        'is_popular',
        'price_per_person',
        'enable_patungan',
        'enable_private',
        'popular_detail_id',
        'account_email',
        'account_password',
        'max_devices',
        'additional_notes',
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'popular_detail_id' => 'integer',
    ];


    protected function name(): Attribute
    {
        return Attribute::make(
            set: fn(string $value) => [
                'name' => $value,
                'slug' => Str::slug($value)
            ]
        );
    }

    public function keypoints()
    {
        return $this->hasMany(ProductKeypoint::class);
    }

    public function packages()
    {
        return $this->hasMany(\App\Models\ProductPackage::class);
    }

    public function popularDetail()
    {
        return $this->belongsTo(\App\Models\ProductPackageDetail::class, 'popular_detail_id');
    }
}
