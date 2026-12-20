
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eye Exercise | VisionVault</title>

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
    min-height: 100vh;
    transition: background 0.4s;
}

.container {
    max-width: 1100px;
    margin: auto;
    padding: 30px 20px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    gap: 15px;
}

.header h1 {
    font-size: 28px;
    color: #243b80;
}

.back-btn {
    text-decoration: none;
    color: white;
    background: #405de6;
    padding: 11px 18px;
    border-radius: 8px;
}

.subtitle {
    color: #667085;
    margin-bottom: 25px;
}

.settings {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}

.settings h2 {
    margin-bottom: 18px;
    color: #243b80;
}

.exercise-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.exercise-option {
    border: 2px solid #e1e7f0;
    border-radius: 12px;
    padding: 18px;
    cursor: pointer;
    text-align: center;
    transition: 0.2s;
}

.exercise-option:hover {
    border-color: #405de6;
    transform: translateY(-2px);
}

.exercise-option.active {
    border-color: #405de6;
    background: #eef1ff;
}

.exercise-option .emoji {
    font-size: 32px;
    margin-bottom: 10px;
}

.exercise-option h3 {
    margin-bottom: 7px;
    font-size: 16px;
}

.exercise-option p {
    color: #667085;
    font-size: 13px;
}

.controls {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.control-group label {
    display: block;
    font-weight: bold;
    margin-bottom: 9px;
}

.control-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #ccd4e0;
    border-radius: 8px;
    background: white;
    font-size: 15px;
}

.action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 22px;
}

button {
    border: none;
    padding: 12px 22px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
    transition: 0.2s;
}

button:disabled {
    opacity: 0.45;
    cursor: not-allowed;
}

.start-btn {
    background: #405de6;
    color: white;
}

.pause-btn {
    background: #f59e0b;
    color: white;
}

.resume-btn {
    background: #16a36a;
    color: white;
}

.reset-btn {
    background: #e5484d;
    color: white;
}

.exercise-area {
    display: none;
    background: #10182b;
    color: white;
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    min-height: 470px;
    position: relative;
    overflow: hidden;
}

.exercise-area h2 {
    margin-bottom: 10px;
}

.guide {
    color: #cbd5e1;
    margin-bottom: 20px;
}

.stage {
    height: 260px;
    position: relative;
    border: 1px solid #33415e;
    border-radius: 15px;
    background: #17243d;
    overflow: hidden;
}

.dot {
    width: 24px;
    height: 24px;
    background: #38e8c3;
    border-radius: 50%;
    position: absolute;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    box-shadow: 0 0 20px #38e8c3;
    display: none;
}

.status {
    margin-top: 18px;
    font-size: 16px;
    color: #a7f3d0;
}

.timer {
    font-size: 32px;
    font-weight: bold;
    margin-top: 12px;
}

.progress-track {
    height: 9px;
    background: #33415e;
    border-radius: 20px;
    margin-top: 18px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    width: 0%;
    background: #38e8c3;
    transition: width 0.2s linear;
}

.completion {
    display: none;
    margin-top: 18px;
    padding: 15px;
    background: #153e35;
    border-radius: 10px;
    color: #a7f3d0;
}

.focus-mode {
    background: #080e1c;
}

.focus-mode .container {
    max-width: 100%;
    padding: 18px;
}

.focus-mode .header,
.focus-mode .subtitle,
.focus-mode .settings {
    display: none;
}

.focus-mode .exercise-area {
    display: block;
    min-height: calc(100vh - 36px);
}

.focus-mode .stage {
    height: min(55vh, 430px);
}

.exit-focus {
    display: none;
    background: #334155;
    color: white;
    margin-top: 15px;
}

.focus-mode .exit-focus {
    display: inline-block;
}

.notice {
    margin-top: 20px;
    color: #667085;
    font-size: 13px;
    line-height: 1.6;
}

