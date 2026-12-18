<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    //
    protected $table = 'product';
    protected $fillable = [
        'name',
        'brand_id',
        'slug',
        'description',
        'status',
        'published_at'
    ];

    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brand_id');
    }

    public function product_variation()
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function category_product()
    {
        return $this->hasMany(CategoryProduct::class);
    }
}
