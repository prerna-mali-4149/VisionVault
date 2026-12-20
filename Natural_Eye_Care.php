
<?php
$year = date("Y");

$nutrition = [
    ["🥕","Vitamin A","Carrots, sweet potatoes, spinach, eggs","Supports normal vision and cornea health."],
    ["🥬","Lutein & Zeaxanthin","Spinach, kale, broccoli, peas","Found in the retina and supports eye tissue health."],
    ["🍊","Vitamin C","Oranges, guava, amla, strawberries","An antioxidant that supports normal tissue health."],
    ["🥜","Vitamin E","Almonds, sunflower seeds, peanuts","Helps protect cells from oxidative damage."],
    ["🐟","Omega-3 Fatty Acids","Fish, walnuts, chia seeds, flaxseeds","Supports general health and normal retinal function."],
    ["🥛","Zinc","Beans, nuts, dairy products, whole grains","Helps the body use vitamin A."]
];

$conditions = [
    ["name"=>"Myopia (Short-sightedness)","description"=>"Distant objects may appear blurry while nearby objects are clearer.","symptoms"=>"Squinting, difficulty seeing distant signs or classroom boards.","care"=>"An eye examination can determine whether glasses or contact lenses are suitable.","icon"=>"🔭"],
    ["name"=>"Hyperopia (Long-sightedness)","description"=>"Nearby objects may be harder to focus on.","symptoms"=>"Eye strain, headaches or difficulty focusing on close objects.","care"=>"An eye-care professional can recommend appropriate vision correction.","icon"=>"📖"],
    ["name"=>"Astigmatism","description"=>"An irregular curvature of the cornea or lens can cause blurred vision.","symptoms"=>"Blurred vision, squinting and headaches.","care"=>"An eye examination can identify astigmatism. Glasses or contact lenses may help.","icon"=>"👁️"],
    ["name"=>"Dry Eye","description"=>"Dry eye occurs when tears are insufficient or do not function properly.","symptoms"=>"Burning, stinging, scratchiness, redness or blurry vision.","care"=>"Screen breaks and doctor-recommended lubricating drops may help.","icon"=>"💧"],
    ["name"=>"Cataract","description"=>"A cataract is clouding of the natural lens inside the eye.","symptoms"=>"Cloudy vision, glare, difficulty seeing at night and faded colours.","care"=>"An eye examination is needed. Surgery may be recommended when necessary.","icon"=>"🌫️"],
    ["name"=>"Conjunctivitis","description"=>"Inflammation of the conjunctiva, the thin membrane covering the white part of the eye.","symptoms"=>"Redness, watering, itching or discharge.","care"=>"The cause may be viral, bacterial or allergic. Seek professional advice.","icon"=>"🔴"]
];

$habits = [
    ["⏰","Follow the 20-20-20 Rule","Every 20 minutes, look at something approximately 20 feet away for at least 20 seconds."],
    ["👀","Blink Naturally","Blink regularly while using screens. Concentrated screen use can reduce blinking."],
    ["💡","Use Comfortable Lighting","Avoid strong glare and extreme differences between screen brightness and room lighting."],
    ["📱","Keep a Comfortable Distance","Position your screen at a comfortable viewing distance."],
    ["😴","Get Enough Sleep","Maintain a regular sleep schedule."],
    ["💧","Stay Hydrated","Drink enough water throughout the day according to your needs."],
    ["🚶","Stay Physically Active","Regular physical activity supports general health."],
    ["🚭","Avoid Smoking","Smoking increases the risk of several eye diseases."]
];

$protection = [
    ["🕶️","UV Protection","Choose sunglasses that block 99–100% of UVA and UVB rays."],
    ["🥽","Safety Eyewear","Use protective glasses during sports, construction, repairs and laboratory activities."],
    ["🧼","Clean Hands","Wash your hands before touching your eyes or handling contact lenses."],
    ["🧴","Avoid Eye Rubbing","Avoid rubbing your eyes, particularly when irritated."],
    ["💄","Eye Makeup Hygiene","Do not share eye makeup. Remove makeup before sleeping."],
    ["👓","Regular Eye Checkups","Follow an eye examination schedule recommended by your eye-care professional."]
];

