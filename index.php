<?php
$pageTitle = 'Home';
$activePage = 'home';
require __DIR__ . '/includes/header.php';
?>
<section class="container intro-section">
    <p class="eyebrow">PERSONAL PORTFOLIO</p>
    <h1>Divith M</h1>
    <h2>Computer Science Engineer <span class="separator">|</span> Full-Stack Developer</h2>
    <p class="intro-text">I am pursuing a Bachelor of Engineering in Computer Science at Bangalore Institute of Technology. My technical skills include Java, C, Python, web technologies, basic backend development, SQL and AI / ML integration.</p>
    <div class="contact-line">
        <a href="mailto:divith2006@gmail.com">divith2006@gmail.com</a>
        <span>+91 8431524342</span>
        <a href="https://linkedin.com/in/divith-mahendra-a7850b329" target="_blank" rel="noopener noreferrer">LinkedIn Profile</a>
    </div>
    <div class="button-row">
        <a class="button primary-button" href="resume.php">View Resume</a>
        <a class="button secondary-button" href="biodata.php">View Bio-data</a>
    </div>
</section>

<section class="container content-section">
    <div class="section-heading">
        <p class="eyebrow">PORTFOLIO</p>
        <h2>Explore the website</h2>
    </div>
    <div class="simple-grid">
        <article class="simple-card">
            <h3>Resume</h3>
            <p>Academic education, technical skills, project experience, achievements and strengths.</p>
            <a href="resume.php">View resume &rarr;</a>
        </article>
        <article class="simple-card">
            <h3>Bio-data</h3>
            <p>A structured summary of the personal, academic and professional details available in my resume.</p>
            <a href="biodata.php">View bio-data &rarr;</a>
        </article>
        <article class="simple-card">
            <h3>Online Registration</h3>
            <p>A sample application form with client-side and PHP server-side validation.</p>
            <a href="registration.php">Open registration &rarr;</a>
        </article>
    </div>
</section>

<section class="container content-section about-section">
    <div class="section-heading">
        <p class="eyebrow">PROJECT HIGHLIGHT</p>
        <h2>Elderly Monitoring AI</h2>
    </div>
    <p>Developed an AI-driven real-time monitoring solution to observe the daily activities and health-related patterns of elderly individuals. The project includes intelligent alerts to notify caregivers when falls, unusual movements or emergency situations are detected.</p>
    <p class="technology-line"><strong>Technologies:</strong> Python · AI / ML · Sensor Integration</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