@media(max-width:600px) {
    .header {
        align-items: flex-start;
        flex-direction: column;
    }

    .container {
        padding: 18px 12px;
    }

    .exercise-area {
        padding: 18px 12px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>👁️ VisionVault Eye Exercise</h1>
        <a href="dashboard.php" class="back-btn">← Dashboard</a>
    </div>

    <p class="subtitle">
        Take a short break and follow the moving dot comfortably.
    </p>

    <section class="settings" id="settingsPanel">

        <h2>Exercise Settings</h2>

        <div class="exercise-options">

            <div class="exercise-option active" data-exercise="horizontal">
                <div class="emoji">↔️</div>
                <h3>Horizontal Movement</h3>
                <p>Follow the dot left and right.</p>
            </div>

            <div class="exercise-option" data-exercise="vertical">
                <div class="emoji">↕️</div>
                <h3>Vertical Movement</h3>
                <p>Follow the dot up and down.</p>
            </div>

            <div class="exercise-option" data-exercise="circle">
                <div class="emoji">🔄</div>
                <h3>Circular Movement</h3>
                <p>Follow the dot in a circle.</p>
            </div>

            <div class="exercise-option" data-exercise="figure8">
                <div class="emoji">∞</div>
                <h3>Figure Eight</h3>
                <p>Follow the dot in a figure-eight pattern.</p>
            </div>

        </div>

        <div class="controls">

            <div class="control-group">
                <label for="durationSelect">Exercise Duration</label>
                <select id="durationSelect">
                    <option value="1">1 Minute</option>
                    <option value="2">2 Minutes</option>
                    <option value="3" selected>3 Minutes</option>
                    <option value="5">5 Minutes</option>
                </select>
            </div>

            <div class="control-group">
                <label for="speedSelect">Movement Speed</label>
                <select id="speedSelect">
                    <option value="slow">Slow</option>
                    <option value="normal" selected>Normal</option>
                </select>
            </div>

        </div>

        <div class="action-buttons">
            <button class="start-btn" id="startBtn">▶ Start Exercise</button>
            <button class="pause-btn" id="pauseBtn" disabled>Ⅱ Pause</button>
            <button class="resume-btn" id="resumeBtn" disabled>▶ Resume</button>
            <button class="reset-btn" id="resetBtn">↻ Reset</button>
        </div>

        <p class="notice">
            Note: This activity is intended as a gentle visual break.
            Stop if you experience discomfort, dizziness, or eye strain.
            It is not a treatment for eye conditions.
        </p>

    </section>

    <section class="exercise-area" id="exerciseArea">

        <h2 id="exerciseTitle">Horizontal Movement</h2>

        <p class="guide" id="guideText">
            Follow the moving dot with your eyes. Keep your head comfortable and still.
        </p>

        <div class="stage" id="stage">
            <div class="dot" id="dot"></div>
        </div>

        <div class="status" id="statusDisplay">Ready</div>

        <div class="timer" id="timerDisplay">03:00</div>

        <div class="progress-track">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <div class="completion" id="completion">
            🎉 Exercise completed! Great job. Take a comfortable break.
        </div>

        <button class="exit-focus" id="exitFocusBtn">
            Exit Focus Mode
        </button>

    </section>

</div>

<script>
const exercises = {
    horizontal: {
        title: "Horizontal Movement",
        guide: "Follow the dot slowly from left to right."
    },
    vertical: {
        title: "Vertical Movement",
        guide: "Follow the dot slowly from top to bottom."
    },
    circle: {
        title: "Circular Movement",
        guide: "Follow the dot as it moves in a circle."
    },
    figure8: {
        title: "Figure Eight",
        guide: "Follow the dot as it moves in a gentle figure-eight."
    }
};

const body = document.body;
const options = document.querySelectorAll(".exercise-option");

const durationSelect = document.getElementById("durationSelect");
const speedSelect = document.getElementById("speedSelect");

const startBtn = document.getElementById("startBtn");
const pauseBtn = document.getElementById("pauseBtn");
const resumeBtn = document.getElementById("resumeBtn");
const resetBtn = document.getElementById("resetBtn");
const exitFocusBtn = document.getElementById("exitFocusBtn");

const exerciseTitle = document.getElementById("exerciseTitle");
const guideText = document.getElementById("guideText");
const statusDisplay = document.getElementById("statusDisplay");
const timerDisplay = document.getElementById("timerDisplay");
const progressBar = document.getElementById("progressBar");
const completion = document.getElementById("completion");

const stage = document.getElementById("stage");
const dot = document.getElementById("dot");

let selectedExercise = "horizontal";

let running = false;
let paused = false;
let completed = false;

let totalDuration = 180;
let remainingTime = 180;
let elapsedTime = 0;

let animationFrame = null;
let timerInterval = null;

let startTime = 0;
let pausedElapsed = 0;
let animationElapsed = 0;

let speed = 0.0025;

options.forEach(option => {
    option.addEventListener("click", () => {
        if (running || paused) return;

        options.forEach(item => item.classList.remove("active"));
        option.classList.add("active");

        selectedExercise = option.dataset.exercise;

        exerciseTitle.textContent = exercises[selectedExercise].title;
        guideText.textContent = exercises[selectedExercise].guide;
    });
});

function formatTime(seconds) {
    const mins = Math.floor(seconds / 60);
    const secs = seconds % 60;

    return String(mins).padStart(2, "0") + ":" +
           String(secs).padStart(2, "0");
}

function updateDisplay() {
    timerDisplay.textContent = formatTime(remainingTime);

    const progress = totalDuration > 0
        ? (elapsedTime / totalDuration) * 100
        : 0;

    progressBar.style.width = Math.min(progress, 100) + "%";
}

function speak(message) {
    if (!("speechSynthesis" in window)) return;

    window.speechSynthesis.cancel();

    const speech = new SpeechSynthesisUtterance(message);
    speech.rate = 0.9;
    speech.pitch = 1;

    window.speechSynthesis.speak(speech);
}

function startExercise() {
    if (running || paused || completed) return;

    totalDuration = parseInt(durationSelect.value, 10) * 60;
    remainingTime = totalDuration;
    elapsedTime = 0;
    pausedElapsed = 0;
    animationElapsed = 0;

    speed = speedSelect.value === "slow" ? 0.0015 : 0.0025;

    exerciseTitle.textContent = exercises[selectedExercise].title;
    guideText.textContent = exercises[selectedExercise].guide;

    completion.style.display = "none";
    statusDisplay.textContent = "Starting...";
    dot.style.display = "block";

    updateDisplay();

    // Focus mode starts only after clicking Start Exercise.
    body.classList.add("focus-mode");

    requestAnimationFrame(() => {
        requestAnimationFrame(() => {
            running = true;
            paused = false;
            completed = false;

            startTime = Date.now();

            statusDisplay.textContent = "Running";
            startBtn.disabled = true;
            pauseBtn.disabled = false;
            resumeBtn.disabled = true;

            durationSelect.disabled = true;
            speedSelect.disabled = true;

            options.forEach(option => {
                option.style.pointerEvents = "none";
            });

            speak("Your exercise is starting. Follow the moving dot with your eyes.");

            animationFrame = requestAnimationFrame(animateDot);

            timerInterval = setInterval(updateTimer, 200);
        });
    });
}

function updateTimer() {
    if (!running) return;

    elapsedTime = Math.floor((Date.now() - startTime) / 1000);
    remainingTime = Math.max(0, totalDuration - elapsedTime);

    updateDisplay();

    if (remainingTime <= 0) {
        completeExercise();
    }
}

function animateDot(timestamp) {
    if (!running) return;

    const width = stage.clientWidth;
    const height = stage.clientHeight;

    const time = timestamp * speed;
    let x = width / 2;
    let y = height / 2;

    const rangeX = width * 0.40;
    const rangeY = height * 0.35;

    if (selectedExercise === "horizontal") {
        x = width / 2 + Math.sin(time) * rangeX;
    }

    else if (selectedExercise === "vertical") {
        y = height / 2 + Math.sin(time) * rangeY;
    }

    else if (selectedExercise === "circle") {
        x = width / 2 + Math.cos(time) * rangeX * 0.75;
        y = height / 2 + Math.sin(time) * rangeY;
    }

    else if (selectedExercise === "figure8") {
        x = width / 2 + Math.sin(time) * rangeX;
        y = height / 2 + Math.sin(time * 2) * rangeY * 0.65;
    }

    dot.style.left = x + "px";
    dot.style.top = y + "px";

    animationFrame = requestAnimationFrame(animateDot);
}

function pauseExercise() {
    if (!running) return;

    running = false;
    paused = true;

    pausedElapsed = elapsedTime;

    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }

    if (animationFrame) {
        cancelAnimationFrame(animationFrame);
        animationFrame = null;
    }

    window.speechSynthesis?.cancel();

    statusDisplay.textContent = "Paused";

    pauseBtn.disabled = true;
    resumeBtn.disabled = false;

    speak("Exercise paused.");
}

function resumeExercise() {
    if (!paused) return;

    paused = false;
    running = true;

    // Continue the timer from the previous elapsed time.
    startTime = Date.now() - pausedElapsed * 1000;

    statusDisplay.textContent = "Running";

    pauseBtn.disabled = false;
    resumeBtn.disabled = true;

    animationFrame = requestAnimationFrame(animateDot);
    timerInterval = setInterval(updateTimer, 200);

    speak("Exercise resumed. Follow the dot.");
}

function completeExercise() {
    running = false;
    paused = false;
    completed = true;

    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }

    if (animationFrame) {
        cancelAnimationFrame(animationFrame);
        animationFrame = null;
    }

    elapsedTime = totalDuration;
    remainingTime = 0;

    updateDisplay();

    dot.style.display = "none";
    statusDisplay.textContent = "Completed!";
    completion.style.display = "block";

    pauseBtn.disabled = true;
    resumeBtn.disabled = true;
    startBtn.disabled = true;

    speak("Congratulations! Your eye exercise is completed. Take a comfortable break.");
}

