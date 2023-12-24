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



// // video.addEventListener('play', async () => {
// //     const canvas = faceapi.createCanvas(video)
// //     document.body.append(canvas)
// //     const displaySize = { width: video.width, height: video.height }
// //     console.log(displaySize)
// //     faceapi.matchDimensions(canvas, displaySize)

// //     setInterval(() => {
// //         const detections = faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
// //         const resizedDetections = faceapi.resizeResults(detections, displaySize)

// //         canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height)
// //         faceapi.draw.drawDetections(canvas, resizedDetections)
// //         faceapi.draw.drawFaceLandmarks(canvas, resizedDetections)
// //         faceapi.draw.drawFaceExpressions(canvas, resizedDetections)
// //     }, 100)
// // })


const video = document.getElementById('camera-view')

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
    const canvas = document.getElementById('output')
    document.body.append(canvas)

    const displaySize = { width: video.width, height: video.height }
    faceapi.matchDimensions(canvas, displaySize)
    setInterval(async () => {
        const detections = await faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions()).withFaceLandmarks().withFaceExpressions()
        const resizedDetections = faceapi.resizeResults(detections, displaySize)
        canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height)
        faceapi.draw.drawDetections(canvas, resizedDetections)
        faceapi.draw.drawFaceLandmarks(canvas, resizedDetections)
        faceapi.draw.drawFaceExpressions(canvas, resizedDetections)
    }, 100)
})





// video.addEventListener('play', async () => {
//     const canvas = faceapi.createCanvas(video)
//     document.body.append(canvas)
//     const displaySize = { width: video.width, height: video.height }
//     console.log(displaySize)
//     faceapi.matchDimensions(canvas, displaySize)

//     setInterval(() => {
//         const detections = faceapi.detectAllFaces(video, new faceapi.TinyFaceDetectorOptions())
//         const resizedDetections = faceapi.resizeResults(detections, displaySize)

//         canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height)
//         faceapi.draw.drawDetections(canvas, resizedDetections)
//         faceapi.draw.drawFaceLandmarks(canvas, resizedDetections)
//         faceapi.draw.drawFaceExpressions(canvas, resizedDetections)
//     }, 100)
// })
