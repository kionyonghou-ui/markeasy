<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Categories extends Model implements HasMedia
{
    //
    use InteractsWithMedia;

    protected $table = 'categoires';
    protected $fillable = [
        'name',
        'sub',
        'status'
    ];
    public function category_product()
    {
        return $this->hasMany(CategoryProduct::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cate_image')->singleFile();    
    }
}
