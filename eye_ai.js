const videoElement = document.getElementById("video");

const statusText = document.getElementById("status");

const blinkText = document.getElementById("blinkCount");

const eyeState = document.getElementById("eyeState");

const fatigueText = document.getElementById("fatigue");


let blinkCount = 0;

let closedFrames = 0;

let totalFrames = 0;


// START CAMERA

async function startCamera(){

    try{

        const stream = await navigator.mediaDevices.getUserMedia({

            video:{
                width:640,
                height:480
            },
            audio:false
        });

        videoElement.srcObject = stream;

        await videoElement.play();

        statusText.innerHTML =
        "Camera Started";

        initializeAI();

    }

    catch(error){

        console.log(error);

        statusText.innerHTML =
        "Camera Permission Denied";
    }
}


// INITIALIZE AI

function initializeAI(){

    const faceMesh = new FaceMesh({

        locateFile:(file) => {

            return `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`;
        }
    });


    faceMesh.setOptions({

        maxNumFaces:1,

        refineLandmarks:true,

        minDetectionConfidence:0.5,

        minTrackingConfidence:0.5
    });


    faceMesh.onResults((results) => {

        totalFrames++;

        if(results.multiFaceLandmarks &&
           results.multiFaceLandmarks.length > 0){

            const landmarks =
            results.multiFaceLandmarks[0];

            // LEFT EYE

            const topEye = landmarks[159];

            const bottomEye = landmarks[145];

            const eyeDistance =
            Math.abs(topEye.y - bottomEye.y);

            console.log("Eye:", eyeDistance);

            // EYE CLOSED

            if(eyeDistance < 0.01){

                closedFrames++;

                eyeState.innerHTML = "Closed";
            }

            else{

                eyeState.innerHTML = "Open";
            }

            // BLINK COUNT

            if(closedFrames > 2){

                blinkCount++;

                blinkText.innerHTML = blinkCount;

                closedFrames = 0;
            }

            // DRY EYE DETECTION

            if(blinkCount < 5 &&
               totalFrames > 500){

                statusText.innerHTML =
                "Possible Dry Eye Detected";

                fatigueText.innerHTML =
                "High";
            }

            else{

                statusText.innerHTML =
                "Eyes Look Normal";

                fatigueText.innerHTML =
                "Low";
            }
        }

        else{

            statusText.innerHTML =
            "Face Not Detected";
        }
    });


    // CAMERA

    const camera = new Camera(videoElement, {

        onFrame: async () => {

            await faceMesh.send({

                image: videoElement
            });
        },

        width:640,

        height:480
    });

    camera.start();
}


// START EVERYTHING

startCamera();