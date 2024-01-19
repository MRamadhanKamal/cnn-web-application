@extends('layout.dashboard-dosen-layout')

@section('main')
    <style>
        @media (min-width: 768px) {
            #default-search {
                width: 50%;
            }

            #search-button {
                right: calc(50% + 1rem);
            }

            .card-container {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
            }

            .card {
                max-width: calc(33.333% - 16px);
                margin-top: 1.25rem;
            }

        }
    </style>

    {{-- Search --}}
    <x-search.search />

        {{-- Card --}}

    <div class="block mt-2 max-w-xs p-5 bg-blue-300 border border-gray-200 rounded-lg shadow hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
        <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
            {{$kelas->count()}}
        </h5>
        <p class="font-normal text-gray-700 dark:text-gray-400">
            Total Kelas
        </p>
    </div>



    {{-- <div class="card-container flex flex-col gap-4">
        <a href="#"
            class="card w-44 mt-5 p-10 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">

            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Noteworthy technology
                acquisitions
                2021</h5>
            <p class="font-normal text-gray-700 dark:text-gray-400">Here are the biggest enterprise technology acquisitions
                of
                2021 so far, in reverse chronological order.</p>
        </a>
        <a href="#"
            class="card w-44 mt-5 p-10 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">

            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Noteworthy technology
                acquisitions
                2021</h5>
            <p class="font-normal text-gray-700 dark:text-gray-400">Here are the biggest enterprise technology acquisitions
                of
                2021 so far, in reverse chronological order.</p>
        </a>
        <a href="#"
            class="card w-44 mt-5 p-10 bg-white border border-gray-200 rounded-lg shadow hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">

            <h5 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">Noteworthy technology
                acquisitions
                2021</h5>
            <p class="font-normal text-gray-700 dark:text-gray-400">Here are the biggest enterprise technology acquisitions
                of
                2021 so far, in reverse chronological order.</p>
        </a>
    </div> --}}

    {{-- Table --}}


    <div class="mt-10 relative overflow-x-auto shadow-md sm:rounded-lg">
        <h1 class="mb-2 mt-2 ml-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
            Jadwal
        </h1>
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Waktu
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Kelas
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Jenis
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Ruang
                    </th>
                </tr>
            </thead>
            <tbody>
                {{-- @forelse ($kelas as $kelasItem)
                    @php
                        $jadwalKelas = $jadwal[$kelasItem->id];
                    @endphp
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            @forelse ($jadwalKelas as $jadwalItem)
                                {{ \Carbon\Carbon::parse($jadwalItem->mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwalItem->selesai)->format('H:i') }}
                            @empty
                                Tidak Ada Jadwal
                            @endforelse
                        </th>
                        @if(!$jadwalKelas->isEmpty())
                            <td class="px-6 py-4">
                                {{ $jadwalKelas[0]->kelas->matakuliah->nama_mk.' ('.$jadwalKelas[0]->kelas->nama.')' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $jadwalKelas[0]->jenis }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $jadwalKelas[0]->ruangan }}
                            </td>
                        @endif
                    </tr>
                @empty
                    <td colspan="4">Tidak Ada Jadwal</td>
                @endforelse --}}
            </tbody>
        </table>
        {{-- <nav class="flex items-center flex-column flex-wrap md:flex-row justify-between pt-4"
            aria-label="Table navigation">
            <span
                class="text-sm font-normal text-gray-500 dark:text-gray-400 mb-4 md:mb-0 block w-full md:inline md:w-auto">Showing
                <span class="font-semibold text-gray-900 dark:text-white">1-10</span> of <span
                    class="font-semibold text-gray-900 dark:text-white">1000</span></span>
            <ul class="inline-flex -space-x-px rtl:space-x-reverse text-sm h-8">
                <li>
                    <a href="#"
                        class="flex items-center justify-center px-3 h-8 ms-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-s-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">Previous</a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">1</a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">2</a>
                </li>
                <li>
                    <a href="#" aria-current="page"
                        class="flex items-center justify-center px-3 h-8 text-blue-600 border border-gray-300 bg-blue-50 hover:bg-blue-100 hover:text-blue-700 dark:border-gray-700 dark:bg-gray-700 dark:text-white">3</a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">4</a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">5</a>
                </li>
                <li>
                    <a href="#"
                        class="flex items-center justify-center px-3 h-8 leading-tight text-gray-500 bg-white border border-gray-300 rounded-e-lg hover:bg-gray-100 hover:text-gray-700 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">Next</a>
                </li>
            </ul>
        </nav> --}}
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Panggil fungsi addBreadcrumb untuk menambahkan "Daftar Akun" ke breadcrumb
            addBreadcrumb('Home', '{{ route('dosen-dashboard') }}');
        });
    </script>
@endsection
