@props([
    'title_page' => '',
])

<nav class="bg-white border-gray-200 dark:bg-gray-900">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <!-- Logo atau judul aplikasi -->
        <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
            <span class="self-center text-2xl font-semibold whitespace-nowrap dark:text-white font-poppins">{{ $title_page }}</span>
        </a>

        <!-- Breadcrumb di bagian kanan navbar -->
        <div class="flex items-center space-x-1" id="breadcrumbContainer">
            <!-- Breadcrumb akan ditambahkan secara dinamis di sini menggunakan JavaScript -->
        </div>
    </div>
</nav>

<script>
    // Fungsi untuk menambahkan breadcrumb secara dinamis
    function addBreadcrumb(label, url) {
        const breadcrumbContainer = document.getElementById('breadcrumbContainer');

        const breadcrumbItem = document.createElement('a');
        breadcrumbItem.classList.add('text-sm', 'text-gray-500');
        breadcrumbItem.textContent = label;
        breadcrumbItem.href = url;

        const separator = document.createElement('span');
        separator.classList.add('text-sm', 'text-gray-500');
        separator.textContent = ' > ';

        breadcrumbContainer.appendChild(breadcrumbItem);
        breadcrumbContainer.appendChild(separator);
    }

</script>
