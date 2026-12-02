<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItemModel extends Model
{

    protected $table = 'cartitems';

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'rental_start_date',
        'rental_end_date',
    ];

    // Relasi ke Cart
    public function cart(): BelongsTo
    {
        return $this->belongsTo(CartModel::class);
    }

    // Relasi ke Product
    public function product(): BelongsTo
    {
        return $this->belongsTo(ProductModel::class);
    }
}
