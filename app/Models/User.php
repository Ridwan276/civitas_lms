<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'nim',
        'nip',
        'email',
        'password',
        'role',
        'program_studi',
        'angkatan',
        'status',
        'jenis_kelamin',
        'agama',
        'jenis_kelas',
        'photo',
        'nik',
        'npwp',
        'tempat_lahir',
        'tanggal_lahir',
        'kewarganegaraan',
        'no_telepon',
        'status_perkawinan',
        'golongan_darah',
        'berat_badan',
        'tinggi_badan',
        'ukuran_baju',
        'alamat',
        'kelas',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->hasOne(\App\Models\Profile::class);
    }

    // Relasi: Dosen memiliki banyak kelas
    public function kelasDibimbing()
    {
        return $this->hasMany(\App\Models\Kelas::class, 'dosen_id');
    }

    // Relasi: Mahasiswa mengikuti banyak kelas
    public function kelasDiikuti()
    {
        return $this->belongsToMany(\App\Models\Kelas::class, 'kelas_mahasiswa', 'mahasiswa_id', 'kelas_id');
    }

    // Relasi: Dosen memiliki banyak materi
    public function materials()
    {
        return $this->hasMany(\App\Models\Material::class, 'user_id');
    }

    // Relasi: Dosen memiliki banyak tugas
    public function tugas()
    {
        return $this->hasMany(\App\Models\Tugas::class, 'user_id');
    }
}
