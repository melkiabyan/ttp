<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderitemModel extends Model
{

    protected $table = 'Orderitems';

    protected $fillable = [
        'order_id',
        'product_id',
        'price_at_purchase',
        'quantity',
    ];

    public function order()
    {
        return $this->belongsTo(OrderModel::class);
    }

    public function product()
    {
        return $this->belongsTo(ProductModel::class);
    }
}
