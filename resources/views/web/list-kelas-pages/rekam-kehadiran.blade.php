@extends('layout.dashboard-dosen-layout')

@section('main')
    <div class="video-wrapper">
        <video id="camera-view" width="360" height="360" autoplay></video>
        <canvas id="output" width="360" height="360"></canvas>
        <img id="result">
    </div>
    <div id="npm-result" class="hidden"></div>
    <div id="respon-message" class="hidden"></div>
    <div id="loading"></div>
    @push('script')
        <script defer src="{{ asset('assets/facetracking/face-api.min.js') }}"></script>
        <script defer src="{{ asset('assets/facetracking/script.js') }}"></script>

        <div class="flex justify-end space-x-3 mt-5">
            <button id="toggle-camera"
                class="active:outline-none text-white bg-blue-500 hover:bg-blue-600 active:ring-4 active:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
                Toggle Kamera
            </button>
            <a href="{{ route('dosen-kelas.pertemuan.edit', ['dosen_kela' => $kelas->id, 'pertemuan' => $pertemuan->id]) }}"
                class="active:outline-none text-gray-500 bg-gray-100 hover:bg-gray-200 active:ring-4 active:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-600 dark:hover:bg-gray-700 dark:active:ring-gray-800">
                Kembali
            </a>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toggleCameraButton = document.getElementById('toggle-camera');
                let isCameraActive = true;

                toggleCameraButton.addEventListener('click', function() {
                    isCameraActive = !isCameraActive;

                    if (isCameraActive) {
                        startVideo(); // Fungsi untuk mengaktifkan kamera
                        toggleCameraButton.textContent = 'Matikan Kamera';
                    } else {
                        stopVideo(); // Fungsi untuk menonaktifkan kamera
                        toggleCameraButton.textContent = 'Aktifkan Kamera';
                    }
                });

                function startVideo() {
                    // Fungsi untuk mengaktifkan kamera (sama seperti pada script.js)
                    navigator.mediaDevices.getUserMedia({
                            audio: false,
                            video: {}
                        })
                        .then((stream) => {
                            video.srcObject = stream;
                        })
                        .catch((err) => {
                            console.error(err);
                        });
                }

                function stopVideo() {
                    // Fungsi untuk menonaktifkan kamera
                    const stream = video.srcObject;
                    const tracks = stream.getTracks();

                    tracks.forEach(track => track.stop());

                    video.srcObject = null;
                }
            });
        </script>
    @endpush
    <script>
        const [camera_view, output, result] = [
            document.getElementById('camera-view'),
            document.getElementById('output'),
            document.getElementById('result')
        ];

        capture.addEventListener('click', () => {
            const context = output.getContext('2d');
            const randomFileName = 'captured_image_' + Math.random().toString(36).substring(2, 8) + '.png';

            output.width = video.width;
            output.height = video.height;

            context.drawImage(camera_view, 0, 0, output.width, output.height);
            result.src = output.toDataURL();
            console.log(camera_view);

            const imageData = output.toDataURL('image/png');

            const predictEndpoint = 'http://127.0.0.1:8001/predict';

            output.toBlob(async (blob) => {
                const formData = new FormData();
                formData.append('file', blob);

                $.ajax({
                    type: "POST",
                    data: formData,
                    url: predictEndpoint,
                    async: true,
                    processData: false,
                    contentType: false,
                    enctype: 'multipart/form-data',
                    dataType: 'json',

                    success: function(result) {
                        $.ajax({
                            type: "POST",
                            data: result,
                            url: "http://127.0.0.1:8000/api/predict",
                            enctype: 'multipart/form-data',
                            dataType: 'json',
                            success: function(response) {
                                console.log("Data disimpan di Laravel:",
                                    response);
                            },
                            error: function(error) {
                                console.error(
                                    "Gagal menyimpan data ke Laravel:",
                                    error);
                            }
                        });

                    },
                    error: function(result) {
                        const message =
                            `Error!\nStatus: ${result.status}\n Message: ${result.statusText}\nResponse: ${result.responseText}`
                        console.log(result);
                        alert(message)
                    },
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Panggil fungsi addBreadcrumb untuk menambahkan "Daftar Akun" ke breadcrumb
            addBreadcrumb('Home', '{{ route('dosen-dashboard') }}');
            addBreadcrumb('Kelas', '{{ route('dosen-kelas.index') }}');
            addBreadcrumb('Detail Kelas',
                '{{ route('dosen-kelas.pertemuan.index', ['dosen_kela' => $kelas->id]) }}');
            addBreadcrumb('Ubah',
                '{{ route('dosen-kelas.pertemuan.edit', ['dosen_kela' => $kelas->id, 'pertemuan' => $pertemuan->id]) }}'
            );
            addBreadcrumb('Rekam Kehadiran', '');
        });
    </script>
@endsection
