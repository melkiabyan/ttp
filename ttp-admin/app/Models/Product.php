<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock',
        'images',
        'is_rentable',
        'layanan_id',
        'category_id',
        'discount_id',
    ];

    protected $casts = [
        'images' => 'array',
        'is_rentable' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function discount()
    {
        return $this->belongsTo(Discount::class, 'discount_id');
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id');
    }

    public function getFinalPriceAttribute(): int
    {
        $percent = $this->discount?->percent ?? 0;
        return $percent ? (int) round($this->price - ($this->price * $percent / 100)) : (int) $this->price;
    }
}
