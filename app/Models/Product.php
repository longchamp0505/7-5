<?php

// app/Models/Product.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'val', 'explanation', 'picture', 'genre'
    ];

    // 税込価格を計算するアクセサリ
    public function getTaxIncludedPriceAttribute()
    {
        return floor($this->val * 1.1); // 10% 消費税
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}

