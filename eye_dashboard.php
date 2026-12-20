
<?php
// VisionVault - Step 7: Complete Eye Health Dashboard
// Data is stored locally in the user's browser.
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eye Health Dashboard | VisionVault</title>

<style>
:root {
    --blue: #1769e0;
    --dark: #172c55;
    --bg: #f3f7ff;
    --muted: #64748b;
    --border: #e3eaf5;
    --white: #ffffff;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: var(--bg);
    color: #17243a;
    line-height: 1.6;
}

header {
    background: var(--dark);
    color: white;
    padding: 17px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.logo {
    font-size: 23px;
    font-weight: bold;
}

header a {
    color: white;
    text-decoration: none;
    background: #315a9d;
    padding: 9px 15px;
    border-radius: 8px;
}

.container {
    max-width: 1150px;
    margin: 35px auto;
    padding: 0 18px 40px;
}

.heading {
    margin-bottom: 25px;
}

.heading h1 {
    color: var(--dark);
    font-size: 30px;
}

.heading p {
    color: var(--muted);
}

.summary-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 17px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 21px;
    border-radius: 13px;
    border: 1px solid var(--border);
    box-shadow: 0 5px 18px rgba(20, 45, 85, .05);
}

.stat-icon {
    font-size: 25px;
}

.stat-card h3 {
    color: var(--muted);
    font-size: 14px;
    margin-top: 8px;
}

.stat-number {
    font-size: 29px;
    font-weight: bold;
    color: var(--blue);
}

.panel {
    background: white;
    padding: 23px;
    border-radius: 14px;
    border: 1px solid var(--border);
    margin-bottom: 23px;
    box-shadow: 0 5px 18px rgba(20, 45, 85, .05);
}

.panel h2 {
    color: var(--dark);
    margin-bottom: 5px;
}

.panel-subtitle {
    color: var(--muted);
    margin-bottom: 17px;
    font-size: 14px;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
}

th, td {
    padding: 13px 12px;
    text-align: left;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
}

th {
    background: #edf4ff;
    color: var(--dark);
}

.empty {
    color: var(--muted);
    padding: 18px 0;
}

.actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 23px;
}

button {
    border: none;
    padding: 12px 18px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
}

.primary {
    background: var(--blue);
    color: white;
}

.secondary {
    background: #e6edf8;
    color: var(--dark);
}

.danger {
    background: #ffeded;
    color: #b42318;
}

button:hover {
    opacity: .9;
}

.disclaimer {
    background: #fff7df;
    border-left: 5px solid #e6a700;
    padding: 15px;
    border-radius: 8px;
    color: #594514;
    margin-top: 20px;
}

footer {
    text-align: center;
    color: var(--muted);
    padding: 25px;
}

@media(max-width:850px) {
    .summary-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width:480px) {
    .summary-grid {
        grid-template-columns: 1fr;
    }

    .heading h1 {
        font-size: 24px;
    }

    .panel {
        padding: 16px;
    }
}

