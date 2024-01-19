@extends('layout.dashboard-dosen-layout')

@section('main')
    <div class="video-wrapper">
        <video id="camera-view" width="360" height="360" autoplay></video>
        <canvas id="output" width="360" height="360"></canvas>
        <img id="result">
    </div>

    <div id="loading"></div>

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
@endsection
