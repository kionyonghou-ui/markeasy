<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    //
    protected $table = 'product_variations';
    protected $fillable = [
        'product_id',
        'sku',
        'price',
        'sale_price',
        'status'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}

