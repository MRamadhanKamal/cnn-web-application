<?php

namespace App\Http\Controllers\web\dosen;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfilRequest;
use App\Models\User;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function editProfil()
    {
        $user = auth()->user();
        $data = [
            'data_dosen' => $user,
            'title_page' => 'Ubah Profil'
        ];

        return view('web.profil-pages.dosen-profil', $data);
    }

    public function updateProfil(ProfilRequest $request, User $user)
    {
        $data = $request->validated();

        $user->update($data);

        return to_route('dosen-profil')->with('success','Berhasil mengubah profil');
    }

    public function editPassword()
    {
        $dosen = auth()->user();

        $data = [
            'data_dosen' => $dosen,
            'title_page' => 'Ubah Kata Sandi'
        ];
        return view('web.profil-pages.dosen-reset-password', $data);
    }

    public function updatePassword(ProfilRequest $request, User $user)
    {
        $data = $request->validated();

        $user->update($data);

        return to_route('dosen-profil')->with('success','Berhasil mengubah kata sandi');
    }
}
