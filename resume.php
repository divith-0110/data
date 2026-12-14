<?php
$pageTitle = 'Resume';
$activePage = 'resume';
require __DIR__ . '/includes/header.php';
?>
<section class="container page-heading">
    <p class="eyebrow">PROFESSIONAL PROFILE</p>
    <div class="heading-row">
        <div>
            <h1>Resume</h1>
            <p>Education, skills, project experience and achievements.</p>
        </div>
        <button class="button secondary-button" type="button" onclick="window.print()">Print / Save as PDF</button>
    </div>
</section>
<section class="container resume-layout">
    <aside class="resume-contact">
        <h2>Divith M</h2>
        <p class="muted">Computer Science Engineer<br>Full-Stack Developer</p>
        <hr>
        <h3>Contact</h3>
        <p><strong>Email</strong><br><a href="mailto:divith2006@gmail.com">divith2006@gmail.com</a></p>
        <p><strong>Phone</strong><br><a href="tel:+918431524342">+91 8431524342</a></p>
        <p><strong>LinkedIn</strong><br><a href="https://linkedin.com/in/divith-mahendra-a7850b329" target="_blank" rel="noopener noreferrer">linkedin.com/in/divith-mahendra-a7850b329</a></p>
    </aside>
    <div class="resume-content">
        <section class="resume-section">
            <h2>Academic Education</h2>
            <div class="education-item">
                <div class="item-heading"><h3>B.E. in Computer Science</h3><span>Aug 2024 – Aug 2028</span></div>
                <p class="institution">Bangalore Institute of Technology</p>
                <p class="result">8.5 CGPA</p>
            </div>
            <div class="education-item">
                <div class="item-heading"><h3>PCMB</h3><span>Aug 2022 – Aug 2024</span></div>
                <p class="institution">Vidya Mandir Pre University College</p>
                <p class="result">92.83%</p>
            </div>
            <div class="education-item">
                <div class="item-heading"><h3>1st – 10th Grade</h3><span>April 2012 – April 2022</span></div>
                <p class="institution">Poorna Prajna Education Centre</p>
                <p class="result">98.4%</p>
            </div>
        </section>

        <section class="resume-section">
            <h2>Technical Skills</h2>
            <div class="skills-list">
                <p><strong>Languages</strong><span>Java · C · Python</span></p>
                <p><strong>Frontend</strong><span>HTML5 · JavaScript · CSS</span></p>
                <p><strong>Backend</strong><span>Basic REST APIs · Node.js (basics)</span></p>
                <p><strong>Database</strong><span>SQL (basic) · Relational DB concepts</span></p>
                <p><strong>AI / ML</strong><span>AI Model Integration · Monitoring Systems</span></p>
                <p><strong>Tools</strong><span>GitHub · VS Code</span></p>
            </div>
        </section>

        <section class="resume-section">
            <h2>Projects</h2>
            <div class="project-item">
                <h3>Elderly Monitoring AI</h3>
                <p class="technology-line"><strong>Technologies:</strong> Python · AI / ML · Sensor Integration</p>
                <ul>
                    <li>Developed an AI-driven real-time monitoring solution to observe the daily activities and health-related patterns of elderly individuals.</li>
                    <li>Implemented intelligent alert systems to immediately notify caregivers when falls, unusual movements or emergency situations are detected.</li>
                    <li>Showcased the potential of AI and sensor-based technologies in improving elderly safety, independent living and overall well-being.</li>
                </ul>
            </div>
        </section>

        <section class="resume-section">
            <h2>Achievements &amp; Certifications</h2>
            <ul>
                <li>Python Fundamentals — Infosys Springboard, June 2025.</li>
                <li>Getting Started with Artificial Intelligence — IBM SkillBuild.</li>
                <li>Google Cloud: Data Analytics.</li>
                <li>Agentic AI Workshop — Collaboration with Paytm.</li>
                <li>Currently pursuing: Google Deep Learning.</li>
            </ul>
        </section>

        <section class="resume-section">
            <h2>Key Strengths</h2>
            <ul class="strength-list">
                <li><strong>Adaptability and Continuous Learning:</strong> Quickly understands and adopts new technologies, tools and frameworks to work effectively in changing environments.</li>
                <li><strong>AI-Based Analytical Thinking:</strong> Leverages artificial intelligence and machine learning concepts to develop solutions for practical, real-world problems.</li>
                <li><strong>Innovation with Social Impact:</strong> Driven to build meaningful technological solutions that create positive change, particularly in community welfare.</li>
            </ul>
        </section>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
