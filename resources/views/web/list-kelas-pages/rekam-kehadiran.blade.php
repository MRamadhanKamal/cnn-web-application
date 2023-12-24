@extends('layout.dashboard-dosen-layout')

@section('main')
    <div class="video-wrapper">
        <video id="camera-view" width="360" height="360" autoplay></video>
        <canvas id="output" width="360" height="360"></canvas>
        <img id="result">
    </div>
    <button id="capture"
        class="bottom-5 left-5 active:outline-none text-white bg-blue-700 hover:bg-blue-800 active:ring-4 active:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 dark:active:ring-blue-800">Take</button>

    <style>
        .video-wrapper {
            position: relative;
            width: 360px;
            height: 360px;
        }

        video,
        canvas,
        img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
    </style>

    <script>
        const [camera_view, output, capture, result] = [
            document.getElementById('camera-view'),
            document.getElementById('output'),
            document.getElementById('capture'),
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

            const predictEndpoint = 'http://127.0.0.1:8000/api/predict';


            // fetch(predictEndpoint, {
            //         method: 'POST',
            //         body: imageData,
            //         headers: {
            //             'Content-Type': 'image/png'
            //         }
            //     })
            //     .then(response => {
            //         if (!response.ok) {
            //             throw new Error('Network response was not ok');
            //         }
            //         return response.json();
            //     })
            //     .then(data => {
            //         console.log('Response from /predict:', data);
            //     })
            //     .catch(error => {
            //         console.error('There has been a problem with your fetch operation:', error);
            //     });

            output.toBlob(async (blob) => {
                const formData = new FormData();
                console.log(blob.arrayBuffer());
                formData.append('file', blob);

                // Set the captured image data as the value of the hidden input
                // formData.append('fileDataUrl', output.toDataURL('image/jpeg'));

                console.log(formData);
                const text = await $.ajax({
                    type: "POST",
                    data: formData,
                    url: predictEndpoint,
                    async: true,
                    processData: false,
                    contentType: false,
                    enctype: 'multipart/form-data',
                    dataType: 'json',
                    success: function(result) {
                        const message =
                            `Success!\nStatus: ${result.status}\n Message: ${result.statusText}\nResponse: ${result.responseText}`
                        alert(message)
                    },
                    error: function(result) {
                        const message =
                            `Error!\nStatus: ${result.status}\n Message: ${result.statusText}\nResponse: ${result.responseText}`
                        console.log(result);
                        alert(message)
                    },
                });

                console.log(text);
            });
        });
    </script>
@endsection
