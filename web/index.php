
<?php
require 'includes/lib.php';

$currentUser = user();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AI Freelance Hub | Connect. Create. Grow.</title>

<link rel="stylesheet" href="assets/style.css">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: #ffffff;
    color: #17233f;
}

a {
    text-decoration: none;
}

.container {
    width: 90%;
    max-width: 1200px;
    margin: auto;
}

/* NAVBAR */

.navbar {
    background: #fff;
    border-bottom: 1px solid #edf0f7;
    position: sticky;
    top: 0;
    z-index: 100;
}

.nav-inner {
    min-height: 78px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.logo {
    font-size: 21px;
    font-weight: 800;
    color: #263c91;
}

.logo span {
    color: #7656e8;
}

.nav-links {
    display: flex;
    align-items: center;
    gap: 30px;
}

.nav-links a {
    color: #53617b;
    font-size: 14px;
    font-weight: 600;
}

.nav-links a:hover {
    color: #4567e8;
}

.nav-actions {
    display: flex;
    align-items: center;
    gap: 12px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 22px;
    border-radius: 9px;
    font-size: 14px;
    font-weight: 700;
    transition: .25s;
}

.btn-primary {
    background: linear-gradient(120deg,#4567e8,#7656e8);
    color: white;
    box-shadow: 0 7px 18px rgba(69,103,232,.18);
}

.btn-primary:hover {
    transform: translateY(-3px);
    color: white;
}

.btn-outline {
    border: 1px solid #dfe4f0;
    color: #34446d;
}

.btn-outline:hover {
    border-color: #4567e8;
    color: #4567e8;
}

/* HERO */

.hero {
    padding: 95px 0 85px;
    background:
        radial-gradient(circle at 85% 20%,#e9eaff,transparent 32%),
        linear-gradient(120deg,#f7f9ff,#ffffff);
    overflow: hidden;
}

.hero-grid {
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    gap: 60px;
}

.eyebrow {
    display: inline-block;
    color: #536de0;
    background: #edf0ff;
    padding: 8px 15px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 22px;
}

.hero h1 {
    font-size: clamp(38px,5vw,60px);
    line-height: 1.12;
    font-weight: 800;
    letter-spacing: -2px;
    margin-bottom: 22px;
    color: #19294c;
}

.hero h1 span {
    color: #6559e8;
}

.hero p {
    max-width: 560px;
    color: #73809a;
    font-size: 16px;
    line-height: 1.9;
    margin-bottom: 30px;
}

.hero-buttons {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
}

.hero-note {
    margin-top: 23px;
    color: #8b95a9;
    font-size: 12px;
}

/* HERO VISUAL */

.hero-visual {
    min-height: 390px;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}

.visual-main {
    width: 100%;
    max-width: 420px;
    background: white;
    padding: 30px;
    border-radius: 22px;
    box-shadow: 0 25px 70px rgba(45,64,130,.13);
    border: 1px solid #edf0fa;
    position: relative;
    z-index: 2;
}

.visual-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
}

.visual-top b {
    font-size: 17px;
}

.online {
    color: #168b5b;
    background: #e8f8ef;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.project-item {
    padding: 16px;
    background: #f7f8ff;
    border: 1px solid #edf0fb;
    border-radius: 13px;
    margin-bottom: 13px;
}

.project-item b {
    display: block;
    font-size: 14px;
    margin-bottom: 6px;
}

.project-item small {
    color: #8792a8;
}

.project-tags {
    display: flex;
    gap: 7px;
    margin-top: 11px;
    flex-wrap: wrap;
}

.project-tags span {
    background: #eceeff;
    color: #5368d6;
    font-size: 10px;
    font-weight: 700;
    padding: 5px 9px;
    border-radius: 6px;
}

.visual-bottom {
    margin-top: 20px;
    padding: 15px;
    background: linear-gradient(120deg,#536fe5,#8060e8);
    border-radius: 12px;
    color: white;
    text-align: center;
    font-weight: 700;
    font-size: 13px;
}

.float-card {
    position: absolute;
    background: white;
    padding: 15px 18px;
    border-radius: 13px;
    box-shadow: 0 12px 35px rgba(35,50,100,.12);
    font-size: 12px;
    font-weight: 700;
    z-index: 3;
}

.float-one {
    top: 20px;
    right: -5px;
    color: #4c62d9;
}

.float-two {
    bottom: 15px;
    left: -10px;
    color: #159263;
}

/* SECTION */

.section {
    padding: 85px 0;
}

.section-heading {
    text-align: center;
    max-width: 650px;
    margin: 0 auto 45px;
}

.section-heading h2 {
    font-size: 34px;
    font-weight: 800;
    margin-bottom: 13px;
    color: #1c2c50;
}

.section-heading p {
    color: #8290a8;
    line-height: 1.8;
    font-size: 14px;
}

/* FEATURES */

.features {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 22px;
}

.feature-card {
    padding: 30px;
    border: 1px solid #e9edf6;
    border-radius: 17px;
    background: white;
    transition: .25s;
}

.feature-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 15px 35px rgba(40,60,120,.08);
    border-color: #d9dfff;
}

.feature-icon {
    width: 52px;
    height: 52px;
    display: grid;
    place-items: center;
    background: #edf0ff;
    color: #536de0;
    font-size: 25px;
    border-radius: 14px;
    margin-bottom: 20px;
}

.feature-card h3 {
    font-size: 18px;
    margin-bottom: 12px;
}

.feature-card p {
    color: #8390a7;
    font-size: 13px;
    line-height: 1.8;
}

/* HOW IT WORKS */

.how-section {
    background: #f7f8ff;
}

.steps {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 25px;
}

.step {
    text-align: center;
    padding: 28px;
}

.step-number {
    width: 55px;
    height: 55px;
    margin: 0 auto 20px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: linear-gradient(135deg,#536fe5,#8060e8);
    color: white;
    font-size: 21px;
    font-weight: 800;
}

.step h3 {
    margin-bottom: 10px;
    font-size: 17px;
}

.step p {
    color: #8490a7;
    font-size: 13px;
    line-height: 1.8;
}

/* CTA */

.cta {
    padding: 75px 30px;
    text-align: center;
    border-radius: 22px;
    background: linear-gradient(120deg,#263f9c,#7455dc);
    color: white;
}

.cta h2 {
    font-size: 34px;
    margin-bottom: 15px;
}

.cta p {
    color: #e1e5ff;
    margin-bottom: 25px;
    line-height: 1.8;
}

.cta .btn {
    background: white;
    color: #4e5ed1;
}

/* FOOTER */

.footer {
    margin-top: 85px;
    padding: 55px 0 25px;
    background: #17264b;
    color: #c7d1ed;
}

.footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 35px;
    margin-bottom: 35px;
}

.footer h3 {
    color: white;
    margin-bottom: 16px;
}

.footer p {
    color: #aab8d8;
    font-size: 13px;
    line-height: 1.9;
    max-width: 380px;
}

.footer a {
    display: block;
    color: #b9c6e4;
    font-size: 13px;
    margin: 10px 0;
}

.footer a:hover {
    color: white;
}

.copyright {
    border-top: 1px solid rgba(255,255,255,.12);
    padding-top: 22px;
    text-align: center;
    color: #91a1c6;
    font-size: 12px;
}

/* RESPONSIVE */

@media(max-width:900px) {
    .hero-grid {
        grid-template-columns: 1fr;
        gap: 35px;
    }

    .hero-visual {
        min-height: 400px;
    }

    .features,
    .steps {
        grid-template-columns: repeat(2,1fr);
    }
}

@media(max-width:650px) {
    .nav-inner {
        padding: 16px 0;
        flex-wrap: wrap;
    }

    .nav-links {
        order: 3;
        width: 100%;
        justify-content: center;
        gap: 18px;
    }

    .nav-links a {
        font-size: 12px;
    }

    .nav-actions {
        gap: 6px;
    }

    .nav-actions .btn {
        padding: 9px 12px;
        font-size: 12px;
    }

    .hero {
        padding: 65px 0;
    }

    .hero h1 {
        font-size: 40px;
    }

    .hero-visual {
        min-height: 350px;
    }

    .visual-main {
        padding: 20px;
    }

    .float-one {
        right: 0;
    }

    .float-two {
        left: 0;
    }

    .features,
    .steps,
    .footer-grid {
        grid-template-columns: 1fr;
    }

    .section {
        padding: 60px 0;
    }

    .section-heading h2,
    .cta h2 {
        font-size: 27px;
    }
}
</style>
</head>

<body>

<!-- NAVIGATION -->

<header class="navbar">
    <div class="container nav-inner">

        <a href="index.php" class="logo">
            ✦ AI Freelance <span>Hub</span>
        </a>

        <nav class="nav-links">
            <a href="index.php">Home</a>
            <a href="#features">Features</a>
            <a href="#how-it-works">How It Works</a>
            <a href="#about">About</a>
        </nav>

        <div class="nav-actions">

            <?php if ($currentUser): ?>

                <a href="dashboard.php" class="btn btn-primary">
                    Dashboard →
                </a>

            <?php else: ?>

                <a href="login.php" class="btn btn-outline">
                    Login
                </a>

                <a href="register.php" class="btn btn-primary">
                    Get Started
                </a>

            <?php endif; ?>

        </div>
    </div>
</header>


<!-- HERO SECTION -->

<section class="hero">
    <div class="container hero-grid">

        <div>

            <span class="eyebrow">
                ✦ AI POWERED FREELANCING PLATFORM
            </span>

            <h1>
                Connect Talent.<br>
                Create <span>Success.</span>
            </h1>

            <p>
                Welcome to AI Freelance Hub, a platform designed
                to connect talented freelancers with businesses.
                Discover opportunities, collaborate on projects
                and grow your professional journey.
            </p>

            <div class="hero-buttons">

                <?php if ($currentUser): ?>

                    <a href="dashboard.php" class="btn btn-primary">
                        Go to Dashboard →
                    </a>

                <?php else: ?>

                    <a href="register.php" class="btn btn-primary">
                        Join Our Platform →
                    </a>

                    <a href="login.php" class="btn btn-outline">
                        Explore Your Account
                    </a>

                <?php endif; ?>

            </div>

            <div class="hero-note">
                A smarter way to connect, collaborate and grow.
            </div>

        </div>


        <!-- HERO VISUAL -->

        <div class="hero-visual">

            <div class="float-card float-one">
                ✦ Smart Connections
            </div>

            <div class="visual-main">

                <div class="visual-top">
                    <b>Project Opportunities</b>
                    <span class="online">● Platform</span>
                </div>

                <div class="project-item">
                    <b>AI Automation Development</b>
                    <small>Technology & Development</small>

                    <div class="project-tags">
                        <span>Python</span>
                        <span>AI</span>
                        <span>Automation</span>
                    </div>
                </div>

                <div class="project-item">
                    <b>Web Application Development</b>
                    <small>Web Development</small>

                    <div class="project-tags">
                        <span>PHP</span>
                        <span>MySQL</span>
                        <span>Web</span>
                    </div>
                </div>

                <div class="project-item">
                    <b>Data Analytics Solutions</b>
                    <small>Data & Analytics</small>

                    <div class="project-tags">
                        <span>Python</span>
                        <span>Analytics</span>
                        <span>Data</span>
                    </div>
                </div>

                <div class="visual-bottom">
                    Your Next Opportunity Starts Here ✦
                </div>

            </div>

            <div class="float-card float-two">
                ✓ Build Your Future
            </div>

        </div>

    </div>
</section>


<!-- FEATURES -->

<section class="section" id="features">

    <div class="container">

        <div class="section-heading">
            <h2>Everything You Need to Succeed</h2>

            <p>
                Discover powerful features designed to make
                freelancing and project management easier.
            </p>
        </div>

        <div class="features">

            <div class="feature-card">
                <div class="feature-icon">⌕</div>

                <h3>Find Opportunities</h3>

                <p>
                    Discover projects that match your skills
                    and professional interests.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">♙</div>

                <h3>Connect with Talent</h3>

                <p>
                    Connect businesses with talented
                    freelancers and professionals.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">⚙</div>

                <h3>Manage Projects</h3>

                <p>
                    Organise project activities and manage
                    your professional work efficiently.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">▤</div>

                <h3>Track Your Work</h3>

                <p>
                    Keep track of your projects and
                    monitor your work progress.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">◈</div>

                <h3>Secure Accounts</h3>

                <p>
                    Access your personal workspace through
                    secure account authentication.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">▥</div>

                <h3>Reports & Insights</h3>

                <p>
                    Access useful information and reports
                    to support project management.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- HOW IT WORKS -->

<section class="section how-section" id="how-it-works">

    <div class="container">

        <div class="section-heading">
            <h2>How It Works</h2>

            <p>
                Start your journey with AI Freelance Hub
                in three simple steps.
            </p>
        </div>

        <div class="steps">

            <div class="step">
                <div class="step-number">01</div>

                <h3>Create Your Account</h3>

                <p>
                    Register as a freelancer or client
                    and become part of our platform.
                </p>
            </div>

            <div class="step">
                <div class="step-number">02</div>

                <h3>Discover Opportunities</h3>

                <p>
                    Explore projects, connect with
                    professionals and find opportunities.
                </p>
            </div>

            <div class="step">
                <div class="step-number">03</div>

                <h3>Collaborate & Grow</h3>

                <p>
                    Work on projects, manage activities
                    and develop your professional journey.
                </p>
            </div>

        </div>

    </div>
</section>


<!-- ABOUT -->

<section class="section" id="about">

    <div class="container">

        <div class="cta">

            <h2>Ready to Start Your Journey?</h2>

            <p>
                Join AI Freelance Hub and discover new
                possibilities for collaboration and growth.
            </p>

            <?php if ($currentUser): ?>

                <a href="dashboard.php" class="btn">
                    Visit Dashboard →
                </a>

            <?php else: ?>

                <a href="register.php" class="btn">
                    Create Your Account →
                </a>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- FOOTER -->

<footer class="footer">

    <div class="container">

        <div class="footer-grid">

            <div>
                <h3>✦ AI Freelance Hub</h3>

                <p>
                    Connecting freelancers and businesses
                    through a smarter digital freelancing
                    experience.
                </p>
            </div>

            <div>
                <h3>Quick Links</h3>

                <a href="index.php">Home</a>
                <a href="#features">Features</a>
                <a href="#how-it-works">How It Works</a>
                <a href="#about">About</a>
            </div>

            <div>
                <h3>Account</h3>

                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            </div>

        </div>

        <div class="copyright">
            © <?= date('Y') ?> AI Freelance Hub.
            All Rights Reserved.
        </div>

    </div>

</footer>

</body>
</html>

