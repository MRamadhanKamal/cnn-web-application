@extends('layout.dashboard-admin-layout')

@section('main')
<div class="card-container mt-5 mb-5 flex flex-col gap-4 md:flex-row">
    <div class="card w-full h-80 md:w-2/5 bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
        <div class="flex flex-col items-center mt-10 pb-10">
            <span class="iconify" data-icon="iconoir:profile-circle" data-width="90"></span>
            <h5 class="mb-1 mt-6 text-xl font-medium text-gray-900 dark:text-white">{{ Auth::user()->username }}</h5>
            <span class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->nip }}</span>
            <hr class="mt-5 mb-3 border-t-2 border-gray-400 w-60 mx-auto">
            <span class="text-sm font-semibold text-gray-500 dark:text-gray-400">Role: {{ Auth::user()->role }}</span>
        </div>
    </div>

    <div class="card p-4 w-full bg-white border border-gray-200 rounded-lg shadow dark:bg-gray-800 dark:border-gray-700">
        <span class="text-2xl font-semibold">Ubah Password</span class="text-xl font-bold">
        <form>
            <div class="mb-6 mt-5">
                <label for="old-pw" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password Lama</label>
                <input type="text" id="old-pw" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
            </div>
            <div class="mb-6 mt-5">
                <label for="new-pw" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Password Baru</label>
                <input type="text" id="new-pw" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
            </div>
            <div class="mb-6 mt-5">
                <label for="confirm-pw" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Konfirmasi Password</label>
                <input type="text" id="confirm-pw" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" required>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Panggil fungsi addBreadcrumb untuk menambahkan "Daftar Akun" ke breadcrumb
        addBreadcrumb('Home', '{{ route('admin-dashboard') }}');
        addBreadcrumb('Profil', '{{ route('admin-profil') }}');
    });
</script>
@endsection
