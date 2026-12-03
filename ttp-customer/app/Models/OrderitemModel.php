<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderitemModel extends Model
{

    protected $table = 'orderitems';

    protected $fillable = [
        'order_id',
        'product_id',
        'price_at_purchase',
        'quantity',
    ];

    public function order()
    {
        return $this->belongsTo(OrderModel::class, 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductModel::class, 'product_id');
    }
}
