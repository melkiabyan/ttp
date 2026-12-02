<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $fillable = ['jenis_layanan'];

    public function products()
    {
        return $this->hasMany(Product::class, 'layanan_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'layanan_id');
    }

    public function kontraktors()
    {
        return $this->hasMany(Kontraktor::class, 'layanan_id');
    }
}