@media print {
    header, .actions, footer {
        display: none !important;
    }

    body {
        background: white;
    }

    .container {
        margin: 0;
        max-width: 100%;
    }

    .panel, .stat-card {
        box-shadow: none;
        break-inside: avoid;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">👁 VisionVault Dashboard</div>
    <a href="index.php">← Back to Home</a>
</header>

<main class="container">

    <section class="heading">
        <h1>My Eye Health Dashboard</h1>
        <p>View your monitoring, exercise and symptom assessment activity.</p>
    </section>

    <div class="summary-grid">

        <div class="stat-card">
            <div class="stat-icon">🤖</div>
            <h3>Monitoring Sessions</h3>
            <div class="stat-number" id="monitorCount">0</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">🎯</div>
            <h3>Completed Exercises</h3>
            <div class="stat-number" id="exerciseCount">0</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <h3>Assessments</h3>
            <div class="stat-number" id="assessmentCount">0</div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⏱️</div>
            <h3>Total Monitoring Time</h3>
            <div class="stat-number" id="totalTime">0 min</div>
        </div>

    </div>

    <div class="actions">
        <button class="primary" onclick="window.print()">
            🖨️ Print / Save Dashboard
        </button>

        <button class="secondary" onclick="loadDashboard()">
            ↻ Refresh Dashboard
        </button>

        <button class="danger" onclick="clearDashboardHistory()">
            Clear History
        </button>
    </div>

    <!-- MONITORING HISTORY -->
    <section class="panel">
        <h2>🤖 AI Eye Monitoring History</h2>
        <p class="panel-subtitle">Your saved monitoring sessions.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Blink Count</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody id="monitorTable"></tbody>
            </table>
        </div>
    </section>

    <!-- EXERCISE HISTORY -->
    <section class="panel">
        <h2>🎯 Eye Exercise History</h2>
        <p class="panel-subtitle">Your successfully completed exercises.</p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Exercise</th>
                        <th>Duration</th>
                    </tr>
                </thead>
                <tbody id="exerciseTable"></tbody>
            </table>
        </div>
    </section>

    <!-- ASSESSMENT HISTORY -->
    <section class="panel">
        <h2>📋 Eye Symptom Assessment History</h2>
        <p class="panel-subtitle">
            Your previous symptom awareness questionnaire results.
        </p>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Score</th>
                        <th>Result</th>
                    </tr>
                </thead>
                <tbody id="assessmentTable"></tbody>
            </table>
        </div>
    </section>

    <div class="disclaimer">
        <strong>Medical Disclaimer</strong>
        <p>
            This dashboard displays locally saved activity and questionnaire
            information. It is not a medical report and does not diagnose
            any eye condition. Consult a qualified eye-care professional
            for medical concerns.
        </p>
    </div>

</main>

<footer>
    © 2026 VisionVault | Smart Digital Eye Care Assistance
</footer>

<script>
function readStorage(key) {
    try {
        const data = JSON.parse(localStorage.getItem(key) || "[]");
        return Array.isArray(data) ? data : [];
    } catch (error) {
        return [];
    }
}

function addCell(row, value) {
    const cell = document.createElement("td");
    cell.textContent = value;
    row.appendChild(cell);
}

function showEmptyMessage(tableId, message, columns) {
    const row = document.createElement("tr");
    const cell = document.createElement("td");

    cell.colSpan = columns;
    cell.className = "empty";
    cell.textContent = message;

    row.appendChild(cell);
    document.getElementById(tableId).appendChild(row);
}

function formatDuration(value) {
    const seconds = Number(value);

    if (!Number.isFinite(seconds) || seconds < 0) {
        return "—";
    }

    if (seconds >= 60) {
        const minutes = Math.floor(seconds / 60);
        const remainingSeconds = Math.floor(seconds % 60);

        return minutes + " min " + remainingSeconds + " sec";
    }

    return Math.floor(seconds) + " sec";
}

function loadDashboard() {
    const sessions = readStorage("visionVaultSessions");
    const assessments = readStorage("visionVaultAssessments");

    const monitorRecords = sessions.filter(
        item => item && item.type === "monitor"
    );

    const exerciseRecords = sessions.filter(
        item => item && item.type === "exercise"
    );

    // Summary cards
    document.getElementById("monitorCount").textContent =
        monitorRecords.length;

    document.getElementById("exerciseCount").textContent =
        exerciseRecords.length;

    document.getElementById("assessmentCount").textContent =
        assessments.length;

    const totalSeconds = monitorRecords.reduce((total, item) => {
        const duration = Number(item.duration);
        return total + (
            Number.isFinite(duration) && duration > 0 ? duration : 0
        );
    }, 0);

    document.getElementById("totalTime").textContent =
        Math.floor(totalSeconds / 60) + " min";

    // Monitoring table
    const monitorTable = document.getElementById("monitorTable");
    monitorTable.innerHTML = "";

    if (monitorRecords.length === 0) {
        showEmptyMessage(
            "monitorTable",
            "No monitoring sessions saved yet.",
            3
        );
    } else {
        monitorRecords.forEach(item => {
            const row = document.createElement("tr");

            addCell(row, item.date || "—");
            addCell(row, item.blinks ?? "—");
            addCell(row, formatDuration(item.duration));

            monitorTable.appendChild(row);
        });
    }

    // Exercise table
    const exerciseTable = document.getElementById("exerciseTable");
    exerciseTable.innerHTML = "";

    if (exerciseRecords.length === 0) {
        showEmptyMessage(
            "exerciseTable",
            "No completed exercises saved yet.",
            3
        );
    } else {
        exerciseRecords.forEach(item => {
            const row = document.createElement("tr");

            addCell(row, item.date || "—");
            addCell(row, item.exercise || "Eye Exercise");
            addCell(row, formatDuration(item.duration));

            exerciseTable.appendChild(row);
        });
    }

    // Assessment table
    const assessmentTable = document.getElementById("assessmentTable");
    assessmentTable.innerHTML = "";

    if (assessments.length === 0) {
        showEmptyMessage(
            "assessmentTable",
            "No symptom assessments saved yet.",
            3
        );
    } else {
        assessments.forEach(item => {
            const row = document.createElement("tr");

            addCell(row, item.date || "—");
            addCell(row, (item.score ?? "—") + " / 24");
            addCell(row, item.status || "Assessment completed");

            assessmentTable.appendChild(row);
        });
    }
}

function clearDashboardHistory() {
    const confirmed = confirm(
        "Do you want to permanently clear all VisionVault history saved in this browser?"
    );

    if (!confirmed) {
        return;
    }

    localStorage.removeItem("visionVaultSessions");
    localStorage.removeItem("visionVaultAssessments");

    loadDashboard();

    alert("VisionVault history cleared from this browser.");
}

loadDashboard();
</script>

</body>
</html>
