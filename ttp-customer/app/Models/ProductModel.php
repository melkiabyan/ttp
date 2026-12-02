<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductModel extends Model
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
        'features' => 'array',
        'specs' => 'array',
        'usages' => 'array',
    ];


    public function layanan()
    {
        return $this->belongsTo(LayananModel::class);
    }

    public function category()
    {
        return $this->belongsTo(CategoryModel::class);
    }

    public function discount()
    {
        return $this->belongsTo(DiscountModel::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItemModel::class);
    }

    // App\Models\Product.php

    public function getImageAttribute()
    {
        // Karena $this->images udah array, langsung aja ambil
        return $this->images[0] ?? null;
    }
}
