<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Startup extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
        'kategori',
        'kota',
        'website',
        'email',
        'logo',
    ];
}
