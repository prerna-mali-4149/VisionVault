
<?php
// VisionVault - Eye Health Symptom Awareness Assessment
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eye Symptom Assessment | VisionVault</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f3f7ff;
    color: #17233c;
    line-height: 1.6;
}

header {
    background: #172c55;
    color: white;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
}

.logo {
    font-size: 24px;
    font-weight: bold;
}

header a {
    color: white;
    text-decoration: none;
    background: #315a9d;
    padding: 9px 16px;
    border-radius: 8px;
}

.container {
    max-width: 900px;
    margin: 35px auto;
    padding: 0 18px;
}

.intro {
    text-align: center;
    margin-bottom: 25px;
}

.intro h1 {
    color: #172c55;
    font-size: 30px;
    margin-bottom: 8px;
}

.intro p {
    color: #53627a;
}

.notice {
    background: #fff7df;
    border-left: 5px solid #e6a700;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 22px;
    color: #594514;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 5px 22px rgba(20, 45, 85, 0.08);
    margin-bottom: 22px;
}

.progress-info {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
    font-weight: bold;
    color: #315a9d;
}

.progress-track {
    width: 100%;
    height: 10px;
    background: #e3eaf5;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 25px;
}

.progress-bar {
    width: 0%;
    height: 100%;
    background: #3269bd;
    transition: width 0.3s;
}

.question {
    border-bottom: 1px solid #e7edf5;
    padding: 20px 0;
}

.question:last-child {
    border-bottom: none;
}

.question h3 {
    font-size: 17px;
    margin-bottom: 13px;
}

.options {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
}

.option {
    display: flex;
    align-items: center;
    gap: 9px;
    border: 1px solid #d6dfed;
    border-radius: 9px;
    padding: 12px;
    cursor: pointer;
    background: #fbfcff;
}

.option:hover {
    background: #edf4ff;
    border-color: #3269bd;
}

.option input {
    width: 18px;
    height: 18px;
    accent-color: #3269bd;
}

.option span {
    font-size: 15px;
}

.actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 20px;
}

button {
    border: none;
    border-radius: 8px;
    padding: 13px 20px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
}

.primary {
    background: #2459a6;
    color: white;
}

.secondary {
    background: #e8eef8;
    color: #172c55;
}

button:hover {
    opacity: 0.9;
}

button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.result {
    display: none;
    margin-top: 25px;
}

.result h2 {
    color: #172c55;
    margin-bottom: 12px;
}

.score {
    font-size: 34px;
    font-weight: bold;
    color: #2459a6;
    margin: 12px 0;
}

.result-status {
    display: inline-block;
    background: #e9f1ff;
    color: #214f91;
    padding: 8px 13px;
    border-radius: 7px;
    font-weight: bold;
    margin: 8px 0 15px;
}

.result p {
    margin: 10px 0;
}

.history-item {
    padding: 12px;
    border-bottom: 1px solid #e7edf5;
}

.history-item:last-child {
    border-bottom: none;
}

.history-item strong {
    color: #2459a6;
}

.warning {
    background: #fff0ed;
    border-left: 5px solid #d84a35;
    padding: 15px;
    border-radius: 8px;
    margin-top: 18px;
}

footer {
    text-align: center;
    padding: 25px;
    color: #64728a;
}

@media(max-width:600px) {
    .options {
        grid-template-columns: 1fr;
    }

    .intro h1 {
        font-size: 24px;
    }

    .card {
        padding: 18px;
    }

    header {
        padding: 16px 5%;
    }
}

