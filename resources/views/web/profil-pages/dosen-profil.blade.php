@extends('layout.dashboard-dosen-layout')

@section('main')
    <div class="mb-3">
        @if (session('error'))
        <x-alert.error-alert message="{{session('error')}}"/>
        @endif
        @if (session('success'))
        <x-alert.success-alert message="{{session('success')}}"/>
        @endif
    </div>
    <form action="{{route('dosen-profil-update', ['user'=>$data_dosen->id])}}" method="post" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-6">
            <label for="nama" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Nama
            </label>
            <input type="text" id="nama" name="nama"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                placeholder="Masukan nama dosen" value="{{ old('nama') ?? $data_dosen->nama}}" required>
            </div>
        <div class="mb-6">
            <label for="nip" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                NIP
            </label>
            <input type="text" id="nip" name="nip"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                placeholder="Masukan NIP dosen" value="{{ old('nip') ?? $data_dosen->nip  }}" required>
        </div>
        {{-- <div class="flex justify-end mb-6">
            <a href="{{route('dosen-reset-password')}}"
                class="font-medium text-blue-600 dark:text-blue-500 hover:underline">
                Ubah Kata Sandi
            </a>
        </div> --}}

        <div class="flex justify-end space-x-3 mt-5">
            <button type="submit"
                class="active:outline-none text-white bg-blue-700 hover:bg-blue-800 active:ring-4 active:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:active:ring-blue-800">
                Simpan
            </button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Panggil fungsi addBreadcrumb untuk menambahkan "Daftar Akun" ke breadcrumb
            addBreadcrumb('Home', '{{ route('dosen-dashboard') }}');
            addBreadcrumb('Profil', '');
        });
    </script>
@endsection
