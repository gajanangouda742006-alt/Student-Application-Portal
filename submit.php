
<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}

function getValue($field) {
    return trim($_POST[$field] ?? "");
}

function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

$name = getValue("name");
$dob = getValue("dob");
$email = getValue("email");
$mobile = getValue("mobile");
$gender = getValue("gender");
$course = getValue("course");
$qualification = getValue("qualification");
$marks = getValue("marks");
$city = getValue("city");
$address = getValue("address");

$errors = [];

if (!$name || !$dob || !$email || !$mobile || !$gender || !$course || !$qualification || !$address) {
    $errors[] = "Please fill all required fields.";
}

if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if ($mobile && !preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}

if (!isset($_POST["confirm"])) {
    $errors[] = "Please confirm your information.";
}
?>

<div class="result-container">

<?php if ($errors): ?>

    <h2>Application Error</h2>
    <p class="subtitle">Please correct the following errors.</p>

    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?php echo safe($error); ?></p>
        <?php endforeach; ?>
    </div>

    <div class="button-group">
        <button type="button" class="edit-btn" onclick="editApplication()">
            Return to Form
        </button>
    </div>

<?php else: ?>

    <div class="success-icon">&#10003;</div>

    <h2>Application Submitted Successfully!</h2>

    <p class="subtitle">
        Your student application details are displayed below.
        Please review them carefully.
    </p>

    <h3>Personal Information</h3>

    <div class="details">
        <div class="detail-box">
            <strong>Full Name</strong>
            <span><?php echo safe($name); ?></span>
        </div>

        <div class="detail-box">
            <strong>Date of Birth</strong>
            <span><?php echo safe($dob); ?></span>
        </div>

        <div class="detail-box">
            <strong>Email Address</strong>
            <span><?php echo safe($email); ?></span>
        </div>

        <div class="detail-box">
            <strong>Mobile Number</strong>
            <span><?php echo safe($mobile); ?></span>
        </div>

        <div class="detail-box">
            <strong>Gender</strong>
            <span><?php echo safe($gender); ?></span>
        </div>

        <div class="detail-box">
            <strong>City</strong>
            <span><?php echo $city ? safe($city) : "Not provided"; ?></span>
        </div>

        <div class="detail-box full">
            <strong>Address</strong>
            <span><?php echo safe($address); ?></span>
        </div>
    </div>

    <h3>Education Information</h3>

    <div class="details">
        <div class="detail-box">
            <strong>Course</strong>
            <span><?php echo safe($course); ?></span>
        </div>

        <div class="detail-box">
            <strong>Qualification</strong>
            <span><?php echo safe($qualification); ?></span>
        </div>

        <div class="detail-box">
            <strong>Marks / Percentage</strong>
            <span><?php echo $marks ? safe($marks) : "Not provided"; ?></span>
        </div>
    </div>

    <div class="button-group">
        <button type="button" class="print-btn" onclick="window.print()">
            Print / Download PDF
        </button>

        <button type="button" class="edit-btn" onclick="editApplication()">
            Edit Application
        </button>

        <button type="button" class="new-btn" onclick="fillAnotherForm()">
            Fill Another Form
        </button>

        <button type="button" class="close-btn" onclick="closePage()">
            Close Page
        </button>
    </div>

    <footer>Student Application Portal</footer>

<?php endif; ?>

</div>
