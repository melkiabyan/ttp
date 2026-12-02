<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontraktorModel extends Model
{
    protected $table = 'kontraktor';

    protected $fillable = [
        'layanan_id',
        'jenis_kontraktor',
        'description',
        'created_at',
        'updated_at',
    ];

    public function layanan()
    {
        return $this->belongsTo(LayananModel::class);
    }

    public function details()
    {
        return $this->hasMany(JenisKontraktorModel::class, 'kontraktor_id');
    }
}
