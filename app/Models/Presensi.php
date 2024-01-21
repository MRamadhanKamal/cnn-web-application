<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi';

    protected $fillable = [
        'id_jadwal',
        'id_mahasiswa',
        'keterangan'
    ];

    public function mahasiswa(){
        return $this->belongsTo(Mahasiswa::class, 'id_mahasiswa', 'id');
    }

    public function pertemuan(){
        return $this->belongsTo(Pertemuan::class, 'id_pertemuan', 'id');
    }

}
