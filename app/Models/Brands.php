<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Brands extends Model implements HasMedia
{
    //
    use InteractsWithMedia;

    protected $table = 'brand';
    protected $fillable = [
        'name',
        'sub',
        'description',
        'website',
        'status'
    ];

    public function product()
    {
        return $this->hasMany(Product::class);
    }
    
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('brand_image')->singleFile();
    }
}
