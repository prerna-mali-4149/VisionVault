
<?php
$result = false;
$score = 0;
$risk = "";
$recommendation = "";

$questions = [
    "clarity" => [
        "question" => "How clear is your vision?",
        "options" => [
            "Very clear" => 0,
            "Slightly blurry" => 2,
            "Frequently blurry" => 3,
            "Very difficult to see" => 4
        ]
    ],
    "screen" => [
        "question" => "Do you experience eye strain while using screens?",
        "options" => [
            "Never" => 0,
            "Sometimes" => 1,
            "Often" => 2,
            "Always" => 3
        ]
    ],
    "dryness" => [
        "question" => "How often do your eyes feel dry or irritated?",
        "options" => [
            "Never" => 0,
            "Sometimes" => 1,
            "Often" => 2,
            "Always" => 3
        ]
    ],
    "headache" => [
        "question" => "Do you experience headaches after reading or screen use?",
        "options" => [
            "Never" => 0,
            "Sometimes" => 1,
            "Often" => 2,
            "Always" => 3
        ]
    ],
    "distance" => [
        "question" => "Can you comfortably read distant objects?",
        "options" => [
            "Yes, clearly" => 0,
            "Sometimes difficult" => 2,
            "Frequently difficult" => 3,
            "Cannot see clearly" => 4
        ]
    ],
    "checkup" => [
        "question" => "When was your last eye checkup?",
        "options" => [
            "Within 6 months" => 0,
            "Within 1 year" => 1,
            "More than 1 year ago" => 2,
            "Never" => 3
        ]
    ]
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $valid = true;

    foreach ($questions as $key => $question) {
        if (
            !isset($_POST[$key]) ||
            !array_key_exists($_POST[$key], $question["options"])
        ) {
            $valid = false;
            break;
        }
    }

    if ($valid) {

        foreach ($questions as $key => $question) {
            $score += $question["options"][$_POST[$key]];
        }

        if ($score <= 4) {
            $risk = "Low";
            $recommendation =
                "Your answers indicate fewer reported eye-related symptoms. " .
                "Continue healthy screen habits and routine eye checkups.";

        } elseif ($score <= 10) {
            $risk = "Moderate";
            $recommendation =
                "You reported some eye discomfort. Take regular screen breaks " .
                "and consider a professional eye examination.";

        } else {
            $risk = "High";
            $recommendation =
                "You reported several eye-related symptoms. " .
                "Please arrange an examination with an eye-care professional.";
        }

        $result = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>VisionVault | Eye Health Assessment</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f0f5ff;
    color: #1e293b;
    padding: 30px 15px;
}

.container {
    max-width: 850px;
    margin: auto;
}

.header {
    text-align: center;
    margin-bottom: 30px;
}

.header h1 {
    color: #2563eb;
    font-size: 32px;
    margin-bottom: 12px;
}

.header p {
    color: #64748b;
    line-height: 1.6;
}

.panel {
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.07);
    margin-bottom: 25px;
}

.question {
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
}

.question label {
    display: block;
    font-weight: bold;
    font-size: 17px;
    margin-bottom: 12px;
}

.question select {
    width: 100%;
    padding: 13px;
    border: 1px solid #cbd5e1;
    border-radius: 9px;
    font-size: 15px;
    background: #f8fafc;
}

.question select:focus {
    outline: 2px solid #60a5fa;
}

button {
    width: 100%;
    padding: 15px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 17px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.result {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    padding: 25px;
    border-radius: 15px;
    margin-top: 25px;
}

.result h2 {
    color: #1d4ed8;
    margin-bottom: 15px;
}

.score {
    font-size: 35px;
    font-weight: bold;
    margin: 15px 0;
}

.risk {
    display: inline-block;
    padding: 9px 18px;
    border-radius: 20px;
    font-weight: bold;
    background: #dbeafe;
    color: #1d4ed8;
    margin: 10px 0;
}

.recommendation {
    line-height: 1.7;
    margin-top: 15px;
}

.note {
    margin-top: 20px;
    color: #64748b;
    font-size: 13px;
    line-height: 1.6;
}

.reset {
    display: block;
    text-align: center;
    margin-top: 18px;
    color: #2563eb;
    text-decoration: none;
}

@media(max-width:600px) {
    .panel {
        padding: 20px;
    }

    .header h1 {
        font-size: 25px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>👁️ VisionVault Eye Health Assessment</h1>
        <p>
            Complete this simple questionnaire to understand
            your reported eye-related symptoms.
        </p>
    </div>

    <div class="panel">

        <form method="POST">

            <?php foreach ($questions as $key => $question): ?>

                <div class="question">

                    <label>
                        <?php echo htmlspecialchars($question["question"]); ?>
                    </label>

                    <select name="<?php echo $key; ?>" required>

                        <option value="">Select your answer</option>

                        <?php foreach ($question["options"] as $option => $points): ?>

                            <option value="<?php echo htmlspecialchars($option); ?>">
                                <?php echo htmlspecialchars($option); ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

            <?php endforeach; ?>

            <button type="submit">
                Check My Assessment
            </button>

        </form>

        <?php if ($result): ?>

            <div class="result">

                <h2>📊 Your Assessment Result</h2>

                <p>Assessment Score:</p>

                <div class="score">
                    <?php echo $score; ?> / 20
                </div>

                <p>Reported Symptom Level:</p>

                <span class="risk">
                    <?php echo htmlspecialchars($risk); ?> Risk
                </span>

                <div class="recommendation">

                    <h3>💡 Recommendation</h3>

                    <p>
                        <?php echo htmlspecialchars($recommendation); ?>
                    </p>

                </div>

                <a href="test.php" class="reset">
                    ↻ Take Assessment Again
                </a>

            </div>

        <?php elseif ($_SERVER["REQUEST_METHOD"] === "POST"): ?>

            <p style="color:red;margin-top:20px;">
                Please answer all questions correctly.
            </p>

        <?php endif; ?>

    </div>

    <div class="panel">

        <h3>⚠️ Important Disclaimer</h3>

        <p class="note">
            This questionnaire is only an educational self-assessment.
            It does not measure visual acuity and cannot diagnose
            eye diseases or determine actual eyesight quality.
            A qualified eye-care professional should perform
            an appropriate eye examination.
        </p>

    </div>

</div>

</body>
</html>
