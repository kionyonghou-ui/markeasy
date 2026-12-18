<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cartDetails extends Model
{
    //
    protected $table = 'cart_detail';
    protected $fillable = [
        'cart_id',
        'product_variation_id',
        'quantify',
        'unit_price'
    ];

    public function cart()
    {
        return $this->belongsTo(Cart::class, 'cart_id');
    }

    public function product_variation()
    {
        return $this->belongsTo(ProductVariation::class, 'product_variation_id');
    }
}
