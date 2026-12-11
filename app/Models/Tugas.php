<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'divisi_id',
        'judul_tugas',
        'deskripsi',
        'prioritas',
        'status',
        'tenggat',
        'lampiran',
    ];

    protected $casts = [
        'tenggat' => 'date',
    ];

    public function divisi()
    {
        return $this->belongsTo(Divisi::class, 'divisi_id');
    }
}