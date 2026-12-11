<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $table = 'poli';

    protected $fillable = ['nama_poli'];

    protected $hidden = ['created_at', 'updated_at'];
}
