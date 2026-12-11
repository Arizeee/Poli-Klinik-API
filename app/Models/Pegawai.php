<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Pegawai extends Model
{
    use HasApiTokens;

    protected $table = 'pegawai';

    protected $fillable = [
        'nip',
        'nama',
        'tanggal_lahir',
        'nomor_telepon',
        'email',
        'password',
    ];

    // password tidak pernah ikut dikirim ke client
    protected $hidden = ['password', 'created_at', 'updated_at'];

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'password' => 'hashed', // otomatis di-hash saat disimpan
    ];
}
