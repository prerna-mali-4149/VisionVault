<!DOCTYPE html>
<html>
<head>

    <title>VisionVault AI Eye Checker</title>

    <!-- TensorFlow -->

    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>

    <!-- COCO SSD MODEL -->

    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/coco-ssd"></script>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{

            background:#041330;

            color:white;

            text-align:center;

            padding:40px;
        }

        h1{

            font-size:55px;

            color:#38bdf8;

            margin-bottom:40px;
        }

        video{

            width:700px;

            max-width:95%;

            border:5px solid #38bdf8;

            border-radius:20px;

            background:black;
        }

        button{

            margin-top:30px;

            padding:18px 40px;

            border:none;

            background:#38bdf8;

            color:white;

            font-size:22px;

            border-radius:15px;

            cursor:pointer;
        }

        button:hover{

            background:#0ea5e9;
        }

        #result{

            margin-top:40px;

            font-size:30px;

            color:#22c55e;

            font-weight:bold;
        }

    </style>

</head>

<body>

<h1>VisionVault AI Eye Checker</h1>

<!-- VIDEO -->

<video
    id="webcam"
    autoplay
    muted
    playsinline>
</video>

<br>

<!-- BUTTON -->

<button id="detectBtn">

    Start Detection

</button>

<!-- RESULT -->

<div id="result">

    Loading Camera...

</div>

<script>

const video = document.getElementById("webcam");

const result = document.getElementById("result");

const button = document.getElementById("detectBtn");

let model;


// START CAMERA

async function startCamera(){

    try{

        const stream = await navigator.mediaDevices.getUserMedia({

            video:true

        });

        video.srcObject = stream;

        video.onloadedmetadata = () => {

            video.play();

            result.innerHTML =
            "Camera Ready";
        };

    }

    catch(error){

        console.log(error);

        result.innerHTML =
        "Camera Access Denied";
    }
}


// LOAD MODEL

async function loadAI(){

    result.innerHTML =
    "Loading AI Model...";

    model = await cocoSsd.load();

    result.innerHTML =
    "AI Model Loaded Successfully";
}


// START EVERYTHING

async function init(){

    await startCamera();

    await loadAI();
}

init();


// DETECTION BUTTON

button.addEventListener("click", async () => {

    result.innerHTML =
    "Detecting Objects...";

    detectFrame();
});


// DETECT FRAME

async function detectFrame(){

    const predictions = await model.detect(video);

    console.log(predictions);

    if(predictions.length > 0){

        result.innerHTML =

        "Object Detected: " +
        predictions[0].class;

    }

    else{

        result.innerHTML =
        "No Object Found";
    }

    requestAnimationFrame(detectFrame);
}

</script>

</body>
</html>