<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderModel extends Model
{

    protected $table = 'orders';

    protected $fillable = [
        'customer_name',
        'email',
        'phone',
        'address',
        'shipping_cost',
        'total_price',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderitemModel::class);
    }

    public function shipment()
    {
        return $this->hasOne(ShipmentModel::class);
    }
}
