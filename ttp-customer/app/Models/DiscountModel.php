<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountModel extends Model
{

    protected $table = 'discounts';

    protected $fillable = [
        'name',
        'percent',
        'start_date',
        'end_date',
    ];

    public function products()
    {
        return $this->hasMany(ProductModel::class);
    }
}
