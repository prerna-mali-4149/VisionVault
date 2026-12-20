const video = document.getElementById("webcam");

const result = document.getElementById("result");

let model;


// START CAMERA

async function setupCamera(){

    try{

        const stream = await navigator.mediaDevices.getUserMedia({

            video:true

        });

        video.srcObject = stream;

    }

    catch(error){

        alert("Camera Permission Denied");

        console.log(error);
    }
}

setupCamera();


// LOAD AI MODEL

async function loadModel(){

    result.innerHTML = "Loading AI Model...";

    model = await cocoSsd.load();

    result.innerHTML = "AI Model Loaded";
}

loadModel();


// GLOBAL FUNCTION

window.startDetection = async function(){

    result.innerHTML = "Detecting...";

    setInterval(async () => {

        const predictions = await model.detect(video);

        console.log(predictions);

        if(predictions.length > 0){

            result.innerHTML =

            "Human/Object Detected Successfully";

        }

        else{

            result.innerHTML =

            "No Object Detected";
        }

    },1000);
}