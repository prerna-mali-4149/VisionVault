
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Eye Monitoring | VisionVault</title>

<script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js"></script>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f6fb;
    color: #172033;
}

.container {
    max-width: 1250px;
    margin: auto;
    padding: 25px 20px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 10px;
}

.header h1 {
    color: #243b80;
    font-size: 27px;
}

.back-btn {
    background: #405de6;
    color: white;
    padding: 11px 17px;
    border-radius: 8px;
    text-decoration: none;
}

.subtitle {
    color: #667085;
    margin-bottom: 25px;
}

.dashboard {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 20px;
}

.card {
    background: white;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-bottom: 20px;
}

.card h2 {
    color: #243b80;
    font-size: 19px;
    margin-bottom: 17px;
}

.camera-box {
    position: relative;
    background: #10182b;
    border-radius: 12px;
    overflow: hidden;
    min-height: 330px;
    display: flex;
    align-items: center;
    justify-content: center;
}

#video {
    width: 100%;
    height: auto;
    display: block;
    transform: scaleX(-1);
}

#overlay {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    transform: scaleX(-1);
}

.camera-message {
    position: absolute;
    color: white;
    text-align: center;
    padding: 15px;
}

.camera-message p {
    margin-top: 8px;
    color: #cbd5e1;
    font-size: 14px;
}

.camera-status {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 13px;
    font-size: 13px;
    color: #667085;
}

.status-dot {
    display: inline-block;
    height: 9px;
    width: 9px;
    background: #9ca3af;
    border-radius: 50%;
    margin-right: 5px;
}

.status-dot.active {
    background: #16a36a;
}

.buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 18px;
}

button {
    border: none;
    padding: 12px 19px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
}

button:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.start-btn {
    background: #405de6;
    color: white;
}

.stop-btn {
    background: #e5484d;
    color: white;
}

.reset-btn {
    background: #e8edf5;
    color: #243b80;
}

.voice-btn {
    background: #e8efff;
    color: #405de6;
}

.metrics {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 13px;
}

.metric {
    padding: 17px;
    border-radius: 12px;
    background: #f4f6fc;
    border: 1px solid #e8edf5;
}

.metric p {
    font-size: 13px;
    color: #667085;
    margin-bottom: 10px;
}

.metric h3 {
    font-size: 26px;
    color: #243b80;
}

.metric small {
    color: #667085;
    font-size: 11px;
}

.status-panel {
    display: grid;
    gap: 12px;
}

.status-row {
    display: flex;
    justify-content: space-between;
    padding: 13px;
    border-radius: 9px;
    background: #f4f6fc;
    gap: 10px;
    font-size: 14px;
}

.status-value {
    font-weight: bold;
    color: #405de6;
    text-align: right;
}

.log-list {
    max-height: 220px;
    overflow-y: auto;
}

.log-item {
    padding: 11px;
    border-bottom: 1px solid #edf0f5;
    font-size: 13px;
    color: #475467;
    line-height: 1.5;
}

.log-item:last-child {
    border-bottom: none;
}

.log-time {
    color: #405de6;
    font-weight: bold;
    margin-right: 7px;
}

.notice {
    font-size: 13px;
    color: #667085;
    line-height: 1.6;
}

.alert-box {
    padding: 14px;
    border-radius: 10px;
    background: #fff7e6;
    color: #946200;
    font-size: 14px;
    margin-top: 15px;
    line-height: 1.5;
}

.alert-box.warning {
    background: #fff0f0;
    color: #b42318;
}

@media(max-width:850px) {
    .dashboard {
        grid-template-columns: 1fr;
    }
}

