<?php
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registration.php');
    exit;
}

$fields = ['full_name', 'email', 'phone', 'dob', 'gender', 'course', 'address', 'city', 'state'];
$data = [];
foreach ($fields as $field) {
    $data[$field] = trim((string) ($_POST[$field] ?? ''));
}

$errors = [];
if (strlen($data['full_name']) < 3 || strlen($data['full_name']) > 80) {
    $errors[] = 'Full name must contain between 3 and 80 characters.';
}
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if (!preg_match('/^[0-9]{10}$/', $data['phone'])) {
    $errors[] = 'Mobile number must contain exactly 10 digits.';
}
$dob = DateTime::createFromFormat('Y-m-d', $data['dob']);
if (!$dob || $dob->format('Y-m-d') !== $data['dob'] || $dob > new DateTime('today')) {
    $errors[] = 'Enter a valid date of birth that is not in the future.';
}
$allowedGenders = ['Female', 'Male', 'Non-binary', 'Prefer not to say'];
if (!in_array($data['gender'], $allowedGenders, true)) {
    $errors[] = 'Select a valid gender option.';
}
$allowedCourses = ['Bachelor of Engineering (BE)', 'Bachelor of Technology (BTech)', 'Master of Computer Applications (MCA)', 'Other'];
if (!in_array($data['course'], $allowedCourses, true)) {
    $errors[] = 'Select a valid course.';
}
if ($data['address'] === '' || strlen($data['address']) > 250) {
    $errors[] = 'Enter a valid address of no more than 250 characters.';
}
if ($data['city'] === '' || strlen($data['city']) > 60) {
    $errors[] = 'Enter a city of no more than 60 characters.';
}
if ($data['state'] === '' || strlen($data['state']) > 60) {
    $errors[] = 'Enter a state of no more than 60 characters.';
}
if (($_POST['terms'] ?? '') !== 'yes') {
    $errors[] = 'Please confirm that the information entered is correct.';
}

$pageTitle = empty($errors) ? 'Submission Successful' : 'Submission Error';
$activePage = 'registration';
require __DIR__ . '/includes/header.php';
?>
<section class="container result-container">
    <?php if (!empty($errors)): ?>
        <h1>Submission could not be completed</h1>
        <p>Please correct the following details:</p>
        <ul class="error-list">
            <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
        </ul>
        <a class="button primary-button" href="registration.php">Return to Form</a>
    <?php else: ?>
        <p class="eyebrow">FORM SUBMITTED</p>
        <h1>Thank you, <?= e($data['full_name']) ?>.</h1>
        <p>Your information was validated successfully. The details you submitted are shown below.</p>
        <div class="confirmation-box">
            <dl class="details-grid">
                <div><dt>Full Name</dt><dd><?= e($data['full_name']) ?></dd></div>
                <div><dt>Email</dt><dd><?= e($data['email']) ?></dd></div>
                <div><dt>Mobile</dt><dd><?= e($data['phone']) ?></dd></div>
                <div><dt>Date of Birth</dt><dd><?= e($dob->format('d M Y')) ?></dd></div>
                <div><dt>Gender</dt><dd><?= e($data['gender']) ?></dd></div>
                <div><dt>Course</dt><dd><?= e($data['course']) ?></dd></div>
                <div class="wide-detail"><dt>Address</dt><dd><?= nl2br(e($data['address'])) ?></dd></div>
                <div><dt>City</dt><dd><?= e($data['city']) ?></dd></div>
                <div><dt>State</dt><dd><?= e($data['state']) ?></dd></div>
            </dl>
        </div>
        <div class="button-row">
            <button class="button secondary-button" type="button" onclick="window.print()">Print Confirmation</button>
            <a class="button primary-button" href="index.php">Back to Home</a>
        </div>
        <p class="note">This assignment demo displays the submitted information. It does not save form submissions to a database.</p>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
