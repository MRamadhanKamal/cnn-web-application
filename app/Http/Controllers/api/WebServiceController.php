<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class WebServiceController extends Controller
{
    public function predict(Request $request){
        $file = $request->file('file');

        $response = Http::withBody(
            base64_encode($file), 'image/jpeg'
        )->post('http://127.0.0.1:8001/predict');
        // $image_parts = explode(";base64,", $file);
        // $image_type_aux = Str::after($image_parts[0], '/');
        // dd($file);


        // $image_base64 = base64_decode($image_parts[1]);
        // $file_path = Storage::putFile('public', $file);
        // dd($file->getClientOriginalName());


        return response($response);
    }
}
