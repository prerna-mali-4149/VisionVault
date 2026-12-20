<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>VisionVault</title>

    <link rel="stylesheet" href="css/style.css">

    <!-- AI Eye Tracking Library -->
    <script src="https://webgazer.cs.brown.edu/webgazer.js"></script>
</head>

<body>

    <h1>VisionVault</h1>

    <p class="subtitle">
        Interactive Eye Exercise & Vision Training System
    </p>

    <!-- MOVING DOT -->
    <div class="section">

        <h2>Moving Dot Exercise + AI Tracking</h2>

        <button onclick="startDot(10)">Start 10 Sec</button>
        <button onclick="startDot(15)">Start 15 Sec</button>
        <button onclick="startEyeTracking()">Enable AI Eye Tracking</button>

        <h3 id="timer">Time: 0</h3>

        <p id="ai-feedback">AI: Not started</p>

        <div id="exercise-area">
            <div id="dot"></div>
        </div>

    </div>


    <script src="script.js"></script>

</body>
</html>