@media print {
    header, .actions, #assessmentCard, footer, #historyCard {
        display: none !important;
    }

    body {
        background: white;
    }

    .container {
        margin: 0;
        max-width: 100%;
    }

    .result {
        display: block !important;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">👁 VisionVault</div>
    <a href="index.php">← Back to Home</a>
</header>

<div class="container">

    <section class="intro">
        <h1>Eye Health Symptom Assessment</h1>
        <p>Understand your eye comfort and become aware of common symptoms.</p>
    </section>

    <div class="notice">
        <strong>Important:</strong> This questionnaire is for general awareness
        only. It is not a medical test and cannot diagnose Dry Eye Disease,
        eye strain, or any other eye condition.
    </div>

    <section class="card" id="assessmentCard">

        <div class="progress-info">
            <span>Assessment Progress</span>
            <span id="progressText">0 / 8 answered</span>
        </div>

        <div class="progress-track">
            <div class="progress-bar" id="progressBar"></div>
        </div>

        <p><strong>Instructions:</strong> Select how often you experienced
        each symptom during the last 7 days.</p>

        <div id="questionsContainer"></div>

        <div class="actions">
            <button class="primary" id="submitBtn" onclick="calculateResult()">
                Submit Assessment
            </button>

            <button class="secondary" onclick="resetAssessment()">
                Reset Answers
            </button>
        </div>

    </section>

    <section class="card result" id="resultCard" aria-live="polite">
        <h2>Your Assessment Result</h2>

        <p>Your symptom awareness score:</p>
        <div class="score" id="scoreText">0 / 24</div>

        <div class="result-status" id="statusText"></div>

        <p id="resultDescription"></p>

        <h3>Suggested Next Steps</h3>
        <p id="recommendationText"></p>

        <div class="warning">
            <strong>When to seek medical help:</strong>
            If you experience sudden vision loss, severe eye pain,
            a serious eye injury, or sudden flashes/floaters,
            seek urgent eye care. Do not rely on this questionnaire
            for such symptoms.
        </div>

        <div class="actions">
            <button class="primary" onclick="window.print()">
                Print / Save Report
            </button>

            <button class="secondary" onclick="startNewAssessment()">
                Take Assessment Again
            </button>
        </div>
    </section>

    <section class="card" id="historyCard">
        <h2>📋 Previous Assessment History</h2>
        <div id="historyContainer">
            <p>No assessment history available yet.</p>
        </div>
    </section>

</div>

<footer>
    © 2026 VisionVault | Eye Care Awareness Project
</footer>

<script>
const questions = [
    "Do your eyes feel dry?",
    "Do you experience a burning sensation in your eyes?",
    "Do your eyes feel gritty, sandy, or irritated?",
    "Do you experience redness in your eyes?",
    "Do your eyes water more than usual?",
    "Do you experience temporary blurred or fluctuating vision?",
    "Do your eyes feel uncomfortable after using a screen?",
    "Do you experience eye discomfort in air-conditioned or windy places?"
];

const options = [
    { label: "Never", value: 0 },
    { label: "Rarely", value: 1 },
    { label: "Sometimes", value: 2 },
    { label: "Often", value: 3 }
];

const container = document.getElementById("questionsContainer");

function renderQuestions() {
    container.innerHTML = "";

    questions.forEach((question, index) => {
        const questionBox = document.createElement("div");
        questionBox.className = "question";

        const heading = document.createElement("h3");
        heading.textContent = (index + 1) + ". " + question;
        questionBox.appendChild(heading);

        const optionsBox = document.createElement("div");
        optionsBox.className = "options";

        options.forEach(option => {
            const label = document.createElement("label");
            label.className = "option";

            const radio = document.createElement("input");
            radio.type = "radio";
            radio.name = "question" + index;
            radio.value = option.value;
            radio.addEventListener("change", updateProgress);

            const text = document.createElement("span");
            text.textContent = option.label;

            label.appendChild(radio);
            label.appendChild(text);
            optionsBox.appendChild(label);
        });

        questionBox.appendChild(optionsBox);
        container.appendChild(questionBox);
    });
}

function updateProgress() {
    let answered = 0;

    questions.forEach((question, index) => {
        if (document.querySelector(
            'input[name="question' + index + '"]:checked'
        )) {
            answered++;
        }
    });

    document.getElementById("progressText").textContent =
        answered + " / " + questions.length + " answered";

    document.getElementById("progressBar").style.width =
        (answered / questions.length * 100) + "%";
}

function calculateResult() {
    let totalScore = 0;
    let answered = 0;

    questions.forEach((question, index) => {
        const selected = document.querySelector(
            'input[name="question' + index + '"]:checked'
        );

        if (selected) {
            totalScore += Number(selected.value);
            answered++;
        }
    });

    if (answered !== questions.length) {
        alert("Please answer all 8 questions before submitting.");
        return;
    }

    let status;
    let description;
    let recommendation;

    if (totalScore <= 7) {
        status = "Few symptoms reported";
        description =
            "You reported relatively few symptoms in this questionnaire. " +
            "Continue taking regular breaks and maintaining comfortable screen habits.";
        recommendation =
            "Follow healthy screen habits and monitor any new or changing symptoms.";
    } else if (totalScore <= 15) {
        status = "Some symptoms reported";
        description =
            "You reported some eye discomfort symptoms. Pay attention to when " +
            "they occur and whether they continue.";
        recommendation =
            "Take regular screen breaks, blink naturally, avoid direct air " +
            "from fans or AC, and consider an eye-care professional if symptoms persist.";
    } else {
        status = "Frequent symptoms reported";
        description =
            "You reported symptoms frequently. This score does not indicate " +
            "a disease, but your symptoms deserve attention.";
        recommendation =
            "Consider scheduling an eye examination with a qualified eye-care " +
            "professional, especially if symptoms are persistent or affecting daily activities.";
    }

    document.getElementById("scoreText").textContent =
        totalScore + " / 24";

    document.getElementById("statusText").textContent = status;
    document.getElementById("resultDescription").textContent = description;
    document.getElementById("recommendationText").textContent = recommendation;

    const record = {
        date: new Date().toLocaleString(),
        score: totalScore,
        status: status
    };

    saveAssessment(record);

    document.getElementById("resultCard").style.display = "block";
    document.getElementById("resultCard").scrollIntoView({
        behavior: "smooth",
        block: "start"
    });

    document.getElementById("submitBtn").disabled = true;
}

function saveAssessment(record) {
    let history = [];

    try {
        history = JSON.parse(
            localStorage.getItem("visionVaultAssessments") || "[]"
        );

        if (!Array.isArray(history)) {
            history = [];
        }
    } catch (error) {
        history = [];
    }

    history.unshift(record);

    // Keep only the latest 20 records
    history = history.slice(0, 20);

    localStorage.setItem(
        "visionVaultAssessments",
        JSON.stringify(history)
    );

    displayHistory();
}

function displayHistory() {
    let history = [];

    try {
        history = JSON.parse(
            localStorage.getItem("visionVaultAssessments") || "[]"
        );

        if (!Array.isArray(history)) {
            history = [];
        }
    } catch (error) {
        history = [];
    }

    const historyContainer =
        document.getElementById("historyContainer");

    historyContainer.innerHTML = "";

    if (history.length === 0) {
        historyContainer.textContent =
            "No assessment history available yet.";
        return;
    }

    history.forEach(record => {
        const item = document.createElement("div");
        item.className = "history-item";

        const date = document.createElement("p");
        date.textContent = record.date || "Date unavailable";

        const score = document.createElement("p");
        score.textContent = "Score: " + record.score + " / 24";

        const status = document.createElement("strong");
        status.textContent = record.status || "Assessment completed";

        item.appendChild(date);
        item.appendChild(score);
        item.appendChild(status);

        historyContainer.appendChild(item);
    });
}

function resetAssessment() {
    if (!confirm("Are you sure you want to reset all answers?")) {
        return;
    }

    document.querySelectorAll('input[type="radio"]').forEach(input => {
        input.checked = false;
    });

    updateProgress();
}

function startNewAssessment() {
    document.querySelectorAll('input[type="radio"]').forEach(input => {
        input.checked = false;
    });

    document.getElementById("resultCard").style.display = "none";
    document.getElementById("submitBtn").disabled = false;

    updateProgress();

    document.getElementById("assessmentCard").scrollIntoView({
        behavior: "smooth"
    });
}

renderQuestions();
displayHistory();
</script>

</body>
</html>
