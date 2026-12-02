<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePartsModel extends Model
{
    protected $guarded = [];

    //protected $casts = [
    //    'images' => 'array',
    //];

    public function getImagesAttribute($value)
    {
        $images = json_decode($value, true);

        // Clean path: hapus backslash yang nggak perlu
        return collect($images)
            ->map(fn($path) => str_replace('\\', '/', $path))
            ->toArray();
    }

    public function setImagesAttribute($value)
    {
        // Simpan sebagai array of clean paths
        $this->attributes['images'] = json_encode(
            collect($value)->map(fn($path) => str_replace('\\', '/', $path))->toArray()
        );
    }

    use HasFactory;
}
