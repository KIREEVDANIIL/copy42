<?php
// app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'category',
        'price',
        'stock',
        'description',
        'image'
    ];

    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, '', ' ') . ' ₽';
    }

    public function getImageUrlAttribute()
    {
        if (!$this->image) {
            return null;
        }
        
        return Storage::url($this->image);
    }

    // Для маршрутизации по ID (вместо slug)
    public function getRouteKeyName()
    {
        return 'id';
    }
}