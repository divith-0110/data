<?php
$pageTitle = 'Registration';
$activePage = 'registration';
require __DIR__ . '/includes/header.php';
?>
<section class="container page-heading">
    <p class="eyebrow">ONLINE APPLICATION</p>
    <h1>Registration Form</h1>
    <p>Enter the required details and submit the form to view the confirmation.</p>
</section>
<section class="container form-container">
    <form id="registrationForm" action="submit.php" method="POST" novalidate>
        <h2>Applicant Information</h2>
        <div class="form-grid">
            <div class="form-field full-width">
                <label for="full_name">Full Name <span>*</span></label>
                <input type="text" id="full_name" name="full_name" required minlength="3" maxlength="80" autocomplete="name">
            </div>
            <div class="form-field">
                <label for="email">Email Address <span>*</span></label>
                <input type="email" id="email" name="email" required maxlength="120" autocomplete="email">
            </div>
            <div class="form-field">
                <label for="phone">Mobile Number <span>*</span></label>
                <input type="tel" id="phone" name="phone" required pattern="[0-9]{10}" maxlength="10" inputmode="numeric" autocomplete="tel">
            </div>
            <div class="form-field">
                <label for="dob">Date of Birth <span>*</span></label>
                <input type="date" id="dob" name="dob" required>
            </div>
            <div class="form-field">
                <label for="gender">Gender <span>*</span></label>
                <select id="gender" name="gender" required>
                    <option value="">Select</option>
                    <option>Female</option>
                    <option>Male</option>
                    <option>Non-binary</option>
                    <option>Prefer not to say</option>
                </select>
            </div>
            <div class="form-field full-width">
                <label for="course">Course <span>*</span></label>
                <select id="course" name="course" required>
                    <option value="">Select course</option>
                    <option>Bachelor of Engineering (BE)</option>
                    <option>Bachelor of Technology (BTech)</option>
                    <option>Master of Computer Applications (MCA)</option>
                    <option>Other</option>
                </select>
            </div>
            <div class="form-field full-width">
                <label for="address">Address <span>*</span></label>
                <textarea id="address" name="address" rows="3" maxlength="250" required></textarea>
            </div>
            <div class="form-field">
                <label for="city">City <span>*</span></label>
                <input type="text" id="city" name="city" required maxlength="60">
            </div>
            <div class="form-field">
                <label for="state">State <span>*</span></label>
                <input type="text" id="state" name="state" required maxlength="60">
            </div>
        </div>
        <label class="terms"><input type="checkbox" name="terms" value="yes" required> I confirm that the information entered is correct. <span>*</span></label>
        <p class="form-error" id="formError" role="alert" aria-live="polite"></p>
        <button class="button primary-button" type="submit">Submit Form</button>
    </form>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
