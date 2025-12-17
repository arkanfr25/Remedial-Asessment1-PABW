<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    protected $fillable = [
    'user_id',
    'lowongan_id',
    'deskripsi_lamaran',
    'cv_file'
];

}
