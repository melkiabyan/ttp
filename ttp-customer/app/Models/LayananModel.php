<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananModel extends Model
{
    protected $table = 'layanan';

    protected $fillable = [
        'jenis_layanan',
        'created_at',
        'updated_at',
    ];
}