$faqs = [
    ["q"=>"Do carrots improve eyesight?","a"=>"Carrots contain vitamin A, which is important for normal vision. However, eating extra carrots does not remove glasses power or cure eye diseases."],
    ["q"=>"Can food cure Myopia or Cataract?","a"=>"No. Food cannot reverse myopia, hyperopia, astigmatism or cataracts. These conditions require appropriate eye assessment and treatment."],
    ["q"=>"Does using a mobile phone permanently damage eyesight?","a"=>"Prolonged screen use can cause temporary discomfort, dryness and eye strain. Take regular breaks and arrange an eye examination if symptoms persist."],
    ["q"=>"What is the 20-20-20 rule?","a"=>"After every 20 minutes of screen use, look at an object about 20 feet away for at least 20 seconds."],
    ["q"=>"Can eye exercises remove spectacles?","a"=>"Eye exercises do not correct refractive errors such as myopia or astigmatism."],
    ["q"=>"Should I use eye drops without consulting a doctor?","a"=>"Do not use prescription, steroid or antibiotic eye drops without medical advice. Ask an eye-care professional about suitable lubricating drops."],
    ["q"=>"How often should I get my eyes checked?","a"=>"The appropriate interval depends on your age, vision, health and risk factors. Follow your eye-care professional's advice."],
    ["q"=>"Are blue-light glasses necessary?","a"=>"Blue-light glasses are not a proven requirement for preventing digital eye strain. Comfortable screen settings and regular breaks are practical steps."]
];