function resetExercise() {
    running = false;
    paused = false;
    completed = false;

    if (timerInterval) {
        clearInterval(timerInterval);
        timerInterval = null;
    }

    if (animationFrame) {
        cancelAnimationFrame(animationFrame);
        animationFrame = null;
    }

    window.speechSynthesis?.cancel();

    totalDuration = parseInt(durationSelect.value, 10) * 60;
    remainingTime = totalDuration;
    elapsedTime = 0;
    pausedElapsed = 0;
    animationElapsed = 0;

    dot.style.display = "none";
    dot.style.left = "50%";
    dot.style.top = "50%";

    completion.style.display = "none";
    statusDisplay.textContent = "Ready";

    progressBar.style.width = "0%";

    updateDisplay();

    body.classList.remove("focus-mode");

    startBtn.disabled = false;
    pauseBtn.disabled = true;
    resumeBtn.disabled = true;

    durationSelect.disabled = false;
    speedSelect.disabled = false;

    options.forEach(option => {
        option.style.pointerEvents = "auto";
    });
}

function exitFocusMode() {
    if (running || paused) {
        const confirmExit = confirm(
            "Exit the current exercise? Your current session will be reset."
        );

        if (!confirmExit) return;

        resetExercise();
        return;
    }

    body.classList.remove("focus-mode");
}

startBtn.addEventListener("click", startExercise);
pauseBtn.addEventListener("click", pauseExercise);
resumeBtn.addEventListener("click", resumeExercise);
resetBtn.addEventListener("click", resetExercise);
exitFocusBtn.addEventListener("click", exitFocusMode);

updateDisplay();
</script>

</body>
</html>
