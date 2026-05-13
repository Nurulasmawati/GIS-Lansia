<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lansia extends Model
{
    protected $fillable = [
        'nik',
        'nama',
        'umur',
        'alamat',
        'latitude',
        'longitude'
    ];
}