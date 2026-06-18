<?php

namespace App\Models;

use Database\Factories\ProdiFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    /** @use HasFactory<ProdiFactory> */
    use HasFactory;

    protected $fillable = [
        'nama_prodi',
        'jenjang_studi',
        'keterangan',
    ];
}
