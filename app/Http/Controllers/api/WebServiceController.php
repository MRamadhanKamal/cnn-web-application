<?php

namespace App\Http\Controllers\api;


use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Pertemuan;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class WebServiceController extends Controller
{
    public function predict(Request $request, Pertemuan $pertemuan){
        // TODO: Save presensi berdasarkan npm yang dikirim
        // {
        //     'prediction': prediction,
        //     'probability': prob * 100,
        // }
        $data = [
            'npm' => $request->prediction,
            'id_pertemuan' => $pertemuan->id,
            'keterangan' => 'Hadir'
        ];

        $mahasiswa = Mahasiswa::where('npm', $data['npm'])->first()->id;

        $check = Presensi::where('id_mahasiswa',$mahasiswa)->where('id_pertemuan',$pertemuan->id)->first();
        if($check){
            return response(['status'=> 200, 'message'=>'Mahasiswa sudah melakukan presensi']);
        }

        $presensi = new Presensi($data);
        $presensi->id_pertemuan = $data['id_pertemuan'];
        $presensi->id_mahasiswa = $mahasiswa;
        $presensi->keterangan = $data['keterangan'];

        $presensi->save();

        return response(['status'=> 200, 'message' => 'Berhasil melakukan presensi']);
    }


}
