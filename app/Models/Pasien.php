<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pasien extends Model
{
    protected $table = 'pasien';

    protected $fillable = [
        'nomor_rm',
        'nama',
        'tanggal_lahir',
        'nomor_telepon',
        'alamat',
    ];

    protected $hidden = ['created_at', 'updated_at'];

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
    ];
}
