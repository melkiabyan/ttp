<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    protected $table = 'discounts';
    protected $fillable = ['name', 'percent', 'start_date', 'end_date'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'discount_id');
    }

    public function isActive(): bool
    {
        $today = now()->toDateString();
        return $this->start_date->toDateString() <= $today && $this->end_date->toDateString() >= $today;
    }
}
