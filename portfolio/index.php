<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Neithan Deniel B. Gula | Portfolio</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;600;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <header class="hero">
        <div class="hero-copy">
            <div class="hero-nav">
                <nav>Neithan.Dev // <span id="currentYear"></span></nav>
                <a class="availability" href="#contact"><span class="pulse-dot"></span>Available for Inquiries</a>
            </div>
            <h1>LOGIC<br>MEETS<br><span>MOTION.</span></h1>
            <div class="quote"><p id="personalTagline">"I build the engines that make the web run and the games play."</p></div>
            <div class="identity">
                <div class="identity-label"><span></span><p id="personalName">Neithan Deniel B. Gula</p></div>
                <div class="education-card">
                    <div class="pulse-dot"></div>
                    <div>
                        <p class="eyebrow">Education</p>
                        <h4 id="personalSchool">Western Mindanao State University</h4>
                        <p id="personalCourse">College of Computing Studies</p>
                    </div>
                </div>
                <button class="pixel-character" id="catEntrance" type="button" aria-label="Secret entrance">
                    <img src="images/pixel-char.gif" alt="">
                </button>
            </div>
        </div>
        <div class="hero-side">
            <div class="profile-panel">
                <div class="profile-frame"><img id="personalPhoto" src="images/me.jpg" alt="Neithan Profile"></div>
            </div>
            <div class="skills-panel">
                <div class="section-heading"><h3>Skill Stats <small>/ Scroll -&gt;</small></h3><strong>XP</strong></div>
                <div id="skillsContainer" class="skills-scroll"></div>
            </div>
        </div>
    </header>

    <section id="work" class="projects-section">
        <div class="content-width">
            <h2 class="watermark">WORKS</h2>
            <h2 class="section-title">Selected Projects<span></span></h2>
            <div id="projectsContainer"></div>
        </div>
    </section>

    <footer id="contact"><div class="content-width footer-content">
        <div><p class="eyebrow">Contact</p><a class="cms-entrance" id="contactName" href="../cms/index.php" aria-disabled="true" tabindex="-1">Let's build something.</a></div>
        <div id="contactLinks" class="contact-links" aria-label="Contact links"></div>
    </div></footer>
    <script src="portfolio.js"></script>
</body>
</html>
