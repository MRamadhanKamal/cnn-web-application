<?php

namespace App\Http\Controllers\web\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\KelasMahasiswaRequest;
use App\Models\Kelas;
use App\Models\KelasMahasiswa;
use App\Models\Mahasiswa;
use App\Models\Pertemuan;
use Illuminate\Http\Request;

class KelasMahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Kelas $kela)
    {
        // dd($kela->id);
        $kelasmahasiswa = KelasMahasiswa::where('id_kelas',$kela->id)->get();

        $data = [
            'kelas' => $kela,
            'kelasmahasiswa' => $kelasmahasiswa,
            'mahasiswa' => Mahasiswa::whereNotIn('id', $kela->kelasmahasiswa->pluck('id_mahasiswa'))->get(),
            'title_page' => 'Daftar Mahasiswa'
        ];

        return view('web.list-kelasmahasiswa-pages.kelasmahasiswa-index',$data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(KelasMahasiswaRequest $request, Kelas $kela)
    {
        // dd($request->validated());
        $data = $request->validated();

        foreach($data['id_mahasiswa'] as $id_mahasiswa){
            $kelas = new KelasMahasiswa($data);
            $kelas->id_kelas = $data['id_kelas'];
            $kelas->id_mahasiswa = $id_mahasiswa;
            $kelas->save();
            // $kelas->mahasiswa()->attach($id_mahasiswa);
        }


        return redirect()->route('kelas.mahasiswa.index',['kela' => $kela->id])->with('success', 'Berhasil menambahkan mahasiswa');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\KelasMahasiswa  $kelasMahasiswa
     * @return \Illuminate\Http\Response
     */
    public function show(KelasMahasiswa $kelasmahasiswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\KelasMahasiswa  $kelasMahasiswa
     * @return \Illuminate\Http\Response
     */
    public function edit(KelasMahasiswa $kelasMahasiswa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\KelasMahasiswa  $kelasMahasiswa
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, KelasMahasiswa $kelasMahasiswa)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\KelasMahasiswa  $kelasMahasiswa
     * @return \Illuminate\Http\Response
     */
    public function destroy(Kelas $kela, Mahasiswa $mahasiswa)
    {
        $kelasmahasiswa = KelasMahasiswa::where('id_kelas', $kela->id)
        ->where('id_mahasiswa', $mahasiswa->id)
        ->first();

        $kelasmahasiswa->delete();

        return to_route('kelas.mahasiswa.index', ['kela' => $kela->id])->with('success','Berhasil menghapus mahasiswa dari kelas');
    }
}
