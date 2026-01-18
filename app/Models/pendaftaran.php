<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pendaftaran extends Model
{
    
    protected $fillable = [
        'nomor_identitas',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'nomor_telepon',
        'email',
        'latitude',
        'longitude',
    ];
}
