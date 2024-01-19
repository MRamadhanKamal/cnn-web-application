<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa';

    protected $fillable = [
        'index',
        'npm',
        'nama'
    ];

    public function kelasmahasiswa(){
        return $this->hasMany(KelasMahasiswa::class, 'id_mahasiswa', 'id');
    }
}
