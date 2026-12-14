<?php
$pageTitle = 'Bio-data';
$activePage = 'biodata';
require __DIR__ . '/includes/header.php';
?>
<section class="container page-heading">
    <p class="eyebrow">PERSONAL AND ACADEMIC PROFILE</p>
    <div class="heading-row">
        <div>
            <h1>Bio-data</h1>
            <p>A simple summary of the information provided in my resume.</p>
        </div>
        <button class="button secondary-button" type="button" onclick="window.print()">Print</button>
    </div>
</section>
<section class="container biodata-sheet">
    <div class="biodata-title">
        <h2>Divith M</h2>
        <p>Computer Science Engineer | Full-Stack Developer</p>
    </div>

    <section class="biodata-section">
        <h3>Contact Details</h3>
        <dl class="details-grid">
            <div><dt>Email</dt><dd><a href="mailto:divith2006@gmail.com">divith2006@gmail.com</a></dd></div>
            <div><dt>Mobile</dt><dd><a href="tel:+918431524342">+91 8431524342</a></dd></div>
            <div class="wide-detail"><dt>LinkedIn</dt><dd><a href="https://linkedin.com/in/divith-mahendra-a7850b329" target="_blank" rel="noopener noreferrer">linkedin.com/in/divith-mahendra-a7850b329</a></dd></div>
        </dl>
    </section>

    <section class="biodata-section">
        <h3>Educational Qualifications</h3>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Qualification</th><th>Institution</th><th>Duration</th><th>Result</th></tr></thead>
                <tbody>
                    <tr><td>B.E. — Computer Science</td><td>Bangalore Institute of Technology</td><td>Aug 2024 – Aug 2028</td><td>8.5 CGPA</td></tr>
                    <tr><td>PCMB</td><td>Vidya Mandir Pre University College</td><td>Aug 2022 – Aug 2024</td><td>92.83%</td></tr>
                    <tr><td>1st – 10th Grade</td><td>Poorna Prajna Education Centre</td><td>April 2012 – April 2022</td><td>98.4%</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="biodata-section">
        <h3>Technical Skills</h3>
        <dl class="details-grid">
            <div><dt>Languages</dt><dd>Java, C, Python</dd></div>
            <div><dt>Frontend</dt><dd>HTML5, JavaScript, CSS</dd></div>
            <div><dt>Backend</dt><dd>Basic REST APIs, Node.js (basics)</dd></div>
            <div><dt>Database</dt><dd>SQL (basic), Relational DB concepts</dd></div>
            <div><dt>AI / ML</dt><dd>AI Model Integration, Monitoring Systems</dd></div>
            <div><dt>Tools</dt><dd>GitHub, VS Code</dd></div>
        </dl>
    </section>

    <section class="biodata-section">
        <h3>Project</h3>
        <h4>Elderly Monitoring AI</h4>
        <p>Developed an AI-driven real-time monitoring solution to observe daily activities and health-related patterns of elderly individuals. The system includes intelligent alerts for falls, unusual movements and emergency situations.</p>
    </section>

    <p class="note">This bio-data includes details available in the supplied resume. Date of birth, gender, residential address and other personal particulars were not included in the source resume and have therefore not been assumed.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