@media(max-width:500px) {
    .container {
        padding: 16px 12px;
    }

    .header {
        flex-direction: column;
        align-items: flex-start;
    }

    .header h1 {
        font-size: 23px;
    }

    .metrics {
        grid-template-columns: 1fr 1fr;
    }

    .metric h3 {
        font-size: 21px;
    }

    .camera-box {
        min-height: 220px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>🤖 AI Eye Monitoring</h1>
        <a href="dashboard.php" class="back-btn">← Dashboard</a>
    </div>

    <p class="subtitle">
        Real-time eye tracking, blink monitoring and visual break reminders.
    </p>

    <div class="dashboard">

        <div>

            <div class="card">
                <h2>📷 Live Camera Monitoring</h2>

                <div class="camera-box">

                    <video id="video" autoplay muted playsinline></video>
                    <canvas id="overlay"></canvas>

                    <div class="camera-message" id="cameraMessage">
                        <div style="font-size:45px;">📷</div>
                        <h3>Camera Not Started</h3>
                        <p>Click Start Monitoring to begin.</p>
                    </div>

                </div>

                <div class="camera-status">
                    <span>
                        <span class="status-dot" id="cameraDot"></span>
                        <span id="cameraStatus">Camera Offline</span>
                    </span>

                    <span id="faceStatus">Face: Not Detected</span>
                </div>

                <div class="buttons">
                    <button class="start-btn" id="startBtn">
                        ▶ Start Monitoring
                    </button>

                    <button class="stop-btn" id="stopBtn" disabled>
                        ■ Stop
                    </button>

                    <button class="reset-btn" id="resetBtn">
                        ↻ Reset
                    </button>

                    <button class="voice-btn" id="voiceBtn">
                        🔊 Voice: ON
                    </button>
                </div>

                <div class="alert-box" id="alertBox">
                    Waiting to start monitoring.
                </div>
            </div>

            <div class="card">
                <h2>📊 Live Activity Logs</h2>
                <div class="log-list" id="logs">
                    <div class="log-item">
                        Monitoring system is ready.
                    </div>
                </div>
            </div>

        </div>

        <div>

            <div class="card">
                <h2>📈 Eye Monitoring Statistics</h2>

                <div class="metrics">

                    <div class="metric">
                        <p>👁️ Total Blinks</p>
                        <h3 id="blinkCount">0</h3>
                        <small>Session total</small>
                    </div>

                    <div class="metric">
                        <p>⚡ Blink Rate</p>
                        <h3 id="blinkRate">0</h3>
                        <small>Blinks per minute</small>
                    </div>

                    <div class="metric">
                        <p>⏱️ Session Time</p>
                        <h3 id="sessionTime">00:00</h3>
                        <small>Monitoring duration</small>
                    </div>

                    <div class="metric">
                        <p>🎯 FPS</p>
                        <h3 id="fps">0</h3>
                        <small>Processing speed</small>
                    </div>

                </div>
            </div>

            <div class="card">
                <h2>👀 Eye Analysis</h2>

                <div class="status-panel">

                    <div class="status-row">
                        <span>Face Detection</span>
                        <span class="status-value" id="faceValue">Waiting</span>
                    </div>

                    <div class="status-row">
                        <span>Left Eye</span>
                        <span class="status-value" id="leftEye">Waiting</span>
                    </div>

                    <div class="status-row">
                        <span>Right Eye</span>
                        <span class="status-value" id="rightEye">Waiting</span>
                    </div>

                    <div class="status-row">
                        <span>Overall Eye Status</span>
                        <span class="status-value" id="eyeStatus">Waiting</span>
                    </div>

                    <div class="status-row">
                        <span>Eye Aspect Ratio</span>
                        <span class="status-value" id="earValue">--</span>
                    </div>

                    <div class="status-row">
                        <span>Long Closure Alert</span>
                        <span class="status-value" id="closureStatus">Inactive</span>
                    </div>

                </div>
            </div>

            <div class="card">
                <h2>💡 Monitoring Information</h2>

                <p class="notice">
                    • The system estimates blinks using eye landmarks.<br><br>
                    • A prolonged eye closure triggers a reminder.<br><br>
                    • Blink rate is calculated from the current session.<br><br>
                    • Results depend on lighting, camera quality and face position.
                </p>
            </div>

        </div>

    </div>

    <div class="card">
        <h2>⚠️ Important Health Note</h2>
        <p class="notice">
            This feature is for general wellness awareness only. It cannot
            diagnose dry eye, fatigue, sleepiness or any eye disease.
            Blink-rate values vary between people and situations.
            If you experience persistent eye discomfort or vision changes,
            consult an eye-care professional.
        </p>
    </div>

</div>

<script>
const video = document.getElementById("video");
const canvas = document.getElementById("overlay");
const ctx = canvas.getContext("2d");

const startBtn = document.getElementById("startBtn");
const stopBtn = document.getElementById("stopBtn");
const resetBtn = document.getElementById("resetBtn");
const voiceBtn = document.getElementById("voiceBtn");

let cameraStream = null;
let faceMesh = null;

let running = false;
let processing = false;
let voiceEnabled = true;

let blinkCount = 0;
let sessionStart = 0;
let elapsedBeforePause = 0;
let sessionTimer = null;

let closedStart = null;
let eyesClosed = false;
let lastBlinkTime = 0;
let lastClosureAlert = 0;
let lastLowRateAlert = 0;
let lastNoFaceLog = 0;

let frameCount = 0;
let lastFpsTime = performance.now();

let leftClosed = false;
let rightClosed = false;

let EAR_THRESHOLD = 0.20;
let EAR_OPEN_THRESHOLD = 0.23;
let LONG_CLOSURE_MS = 1500;

let lastEyeState = "Waiting";

function logActivity(message) {
    const logs = document.getElementById("logs");

    const item = document.createElement("div");
    item.className = "log-item";

    const time = new Date().toLocaleTimeString();

    const timeSpan = document.createElement("span");
    timeSpan.className = "log-time";
    timeSpan.textContent = time;

    item.appendChild(timeSpan);
    item.appendChild(document.createTextNode(message));

    logs.prepend(item);

    while (logs.children.length > 30) {
        logs.removeChild(logs.lastChild);
    }
}

function showAlert(message, type = "normal") {
    const box = document.getElementById("alertBox");

    box.textContent = message;
    box.classList.toggle("warning", type === "warning");
}

function speak(message) {
    if (!voiceEnabled || !("speechSynthesis" in window)) return;

    window.speechSynthesis.cancel();

    const speech = new SpeechSynthesisUtterance(message);
    speech.rate = 0.95;
    speech.pitch = 1;

    window.speechSynthesis.speak(speech);
}

function updateBlinkStats() {
    document.getElementById("blinkCount").textContent = blinkCount;

    const elapsed = getElapsedSeconds();

    let rate = 0;

    if (elapsed >= 10) {
        rate = Math.round(blinkCount / (elapsed / 60));
    }

    document.getElementById("blinkRate").textContent = rate;
}

function getElapsedSeconds() {
    if (!sessionStart) return elapsedBeforePause;

    return elapsedBeforePause +
        Math.floor((Date.now() - sessionStart) / 1000);
}

function updateSessionTimer() {
    const elapsed = getElapsedSeconds();

    const minutes = Math.floor(elapsed / 60);
    const seconds = elapsed % 60;

    document.getElementById("sessionTime").textContent =
        String(minutes).padStart(2, "0") + ":" +
        String(seconds).padStart(2, "0");

    updateBlinkStats();

    // Low blink-rate reminder: only after enough observation time.
    const rate = elapsed >= 60
        ? blinkCount / (elapsed / 60)
        : null;

    if (
        running &&
        rate !== null &&
        rate < 8 &&
        Date.now() - lastLowRateAlert > 60000
    ) {
        lastLowRateAlert = Date.now();

        showAlert(
            "Your blink rate is lower than the reminder threshold. Take a comfortable screen break."
        );

        logActivity("Low blink-rate reminder shown.");
        speak("Remember to take a comfortable screen break.");
    }
}

function distance(a, b) {
    const dx = a.x - b.x;
    const dy = a.y - b.y;

    return Math.sqrt(dx * dx + dy * dy);
}

function calculateEAR(landmarks, indices) {
    const p1 = landmarks[indices[0]];
    const p2 = landmarks[indices[1]];
    const p3 = landmarks[indices[2]];
    const p4 = landmarks[indices[3]];
    const p5 = landmarks[indices[4]];
    const p6 = landmarks[indices[5]];

    const vertical1 = distance(p2, p6);
    const vertical2 = distance(p3, p5);
    const horizontal = distance(p1, p4);

    if (horizontal === 0) return 0;

    return (vertical1 + vertical2) / (2 * horizontal);
}

function updateFPS() {
    frameCount++;

    const now = performance.now();

    if (now - lastFpsTime >= 1000) {
        document.getElementById("fps").textContent = frameCount;

        frameCount = 0;
        lastFpsTime = now;
    }
}

function drawEyePoints(landmarks) {
    const width = video.videoWidth;
    const height = video.videoHeight;

    canvas.width = width;
    canvas.height = height;

    ctx.clearRect(0, 0, width, height);

    const eyeIndices = [
        33, 160, 158, 133, 153, 144,
        362, 385, 387, 263, 373, 380
    ];

    ctx.fillStyle = "#38e8c3";

    eyeIndices.forEach(index => {
        const point = landmarks[index];

        ctx.beginPath();
        ctx.arc(point.x * width, point.y * height, 3, 0, Math.PI * 2);
        ctx.fill();
    });
}

function updateEyeStatus(leftEAR, rightEAR) {
    const leftIsClosed = leftEAR < EAR_THRESHOLD;
    const rightIsClosed = rightEAR < EAR_THRESHOLD;

    leftClosed = leftIsClosed;
    rightClosed = rightIsClosed;

    document.getElementById("leftEye").textContent =
        leftIsClosed ? "Closed" : "Open";

    document.getElementById("rightEye").textContent =
        rightIsClosed ? "Closed" : "Open";

    const averageEAR = (leftEAR + rightEAR) / 2;

    document.getElementById("earValue").textContent =
        averageEAR.toFixed(3);

    const bothClosed = leftIsClosed && rightIsClosed;
    const bothOpen = leftEAR > EAR_OPEN_THRESHOLD &&
                     rightEAR > EAR_OPEN_THRESHOLD;

    const now = Date.now();

    if (bothClosed) {
        document.getElementById("eyeStatus").textContent = "Closed";

        if (!eyesClosed) {
            eyesClosed = true;
            closedStart = now;
        }

        const closureDuration = now - closedStart;

        if (
            closureDuration >= LONG_CLOSURE_MS &&
            now - lastClosureAlert > 5000
        ) {
            lastClosureAlert = now;

            document.getElementById("closureStatus").textContent =
                "Alert Triggered";

            showAlert(
                "Your eyes appear to have remained closed. Please check your comfort.",
                "warning"
            );

            logActivity("Prolonged eye-closure reminder triggered.");
            speak("Your eyes appear to be closed. Please take a moment and check your comfort.");
        }
    }

    else if (bothOpen) {
        document.getElementById("eyeStatus").textContent = "Open";

        document.getElementById("closureStatus").textContent = "Inactive";

        if (eyesClosed && closedStart !== null) {
            const duration = now - closedStart;

            if (duration < 1000 && duration > 50) {
                blinkCount++;

                lastBlinkTime = now;

                updateBlinkStats();
                logActivity("Blink detected. Total blinks: " + blinkCount);
            }
        }

        eyesClosed = false;
        closedStart = null;
    }

    else {
        document.getElementById("eyeStatus").textContent =
            "Partially Closed";
    }

    if (lastEyeState !== document.getElementById("eyeStatus").textContent) {
        lastEyeState = document.getElementById("eyeStatus").textContent;
    }
}

function handleNoFace() {
    document.getElementById("faceStatus").textContent =
        "Face: Not Detected";

    document.getElementById("faceValue").textContent = "Not Detected";

    document.getElementById("leftEye").textContent = "Waiting";
    document.getElementById("rightEye").textContent = "Waiting";
    document.getElementById("eyeStatus").textContent = "Waiting";
    document.getElementById("earValue").textContent = "--";

    document.getElementById("closureStatus").textContent = "Inactive";

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    eyesClosed = false;
    closedStart = null;

    if (Date.now() - lastNoFaceLog > 5000) {
        lastNoFaceLog = Date.now();

        logActivity("Face not detected. Adjust your position or lighting.");
        showAlert("Face not detected. Please face the camera clearly.");
    }
}

async function onResults(results) {
    if (!running) return;

    updateFPS();

    if (
        !results.multiFaceLandmarks ||
        results.multiFaceLandmarks.length === 0
    ) {
        handleNoFace();
        return;
    }

    const landmarks = results.multiFaceLandmarks[0];

    document.getElementById("faceStatus").textContent =
        "Face: Detected";

    document.getElementById("faceValue").textContent = "Detected";

    drawEyePoints(landmarks);

    const leftEAR = calculateEAR(
        landmarks,
        [33, 160, 158, 133, 153, 144]
    );

    const rightEAR = calculateEAR(
        landmarks,
        [362, 385, 387, 263, 373, 380]
    );

    updateEyeStatus(leftEAR, rightEAR);
}

async function processCamera() {
    if (!running || !faceMesh || processing) return;

    if (video.readyState >= 2) {
        processing = true;

        try {
            await faceMesh.send({image: video});
        } catch (error) {
            console.error("Face processing error:", error);
        } finally {
            processing = false;
        }
    }

    if (running) {
        requestAnimationFrame(processCamera);
    }
}

async function startMonitoring() {
    if (running) return;

    try {
        showAlert("Requesting camera permission...");

        cameraStream = await navigator.mediaDevices.getUserMedia({
            video: {
                facingMode: "user",
                width: {ideal: 640},
                height: {ideal: 480}
            },
            audio: false
        });

        video.srcObject = cameraStream;

        await video.play();

        if (!window.FaceMesh) {
            throw new Error("MediaPipe Face Mesh could not load. Check your internet connection.");
        }

        faceMesh = new FaceMesh({
            locateFile: file =>
                "https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/" + file
        });

        faceMesh.setOptions({
            maxNumFaces: 1,
            refineLandmarks: true,
            minDetectionConfidence: 0.5,
            minTrackingConfidence: 0.5
        });

        faceMesh.onResults(onResults);

        running = true;

        sessionStart = Date.now();
        elapsedBeforePause = 0;

        blinkCount = 0;
        eyesClosed = false;
        closedStart = null;

        lastClosureAlert = 0;
        lastLowRateAlert = 0;

        document.getElementById("blinkCount").textContent = "0";
        document.getElementById("blinkRate").textContent = "0";
        document.getElementById("sessionTime").textContent = "00:00";
        document.getElementById("fps").textContent = "0";

        document.getElementById("cameraStatus").textContent = "Camera Online";
        document.getElementById("cameraDot").classList.add("active");

        document.getElementById("cameraMessage").style.display = "none";

        startBtn.disabled = true;
        stopBtn.disabled = false;

        showAlert("AI monitoring started. Keep your face visible to the camera.");
        logActivity("Camera started. AI eye monitoring is active.");

        speak("AI eye monitoring started.");

        sessionTimer = setInterval(updateSessionTimer, 1000);

        processCamera();

    } catch (error) {
        console.error(error);

        stopCamera();

        showAlert(
            "Unable to start camera or AI model. Allow camera permission and check your internet connection.",
            "warning"
        );

        logActivity("Error: " + error.message);

        alert("Camera / AI Error: " + error.message);
    }
}

function stopCamera() {
    running = false;
    processing = false;

    if (sessionTimer) {
        clearInterval(sessionTimer);
        sessionTimer = null;
    }

    if (cameraStream) {
        cameraStream.getTracks().forEach(track => track.stop());
        cameraStream = null;
    }

    video.srcObject = null;

    if (faceMesh) {
        faceMesh.close();
        faceMesh = null;
    }

    ctx.clearRect(0, 0, canvas.width, canvas.height);

    document.getElementById("cameraStatus").textContent = "Camera Offline";
    document.getElementById("cameraDot").classList.remove("active");

    document.getElementById("cameraMessage").style.display = "block";

    startBtn.disabled = false;
    stopBtn.disabled = true;

    document.getElementById("faceStatus").textContent = "Face: Not Detected";
    document.getElementById("faceValue").textContent = "Waiting";

    window.speechSynthesis?.cancel();
}

function stopMonitoring() {
    if (!running) return;

    elapsedBeforePause += Math.floor(
        (Date.now() - sessionStart) / 1000
    );

    stopCamera();

    showAlert("Monitoring stopped. Your session statistics are displayed.");
    logActivity("Monitoring stopped.");

    speak("Monitoring stopped.");
}

function resetMonitoring() {
    stopCamera();

    blinkCount = 0;
    elapsedBeforePause = 0;
    sessionStart = 0;

    eyesClosed = false;
    closedStart = null;

    document.getElementById("blinkCount").textContent = "0";
    document.getElementById("blinkRate").textContent = "0";
    document.getElementById("sessionTime").textContent = "00:00";
    document.getElementById("fps").textContent = "0";

    document.getElementById("leftEye").textContent = "Waiting";
    document.getElementById("rightEye").textContent = "Waiting";
    document.getElementById("eyeStatus").textContent = "Waiting";
    document.getElementById("earValue").textContent = "--";
    document.getElementById("closureStatus").textContent = "Inactive";

    document.getElementById("logs").innerHTML =
        '<div class="log-item">Monitoring system reset.</div>';

    showAlert("Ready to start a new monitoring session.");

    logActivity("All monitoring statistics reset.");
}

voiceBtn.addEventListener("click", () => {
    voiceEnabled = !voiceEnabled;

    voiceBtn.textContent = voiceEnabled
        ? "🔊 Voice: ON"
        : "🔇 Voice: OFF";

    if (!voiceEnabled) {
        window.speechSynthesis?.cancel();
    }

    logActivity("Voice alerts " + (voiceEnabled ? "enabled." : "disabled."));
});

startBtn.addEventListener("click", startMonitoring);
stopBtn.addEventListener("click", stopMonitoring);
resetBtn.addEventListener("click", resetMonitoring);

window.addEventListener("beforeunload", () => {
    if (cameraStream) {
        cameraStream.getTracks().forEach(track => track.stop());
    }

    window.speechSynthesis?.cancel();
});
</script>

</body>
</html>
