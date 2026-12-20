<!DOCTYPE html>
<html>
<head>

    <title>Camera Test</title>

    <style>

        body{

            background:#041330;

            color:white;

            text-align:center;

            padding:50px;

            font-family:Arial;
        }

        video{

            width:700px;

            border:5px solid #38bdf8;

            border-radius:20px;
        }

    </style>

</head>

<body>

<h1>Camera Test</h1>

<video id="video" autoplay playsinline></video>

<script>

const video = document.getElementById("video");

async function startCamera(){

    try{

        const stream =
        await navigator.mediaDevices.getUserMedia({

            video:true,
            audio:false
        });

        video.srcObject = stream;

        console.log("Camera Started");

    }

    catch(error){

        console.log(error);

        alert("Camera Not Working");
    }
}

startCamera();

</script>

</body>
</html>