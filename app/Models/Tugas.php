<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $fillable = [
        'judul', 'deskripsi', 'file_path', 'deadline', 'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
