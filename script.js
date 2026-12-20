let dot = document.getElementById("dot");
let timerText = document.getElementById("timer");
let feedback = document.getElementById("ai-feedback");
let exerciseArea = document.getElementById("exercise-area");

let time = 0;
let interval;

let eyeTrackingOn = false;
let lastSpeakTime = 0;

// 🔊 Voice AI
function speak(text) {
    let msg = new SpeechSynthesisUtterance(text);
    msg.rate = 1;
    speechSynthesis.speak(msg);
}

/* -----------------------------
   DOT EXERCISE
----------------------------- */

function startDot(duration) {

    time = duration;
    timerText.innerText = "Time: " + time;

    clearInterval(interval);

    interval = setInterval(() => {

        time--;
        timerText.innerText = "Time: " + time;

        moveDot();

        if (time <= 0) {
            clearInterval(interval);
            timerText.innerText = "Done!";
        }

    }, 1000);
}

function moveDot() {

    let area = exerciseArea.getBoundingClientRect();

    let x = Math.random() * (area.width - 30);
    let y = Math.random() * (area.height - 30);

    dot.style.left = x + "px";
    dot.style.top = y + "px";
}

/* -----------------------------
   AI TRACKING + WARNING SYSTEM
----------------------------- */

let focusFrames = 0;
let totalFrames = 0;

function startEyeTracking() {

    feedback.innerText = "AI: Calibrating...";

    webgazer.setGazeListener(function(data) {

        if (!data || !eyeTrackingOn) return;

        let gazeX = data.x;
        let gazeY = data.y;

        let rect = dot.getBoundingClientRect();

        let dotX = rect.left + rect.width / 2;
        let dotY = rect.top + rect.height / 2;

        let distance = Math.hypot(gazeX - dotX, gazeY - dotY);

        totalFrames++;

        if (distance < 100) {
            focusFrames++;
        }

        let focusRatio = focusFrames / totalFrames;

        let now = Date.now();

        // 🔥 WARNING SYSTEM (IMPORTANT)
        if (now - lastSpeakTime > 2000) {

            if (focusRatio > 0.65) {

                feedback.innerText = "AI: Good focus 👍";
                feedback.style.color = "green";

            } 
            else if (focusRatio > 0.4) {

                feedback.innerText = "AI: Focus improving 👁️";
                feedback.style.color = "orange";

                speak("Focus on the dot");

            } 
            else {

                // 🚨 WARNING MODE
                feedback.innerText = "WARNING: You are not focusing ❗";
                feedback.style.color = "red";

                speak("Warning. You are not focusing on the dot");

            }

            lastSpeakTime = now;
        }

    }).begin();

    // UI fixes
    webgazer.showVideoPreview(true);
    webgazer.showFaceOverlay(true);
    webgazer.showPredictionPoints(true);

    eyeTrackingOn = true;

    speak("AI tracking started");
    feedback.innerText = "AI: Tracking ON 👁️";
}