$myths = [
    ["Myth","Eating lots of carrots will remove my glasses power.","Fact","Vitamin A supports normal vision, but carrots do not correct refractive errors."],
    ["Myth","Eye exercises can cure cataracts.","Fact","Cataracts involve clouding of the natural lens and require medical evaluation."],
    ["Myth","Blue-light glasses are necessary for everyone.","Fact","Regular screen breaks and comfortable viewing habits are practical measures."],
    ["Myth","If my eyes do not hurt, I do not need an eye checkup.","Fact","Some eye conditions can develop without noticeable early symptoms."]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Natural Eye Care Guide | VisionVault</title>
<meta name="description" content="VisionVault educational eye care guide covering nutrition, screen habits, eye conditions and healthy routines.">

<style>
:root{
    --primary:#2563eb;
    --primary-dark:#1d4ed8;
    --blue-light:#eff6ff;
    --text:#172554;
    --muted:#64748b;
    --border:#e2e8f0;
    --white:#fff;
    --background:#f8fbff;
    --green:#15803d;
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{font-family:Arial,sans-serif;background:var(--background);color:var(--text);line-height:1.7}
a{text-decoration:none;color:inherit}
button,input{font:inherit}
button:focus-visible,a:focus-visible,input:focus-visible{outline:3px solid #93c5fd;outline-offset:3px}

.navbar{
    position:sticky;top:0;z-index:100;
    background:rgba(255,255,255,.97);
    border-bottom:1px solid var(--border);
}
.nav-container{
    max-width:1200px;margin:auto;padding:15px 24px;
    display:flex;align-items:center;justify-content:space-between;gap:20px;
}
.logo{font-size:23px;font-weight:800;white-space:nowrap}
.logo span{color:var(--primary)}
.nav-links{display:flex;align-items:center;gap:22px;flex-wrap:wrap}
.nav-links a{font-size:13px;font-weight:600;color:#475569}
.nav-links a:hover{color:var(--primary)}
.nav-btn,.primary-btn{
    display:inline-block;background:var(--primary);color:white;
    padding:11px 18px;border-radius:9px;font-weight:700;font-size:13px;
}
.nav-btn:hover,.primary-btn:hover{background:var(--primary-dark)}

.hero{
    background:linear-gradient(120deg,#eff6ff,#dbeafe,#f0f9ff);
    padding:85px 24px;
}
.hero-container{
    max-width:1150px;margin:auto;display:grid;
    grid-template-columns:1.2fr .8fr;align-items:center;gap:55px;
}
.tag{
    display:inline-block;background:#dbeafe;color:#1d4ed8;
    padding:7px 13px;border-radius:30px;font-size:11px;
    font-weight:800;letter-spacing:1px;margin-bottom:18px;
}
.hero h1{font-size:clamp(36px,5vw,58px);line-height:1.15;margin-bottom:20px;font-weight:800}
.hero h1 span{color:var(--primary)}
.hero p{color:var(--muted);max-width:600px;margin-bottom:25px}
.hero-visual{
    background:white;border-radius:25px;padding:35px;text-align:center;
    box-shadow:0 15px 45px rgba(37,99,235,.12);
}
.hero-eye{
    width:150px;height:150px;border-radius:50%;background:var(--blue-light);
    border:2px solid #bfdbfe;display:grid;place-items:center;
    font-size:72px;margin:0 auto 20px;
}
.hero-visual h2{font-size:23px;margin-bottom:8px}
.hero-visual p{margin:0 auto;font-size:14px}

.section{max-width:1150px;margin:auto;padding:75px 24px}
.section-heading{text-align:center;max-width:720px;margin:0 auto 40px}
.section-heading span{color:var(--primary);font-size:11px;font-weight:800;letter-spacing:1.5px}
.section-heading h2{font-size:clamp(27px,4vw,36px);line-height:1.3;margin:10px 0}
.section-heading p{color:var(--muted)}

.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.card{
    background:white;border:1px solid var(--border);border-radius:16px;
    padding:24px;transition:.25s;
}
.card:hover{transform:translateY(-4px);box-shadow:0 12px 30px rgba(15,23,42,.06)}
.card-icon{
    width:53px;height:53px;border-radius:14px;background:var(--blue-light);
    display:grid;place-items:center;font-size:27px;margin-bottom:14px;
}
.card h3{font-size:17px;margin-bottom:8px}
.card p{font-size:13px;color:var(--muted)}
.card strong{display:block;color:var(--primary-dark);font-size:12px;margin-top:12px}

.blue-section{background:#eff6ff}
.blue-inner{max-width:1150px;margin:auto;padding:70px 24px}
.rule-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-top:30px}
.rule-card{background:white;border:1px solid #dbeafe;border-radius:17px;padding:25px;text-align:center}
.rule-number{font-size:50px;font-weight:800;color:var(--primary);line-height:1.2}
.rule-card h3{font-size:16px;margin:10px 0}
.rule-card p{font-size:13px;color:var(--muted)}

.info-box{
    background:white;border:1px solid var(--border);border-left:5px solid var(--primary);
    border-radius:12px;padding:22px;margin-top:25px;
}
.info-box h3{margin-bottom:8px}
.info-box p{font-size:14px;color:var(--muted)}

.condition-card{border-top:4px solid #60a5fa}
.condition-card h3{font-size:18px}
.condition-card p{margin-top:9px}
.condition-card b{color:#1e40af}

.protection-card{display:flex;gap:14px;align-items:flex-start}
.protection-card .emoji{font-size:28px}
.protection-card p{font-size:13px;color:var(--muted)}
.protection-card h3{font-size:16px;margin-bottom:5px}

.daily-list{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
.daily-item{
    background:white;border:1px solid var(--border);border-radius:12px;
    padding:17px;display:flex;gap:13px;
}
.daily-item span{font-size:25px}
.daily-item h3{font-size:14px}
.daily-item p{font-size:12px;color:var(--muted)}

.myth-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:16px}
.myth-card{background:white;border:1px solid var(--border);border-radius:13px;padding:20px}
.myth-card .myth{color:#b45309;font-size:11px;font-weight:800}
.myth-card .fact{color:var(--green);font-size:11px;font-weight:800;margin-top:12px}
.myth-card p{font-size:13px;color:var(--muted);margin-top:4px}

.faq-list{max-width:850px;margin:auto}
details{
    background:white;border:1px solid var(--border);border-radius:12px;
    padding:18px 20px;margin-bottom:12px;
}
summary{cursor:pointer;font-weight:700;font-size:14px}
details p{color:var(--muted);font-size:13px;margin-top:12px}

.search-wrap{max-width:500px;margin:0 auto 30px}
.search-wrap input{
    width:100%;padding:14px 17px;border:1px solid var(--border);
    border-radius:10px;background:white;color:var(--text);
}
.no-results{text-align:center;color:var(--muted);padding:20px;display:none}

.emergency{
    background:#fff7ed;border:1px solid #fed7aa;
    border-left:5px solid #ea580c;border-radius:13px;padding:25px;
}
.emergency h3{color:#9a3412;margin-bottom:10px}
.emergency p,.emergency li{color:#7c2d12;font-size:13px}
.emergency ul{padding-left:20px;margin-top:10px}

.disclaimer{
    max-width:1100px;margin:0 auto 60px;padding:22px;
    background:#f1f5f9;border:1px solid var(--border);
    border-radius:13px;color:#475569;font-size:13px;
}
.footer{background:#0f172a;color:white;text-align:center;padding:42px 24px}
.footer-logo{font-size:24px;font-weight:800}
.footer-logo span{color:#60a5fa}
.footer p{color:#cbd5e1;margin:10px 0 20px;font-size:13px}
.footer-links{display:flex;justify-content:center;flex-wrap:wrap;gap:20px;margin-bottom:20px}
.footer-links a{font-size:12px;color:#cbd5e1}
.footer-bottom{border-top:1px solid #334155;padding-top:18px;color:#94a3b8;font-size:12px}

@media(max-width:900px){
    .hero-container{grid-template-columns:1fr;text-align:center}
    .hero p{margin-left:auto;margin-right:auto}
    .grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:650px){
    .nav-container{justify-content:center;flex-wrap:wrap}
    .nav-links{justify-content:center;gap:12px}
    .nav-btn{display:none}
    .hero{padding:60px 18px}
    .section,.blue-inner{padding:55px 18px}
    .grid,.rule-grid,.daily-list,.myth-grid{grid-template-columns:1fr}
    .hero-visual{padding:25px}
    .disclaimer{margin-left:18px;margin-right:18px}
}
@media(prefers-reduced-motion:reduce){
    html{scroll-behavior:auto}
    *,*::before,*::after{transition:none!important}
}
</style>
</head>

<body>

<header class="navbar">
    <div class="nav-container">
        <a href="index.php" class="logo">👁 Vision<span>Vault</span></a>

        <nav class="nav-links" aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="#nutrition">Nutrition</a>
            <a href="#digital-care">Digital Care</a>
            <a href="#conditions">Eye Conditions</a>
            <a href="#faq">FAQs</a>
        </nav>

        <a href="eye_dashboard.php" class="nav-btn">Dashboard →</a>
    </div>
</header>

<main>

<!-- HERO -->
<section class="hero">
    <div class="hero-container">
        <div>
            <span class="tag">🌿 VISIONVAULT KNOWLEDGE CENTER</span>
            <h1>Understand Your Eyes. <span>Care for Your Vision.</span></h1>
            <p>
                Explore a complete educational guide to eye health.
                Learn about nutrition, screen habits, common eye
                conditions, protection, hygiene and everyday wellness.
            </p>
            <a href="#nutrition" class="primary-btn">Explore Eye Care Guide →</a>
        </div>

        <div class="hero-visual">
            <div class="hero-eye">👁️</div>
            <h2>Your Vision Matters</h2>
            <p>Small healthy habits can support your overall eye health.</p>
        </div>
    </div>
</section>

<!-- QUICK NAVIGATION -->
<section class="section">
    <div class="section-heading">
        <span>EXPLORE TOPICS</span>
        <h2>Your Eye Care Learning Hub</h2>
        <p>Choose a topic and learn practical information about eye wellness.</p>
    </div>

    <div class="grid">
        <a class="card" href="#nutrition"><div class="card-icon">🥗</div><h3>Nutrition & Vitamins</h3><p>Learn about nutrients and food sources.</p></a>
        <a class="card" href="#digital-care"><div class="card-icon">💻</div><h3>Digital Eye Care</h3><p>Understand screen habits and eye strain.</p></a>
        <a class="card" href="#conditions"><div class="card-icon">👁️</div><h3>Eye Conditions</h3><p>Explore common eye conditions and symptoms.</p></a>
        <a class="card" href="#protection"><div class="card-icon">🕶️</div><h3>Eye Protection</h3><p>Learn about UV and injury protection.</p></a>
        <a class="card" href="#routine"><div class="card-icon">🌱</div><h3>Daily Routine</h3><p>Build practical everyday habits.</p></a>
        <a class="card" href="#emergency"><div class="card-icon">🚨</div><h3>Warning Signs</h3><p>Know when to seek medical help.</p></a>
    </div>
</section>

<!-- NUTRITION -->
<section class="section" id="nutrition">
    <div class="section-heading">
        <span>FOOD & NUTRITION</span>
        <h2>Nutrients That Support Eye Health</h2>
        <p>A varied, balanced diet provides nutrients needed for normal eye function.</p>
    </div>

    <div class="grid">
        <?php foreach($nutrition as $item): ?>
        <article class="card">
            <div class="card-icon"><?php echo htmlspecialchars($item[0]); ?></div>
            <h3><?php echo htmlspecialchars($item[1]); ?></h3>
            <p><b>Food sources:</b> <?php echo htmlspecialchars($item[2]); ?></p>
            <strong><?php echo htmlspecialchars($item[3]); ?></strong>
        </article>
        <?php endforeach; ?>
    </div>

    <div class="info-box">
        <h3>🥗 A balanced plate matters</h3>
        <p>
            Include a variety of colourful fruits and vegetables,
            whole grains, pulses, nuts and suitable protein sources.
            No single food can guarantee perfect eyesight or cure an eye disease.
            Avoid taking high-dose vitamin supplements without professional advice.
        </p>
    </div>
</section>

<!-- 20-20-20 -->
<section class="blue-section" id="digital-care">
    <div class="blue-inner">
        <div class="section-heading">
            <span>DIGITAL WELLNESS</span>
            <h2>Follow the 20-20-20 Rule</h2>
            <p>A simple habit that may help reduce discomfort during prolonged screen use.</p>
        </div>

        <div class="rule-grid">
            <div class="rule-card">
                <div class="rule-number">20</div>
                <h3>Every 20 Minutes</h3>
                <p>Take a short break from your screen.</p>
            </div>
            <div class="rule-card">
                <div class="rule-number">20</div>
                <h3>20 Feet Away</h3>
                <p>Look at an object approximately 20 feet away.</p>
            </div>
            <div class="rule-card">
                <div class="rule-number">20</div>
                <h3>20 Seconds</h3>
                <p>Keep looking into the distance for at least 20 seconds.</p>
            </div>
        </div>

        <div class="info-box">
            <h3>💻 More digital eye-care tips</h3>
            <p>
                Blink regularly, reduce reflections and glare, adjust
                screen brightness to a comfortable level, use readable
                text size and take longer breaks during extended work.
                Position your monitor comfortably rather than leaning
                close to the screen.
            </p>
        </div>
    </div>
</section>

<!-- DIGITAL STRAIN -->
<section class="section">
    <div class="section-heading">
        <span>SCREEN AWARENESS</span>
        <h2>Understanding Digital Eye Strain</h2>
        <p>Long periods of close-up screen work can cause temporary discomfort.</p>
    </div>

    <div class="grid">
        <article class="card"><div class="card-icon">🔥</div><h3>Eye Discomfort</h3><p>Eyes may feel tired, sore or uncomfortable after prolonged focusing.</p></article>
        <article class="card"><div class="card-icon">💧</div><h3>Dryness</h3><p>Reduced blinking during screen use may contribute to dry or irritated eyes.</p></article>
        <article class="card"><div class="card-icon">🌫️</div><h3>Temporary Blur</h3><p>Some people notice temporary blurred vision after extended close work.</p></article>
        <article class="card"><div class="card-icon">🤕</div><h3>Headache</h3><p>Prolonged visual tasks or an uncorrected vision problem may contribute to headaches.</p></article>
        <article class="card"><div class="card-icon">👀</div><h3>Frequent Blinking Reminder</h3><p>Make a conscious effort to blink naturally when concentrating on a screen.</p></article>
        <article class="card"><div class="card-icon">🪑</div><h3>Comfortable Setup</h3><p>Use a supportive chair, comfortable screen position and suitable room lighting.</p></article>
    </div>
</section>

<!-- DRY EYE -->
<section class="blue-section" id="dry-eye">
    <div class="blue-inner">
        <div class="section-heading">
            <span>DRY EYE AWARENESS</span>
            <h2>Understanding Dry Eye</h2>
            <p>Dry eye is related to tear quantity or tear quality.</p>
        </div>

        <div class="grid">
            <article class="card"><div class="card-icon">🔥</div><h3>Burning Feeling</h3><p>A burning or stinging sensation may occur.</p></article>
            <article class="card"><div class="card-icon">🏜️</div><h3>Scratchy Feeling</h3><p>Some people feel as if dust or sand is in their eyes.</p></article>
            <article class="card"><div class="card-icon">🔴</div><h3>Redness</h3><p>Eyes may become red or irritated.</p></article>
            <article class="card"><div class="card-icon">💡</div><h3>Light Sensitivity</h3><p>Bright light may feel uncomfortable.</p></article>
            <article class="card"><div class="card-icon">🌫️</div><h3>Blurred Vision</h3><p>Vision may fluctuate or become blurry.</p></article>
            <article class="card"><div class="card-icon">💧</div><h3>Watering</h3><p>Dry eyes can sometimes produce excessive reflex tears.</p></article>
        </div>

        <div class="info-box">
            <h3>What may help?</h3>
            <p>
                Take screen breaks, avoid direct air blowing into your eyes,
                consider a humidifier in very dry environments and ask an
                eye-care professional about suitable artificial tears.
                Persistent symptoms need an eye examination.
            </p>
        </div>
    </div>
</section>

<!-- CONDITIONS -->
<section class="section" id="conditions">
    <div class="section-heading">
        <span>EYE HEALTH EDUCATION</span>
        <h2>Common Eye Conditions</h2>
        <p>Learn what these conditions mean. This information cannot diagnose an individual.</p>
    </div>

    <div class="search-wrap">
        <input type="search" id="conditionSearch" placeholder="Search eye conditions..." aria-label="Search eye conditions">
    </div>

    <div class="grid" id="conditionGrid">
        <?php foreach($conditions as $item): ?>
        <article class="card condition-card" data-condition="<?php echo htmlspecialchars(strtolower($item["name"])); ?>">
            <div class="card-icon"><?php echo htmlspecialchars($item["icon"]); ?></div>
            <h3><?php echo htmlspecialchars($item["name"]); ?></h3>
            <p><b>What it means:</b> <?php echo htmlspecialchars($item["description"]); ?></p>
            <p><b>Possible symptoms:</b> <?php echo htmlspecialchars($item["symptoms"]); ?></p>
            <p><b>Care:</b> <?php echo htmlspecialchars($item["care"]); ?></p>
        </article>
        <?php endforeach; ?>
    </div>
    <p class="no-results" id="noResults">No matching eye condition found.</p>
</section>

<!-- EYE PROTECTION -->
<section class="blue-section" id="protection">
    <div class="blue-inner">
        <div class="section-heading">
            <span>PROTECT YOUR VISION</span>
            <h2>Everyday Eye Protection</h2>
            <p>Protective habits can reduce avoidable risks to your eyes.</p>
        </div>

        <div class="grid">
            <?php foreach($protection as $item): ?>
            <article class="card protection-card">
                <span class="emoji"><?php echo htmlspecialchars($item[0]); ?></span>
                <div>
                    <h3><?php echo htmlspecialchars($item[1]); ?></h3>
                    <p><?php echo htmlspecialchars($item[2]); ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CONTACT LENSES -->
<section class="section" id="contact-lenses">
    <div class="section-heading">
        <span>CONTACT LENS SAFETY</span>
        <h2>Safe Contact Lens Habits</h2>
        <p>Correct handling and cleaning help reduce the risk of eye infections.</p>
    </div>

    <div class="daily-list">
        <div class="daily-item"><span>🧼</span><div><h3>Wash and Dry Hands</h3><p>Clean your hands before handling lenses.</p></div></div>
        <div class="daily-item"><span>💧</span><div><h3>Use Proper Solution</h3><p>Use the recommended contact lens solution, not tap water or saliva.</p></div></div>
        <div class="daily-item"><span>🚿</span><div><h3>Avoid Water Exposure</h3><p>Remove lenses before swimming or showering unless your eye-care professional advises otherwise.</p></div></div>
        <div class="daily-item"><span>🌙</span><div><h3>Follow Wearing Schedule</h3><p>Do not sleep in contact lenses unless specifically prescribed for overnight use.</p></div></div>
        <div class="daily-item"><span>📅</span><div><h3>Replace on Time</h3><p>Follow the lens replacement schedule and do not extend it.</p></div></div>
        <div class="daily-item"><span>🩺</span><div><h3>Seek Help for Redness</h3><p>Remove lenses and seek prompt professional advice for pain, redness or light sensitivity.</p></div></div>
    </div>
</section>

<!-- DAILY ROUTINE -->
<section class="section" id="routine">
    <div class="section-heading">
        <span>HEALTHY LIFESTYLE</span>
        <h2>Build Your Daily Eye Care Routine</h2>
        <p>Simple habits that fit into everyday life.</p>
    </div>

    <div class="daily-list">
        <?php foreach($habits as $item): ?>
        <div class="daily-item">
            <span><?php echo htmlspecialchars($item[0]); ?></span>
            <div>
                <h3><?php echo htmlspecialchars($item[1]); ?></h3>
                <p><?php echo htmlspecialchars($item[2]); ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- MYTHS -->
<section class="blue-section">
    <div class="blue-inner">
        <div class="section-heading">
            <span>MYTHS VS FACTS</span>
            <h2>Know the Difference</h2>
            <p>Let's separate common eye-care myths from reliable information.</p>
        </div>

        <div class="myth-grid">
            <?php foreach($myths as $item): ?>
            <article class="myth-card">
                <div class="myth">MYTH</div>
                <p><?php echo htmlspecialchars($item[1]); ?></p>
                <div class="fact">FACT</div>
                <p><?php echo htmlspecialchars($item[3]); ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- WARNING SIGNS -->
<section class="section" id="emergency">
    <div class="section-heading">
        <span>IMPORTANT HEALTH INFORMATION</span>
        <h2>When Should You Seek Medical Help?</h2>
        <p>Do not ignore sudden or severe changes in your vision.</p>
    </div>

    <div class="emergency">
        <h3>🚨 Seek urgent eye-care attention if you experience:</h3>
        <ul>
            <li>Sudden loss of vision or a sudden major change in vision.</li>
            <li>Severe eye pain.</li>
            <li>New flashes of light or a sudden increase in floaters.</li>
            <li>A dark curtain or shadow appearing across your vision.</li>
            <li>Eye injury or chemical exposure.</li>
            <li>Sudden double vision or severe redness with pain.</li>
        </ul>
        <p style="margin-top:14px">
            Do not wait for a home remedy or online assessment.
            Seek urgent medical attention.
        </p>
    </div>
</section>

<!-- FAQ -->
<section class="section" id="faq">
    <div class="section-heading">
        <span>FREQUENTLY ASKED QUESTIONS</span>
        <h2>Eye Care FAQs</h2>
        <p>Answers to common questions about eye wellness.</p>
    </div>

    <div class="faq-list">
        <?php foreach($faqs as $faq): ?>
        <details>
            <summary><?php echo htmlspecialchars($faq["q"]); ?></summary>
            <p><?php echo htmlspecialchars($faq["a"]); ?></p>
        </details>
        <?php endforeach; ?>
    </div>
</section>

<!-- ALL INFORMATION IS PROVIDED DIRECTLY ON THIS PAGE -->

<!-- DISCLAIMER -->
<div class="disclaimer">
    <strong>Medical Disclaimer:</strong>
    VisionVault provides educational information only. It is not a
    medical diagnostic tool and cannot identify, prevent or cure eye
    diseases. Food, vitamins and eye exercises do not replace prescribed
    treatment, glasses or professional eye examinations. Consult a
    qualified eye-care professional for personal medical advice.
</div>

</main>

<!-- FOOTER -->
<footer class="footer">
    <a href="index.php" class="footer-logo">👁 Vision<span>Vault</span></a>
    <p>Smart Digital Health & Eye Care Assistance</p>

    <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="index.php#features">Features</a>
        <a href="eye_exercise.php">Eye Exercise</a>
        <a href="ai_eye_monitor.php">AI Monitoring</a>
        <a href="eye_dashboard.php">Dashboard</a>
    </div>

    <div class="footer-bottom">
        © <?php echo $year; ?> VisionVault. All Rights Reserved.
    </div>
</footer>

<script>
const conditionSearch = document.getElementById("conditionSearch");
const conditionCards = document.querySelectorAll(".condition-card");
const noResults = document.getElementById("noResults");

conditionSearch.addEventListener("input", function () {
    const query = this.value.toLowerCase().trim();
    let visibleCount = 0;

    conditionCards.forEach(function(card) {
        const text = card.innerText.toLowerCase();
        const matches = text.includes(query);

        card.style.display = matches ? "" : "none";

        if (matches) {
            visibleCount++;
        }
    });

    noResults.style.display = visibleCount === 0 ? "block" : "none";
});
</script>

</body>
</html>
