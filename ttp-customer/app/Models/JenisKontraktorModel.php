<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKontraktorModel extends Model
{
    protected $table = 'jenis_kontraktor';

    protected $fillable = [
        'kontraktor_id',
        'detail',
        'created_at',
        'updated_at',
    ];

    public function kontraktor()
    {
        return $this->belongsTo(KontraktorModel::class);
    }
}
