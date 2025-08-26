<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $fillable = [
        'mahasiswa_id', 'tugas_id', 'nilai', 'keterangan', 'user_id',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }
    public function dosen()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
