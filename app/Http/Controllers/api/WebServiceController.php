<?php

namespace App\Http\Controllers\api;


use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class WebServiceController extends Controller
{
    public function predict(Request $request){
        // TODO: Save presensi berdasarkan npm yang dikirim
        // {
        //     'prediction': prediction,
        //     'probability': prob * 100,
        // }
        Mahasiswa::where('npm', $request->prediction)->first();
    }
}
