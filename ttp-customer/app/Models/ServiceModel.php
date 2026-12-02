<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceModel extends Model
{
    protected $table = 'service';

    protected $fillable = [
        'layanan_id',
        'jenis_service',
        'description',
        'created_at',
        'updated_at',
    ];

    public function layanan()
    {
        return $this->belongsTo(LayananModel::class);
    }
}
