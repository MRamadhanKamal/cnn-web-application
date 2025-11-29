// const video = document.getElementById('camera-view')
// const width = 360
// const height = 360

// Promise.all([
//     faceapi.nets.tinyFaceDetector.loadFromUri('/assets/facetracking/models'),
//     faceapi.nets.faceLandmark68Net.loadFromUri('/assets/facetracking/models'),
//     faceapi.nets.faceRecognitionNet.loadFromUri('/assets/facetracking/models'),
//     faceapi.nets.faceExpressionNet.loadFromUri('/assets/facetracking/models')
// ]).then(startVideo)

// function startVideo() {
//     navigator.mediaDevices.getUserMedia({
//         audio: false,
//         video: {
//             width: width,
//             height: height
//         }
//     })
//     .then((stream) => {
//         video.srcObject = stream;
//         video.play();
//         detectFace()
//     })
//     .catch((err) => {
//         console.error(err);
//     });
// }

// async function detectFace() {
//     const canvas = document.getElementById('detection')
//     // const canvas = await faceapi.createCanvas(video)
//     document.body.append(canvas)
//     const displaySize = { width: width, height: height }
//     // console.log(displaySize)
//     faceapi.matchDimensions(canvas, displaySize)
//     // console.log(video.srcObject.width)

//     setInterval(async () => {
//         const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions({scoreThreshold:0.2}))
//         const resizedDetections = faceapi.resizeResults(detections, displaySize)
//         console.log(detections)
//         canvas.getContext('2d').clearRect(0, 0, width, height)
//         faceapi.draw.drawDetections(canvas, resizedDetections)
//     }, 1000)
// }

const video = document.getElementById('camera-view')
let isFaceDetectionEnabled = true;
let isLoading = false;

Promise.all([
    faceapi.nets.tinyFaceDetector.loadFromUri('/assets/facetracking/models'),
    faceapi.nets.faceLandmark68Net.loadFromUri('/assets/facetracking/models'),
    faceapi.nets.faceRecognitionNet.loadFromUri('/assets/facetracking/models'),
    faceapi.nets.faceExpressionNet.loadFromUri('/assets/facetracking/models')
]).then(startVideo)

function startVideo() {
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

video.addEventListener('play', () => {
    isFaceDetectionEnabled = true;
});

video.addEventListener('play', () => {
    const canvas = document.getElementById('output')
    document.body.append(canvas)

    const displaySize = { width: video.width, height: video.height }
    faceapi.matchDimensions(canvas, displaySize)

    canvas.style.position = 'relative'; // Set to relative to position canvas within the .video container
    canvas.style.top = `-450px`;
    canvas.style.right = `-290px`;

    setInterval(async () => {
        if (isFaceDetectionEnabled) {
            const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions({ scoreThreshold: 0.12 }))
            const resizedDetections = faceapi.resizeResults(detections, displaySize)
            canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height)
            faceapi.draw.drawDetections(canvas, resizedDetections)


            if (resizedDetections.length > 0.9) {
                // TODO: Pause video ketika ada wajah terdeteksi
                await capturePhoto(video);
                isFaceDetectionEnabled = false;
                video.pause();

                showLoadingMessage();
                console.log("berhasil tangkap gambar");

                isFaceDetectionEnabled = true;
            }

        }

    }, 5000)
})

async function capturePhoto(videoElement) {
    const canvas = document.createElement('canvas');
    canvas.width = videoElement.videoWidth;
    canvas.height = videoElement.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(videoElement, 0, 0, canvas.width, canvas.height);

    canvas.toBlob(async (blob) => {
        sendPhoto(blob)
    });
}

function sendPhoto(face) {
    const predictEndpoint = 'http://127.0.0.1:8001/api/v1/predict';
    const formData = new FormData();

    formData.append('file', face);

    $.ajax({
        type: "POST",
        data: formData,
        url: predictEndpoint,
        async: true,
        processData: false,
        contentType: false,
        enctype: 'multipart/form-data',
        dataType: 'json',

        success: function (result) {
            //TODO: Buat ajax untuk mengirimkan response dari web service ke api laravel untuk save kehadiran
            $('#npm-result').show();
            $('#npm-result').html(result.prediction);
            var id_pertemuan = window.location.href.split('/')
            id_pertemuan = id_pertemuan[id_pertemuan.length - 2]
            $.ajax({
                type: "POST",
                data: result,
                url: "http://127.0.0.1:8000/api/predict/"+id_pertemuan,
                enctype: 'multipart/form-data',
                dataType: 'json',
                success: function (response) {
                    $('#respon-message').show();
                    $('#respon-message').html(response.message);
                    hideLoadingMessage();
                    video.play();
                },
                error: function (error) {
                    console.error(
                        "Gagal menyimpan data ke Laravel:",
                        error);
                    hideLoadingMessage();
                    video.play();
                }
            });

        },
        error: function (result) {
            const message =
                `Error!\nStatus: ${result.status}\n Message: ${result.statusText}\nResponse: ${result.responseText}`
            console.log(result);
            alert(message)
        },
    });

}

function showLoadingMessage() {
    isLoading = true;
    const loadingPopup = document.getElementById('loading');
    loadingPopup.style.display = 'block';
    loadingPopup.textContent = 'Sedang memproses wajah...';
    loadingPopup.style.position = 'absolute';
    loadingPopup.style.top = '50%';
    loadingPopup.style.left = '50%';
    loadingPopup.style.transform = 'translate(-50%, -50%)';
    loadingPopup.style.background = 'rgba(0, 0, 0, 0.7)';
    loadingPopup.style.color = 'white';
    loadingPopup.style.padding = '10px 20px';
    loadingPopup.style.borderRadius = '5px';
    loadingPopup.style.zIndex = '9999';
    document.body.appendChild(loadingPopup);
}

function hideLoadingMessage() {
    isLoading = false;
    const loadingPopup = document.getElementById('loading');
    if (loadingPopup) {
        loadingPopup.style.display = 'none'; // Menyembunyikan popup loading
    }
}
