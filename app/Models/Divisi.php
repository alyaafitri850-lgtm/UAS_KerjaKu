<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Divisi extends Model
{
    protected $table = 'divisi';

    protected $fillable = [
        'nama_divisi',
        'keterangan',
    ];

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'divisi_id');
    }
}
