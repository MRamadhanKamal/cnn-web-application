@extends('layout.dashboard-dosen-layout')

<style>
    .action-icons a {
        margin-right: 0.5rem;
    }
</style>

@section('main')
    {{-- <div class="flex flex-wrap items-center justify-between">
        <form>
            <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">
                Cari Mata Kuliah
            </label>
            <div class="relative">
                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 20 20">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </div>
                <input type="search" id="default-search"
                    class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                    placeholder="Cari Mata Kuliah" required>
                <button type="submit" id="search-button"
                    class="text-white absolute end-2.5 bottom-2 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-xs px-2.5 py-1.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                    Cari
                </button>
            </div>
        </form>

        <a type="button" href="{{ route('matakuliah.create') }}"
            class="mt-5 active:outline-none text-white bg-blue-700 hover:bg-blue-800 active:ring-4 active:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:active:ring-blue-800">
            Tambah Data
        </a>
    </div> --}}
    <a href="{{route('dosen-kelas.index', ['dosen_kela' => $kelas->id])}}" class="flex items-center font-semibold text-blue-500 hover:underline">
        <span class="iconify mr-2" data-icon="ep:back"></span>
        Daftar Kelas
    </a>

    <div class="flex justify-end items-center gap-3">
        <form action="{{route('dosen-kelas.mahasiswa.store', ['dosen_kela' => $kelas->id])}}" method="POST">
            @csrf
            <input type="hidden" name="id_kelas" value="{{ $kelas->id }}">
            <div class="flex flex-wrap items-center justify-start mt-5">
                <div class="mr-2">
                    <select id="dropdownSelect" name="id_mahasiswa[]" multiple
                        class="text-black bg-gray-50 hover:bg-gray-100 active:ring-4 active:outline-none active:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center inline-flex items-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:active:ring-blue-800
                        {{-- @error('id_mahasiswa') border-red-500 @enderror --}}
                        ">
                        @foreach ($mahasiswa as $mahasiswa)
                        <option value="{{ $mahasiswa->id }}" {{ in_array($mahasiswa->id, (array)old('id_mahasiswa', [])) ? 'selected' : '' }}>{{ $mahasiswa->nama }}</option>
                        @endforeach
                    </select>
                    {{-- @error('id_mahasiswa')
                    <div class="text-red-500 text-sm mb-2">
                        {{$message}}
                    </div>
                    @enderror --}}
                </div>
                <button type="submit" class="ml-auto active:outline-none text-white bg-blue-700 hover:bg-blue-800 active:ring-4 active:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:active:ring-blue-800">
                    Tambah
                </button>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="mt-5 relative overflow-x-auto shadow-md sm:rounded-lg">
        <div class="mb-3">
            @if (session('error'))
            <x-alert.error-alert message="{{session('error')}}"/>
            @endif
            @if (session('success'))
            <x-alert.success-alert message="{{session('success')}}"/>
            @endif
        </div>
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        <div class="flex items-center">
                            No
                            {{-- <a href="#"><span class="iconify" data-width="12" data-icon="icon-park-solid:sort"></span></a> --}}
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3">
                        <div class="flex items-center">
                            NPM
                            <a href="#"><span class="iconify" data-width="12" data-icon="icon-park-solid:sort"></span></a>
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3">
                        <div class="flex items-center">
                            Nama
                            <a href="#"><span class="iconify" data-width="12" data-icon="icon-park-solid:sort"></span></a>
                        </div>
                    </th>
                    <th scope="col" class="px-6 py-3">
                        AKSI
                    </th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 1;
                @endphp
                @forelse ($kelasmahasiswa as $kelasmahasiswa)
                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{$i++}}
                    </th>
                    <td class="px-6 py-4">
                        {{$kelasmahasiswa->mahasiswa->npm}}
                    </td>
                    <td class="px-6 py-4">
                        {{$kelasmahasiswa->mahasiswa->nama}}
                    </td>
                    <td class="px-6 py-4 flex items-center action-icons">
                        <form action="{{route('dosen-kelas.mahasiswa.destroy', ['dosen_kela'=>$kelasmahasiswa->kelas->id,'mahasiswa'=>$kelasmahasiswa->mahasiswa->id])}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="mt-3.5" onclick="return confirm('Anda yakin ingin menghapus {{$kelasmahasiswa->mahasiswa->nama}} ?')">
                                <span class="iconify hover:text-neutral-300" data-width="25" data-icon="mdi:delete-outline"></span>
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="4">Tidak Ada Data</td>
                </tr>

                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Panggil fungsi addBreadcrumb untuk menambahkan "Daftar Akun" ke breadcrumb
            addBreadcrumb('Home', '{{ route('dosen-dashboard') }}');
            addBreadcrumb('Kelas', '{{ route('dosen-kelas.index') }}');
            addBreadcrumb('Mahasiswa', '');
        });
    </script>
@endsection

@push('script')
    <script>
        $(document).ready(function() {
            $('#dropdownSelect').select2({
                placeholder: 'Pilih Mahasiswa', // Placeholder yang ditampilkan
                allowClear: true
            });
        });
    </script>
@endpush
