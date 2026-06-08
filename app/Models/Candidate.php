<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = [
        'nama',
        'nisn',
        'jurusan',
        'ttl',
        'visi',
        'misi',
        'foto',
        'suara'
    ];
}