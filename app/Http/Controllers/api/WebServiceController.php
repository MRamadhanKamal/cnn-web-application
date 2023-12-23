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

        $data = [
            'file'  => $file
        ];


        $response = Http::attach('file', $file->get())->post('http://127.0.0.1:8001/predict');

        return response($response);
    }
}
