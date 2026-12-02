<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryModel extends Model
{

    protected $table = 'categories';

    protected $fillable = ['name']; // 👈 ini penting!

    public function products()
    {
        return $this->hasMany(ProductModel::class);
    }
}
