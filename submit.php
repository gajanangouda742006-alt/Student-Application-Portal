
<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}

// Read form values
function getValue($field) {
    return trim((string)($_POST[$field] ?? ""));
}

// Safely display submitted values
function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$name          = getValue("name");
$dob           = getValue("dob");
$email         = getValue("email");
$mobile        = getValue("mobile");
$gender        = getValue("gender");
$course        = getValue("course");
$qualification = getValue("qualification");
$marks         = getValue("marks");
$city          = getValue("city");
$address       = getValue("address");

$errors = [];

// Required field validation
if (
    $name === "" ||
    $dob === "" ||
    $email === "" ||
    $mobile === "" ||
    $gender === "" ||
    $course === "" ||
    $qualification === "" ||
    $address === ""
) {
    $errors[] = "Please fill all required fields.";
}

// Date validation
$date = DateTime::createFromFormat("!Y-m-d", $dob);

if (!$date || $date->format("Y-m-d") !== $dob) {
    $errors[] = "Please enter a valid date of birth.";
}

// Email validation
if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

// Mobile validation
if ($mobile !== "" && !preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}

// Confirmation validation
if (!isset($_POST["confirm"])) {
    $errors[] = "Please confirm your information.";
}

// Stop if validation fails
if (!empty($errors)):
?>

<div class="result-container">

    <h2>Application Error</h2>

    <p class="subtitle">Please correct the following errors.</p>

    <div class="error">
        <?php foreach ($errors as $error): ?>
            <p><?php echo safe($error); ?></p>
        <?php endforeach; ?>
    </div>

    <div class="button-group">
        <button type="button" class="edit-btn"
                onclick="editApplication()">
            Return to Form
        </button>
    </div>

</div>

<?php
exit;
endif;


// Save application to TiDB
try {

    require_once __DIR__ . "/db.php";

    $sql = "INSERT INTO applications
            (
                full_name,
                dob,
                email,
                mobile,
                gender,
                course,
                qualification,
                marks,
                city,
                address,
                declaration_accepted
            )
            VALUES
            (
                :full_name,
                :dob,
                :email,
                :mobile,
                :gender,
                :course,
                :qualification,
                :marks,
                :city,
                :address,
                :declaration_accepted
            )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":full_name" => $name,
        ":dob" => $dob,
        ":email" => $email,
        ":mobile" => $mobile,
        ":gender" => $gender,
        ":course" => $course,
        ":qualification" => $qualification,
        ":marks" => $marks !== "" ? $marks : null,
        ":city" => $city !== "" ? $city : null,
        ":address" => $address,
        ":declaration_accepted" => 1
    ]);

    // Get generated application ID
    $applicationId = $pdo->lastInsertId();

} catch (Throwable $e) {

    error_log("Application database error: " . $e->getMessage());

    http_response_code(500);
?>

<div class="result-container">

    <h2>Submission Failed</h2>

    <p class="subtitle">
        We could not save your application.
        Please try again later.
    </p>

    <div class="button-group">
        <button type="button" class="edit-btn"
                onclick="editApplication()">
            Return to Form
        </button>
    </div>

</div>

<?php
    exit;
}
?>

<!-- Successful application result -->

<div class="result-container">

    <div class="success-icon">&#10003;</div>

    <h2>Application Submitted Successfully!</h2>

    <p class="subtitle">
        Your application has been saved successfully.
        Please review your submitted details.
    </p>

    <h3>Application Information</h3>

    <div class="details">

        <div class="detail-box full">
            <strong>Application ID</strong>
            <span><?php echo safe($applicationId); ?></span>
        </div>

    </div>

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
            <span>
                <?php echo $city !== "" ? safe($city) : "Not provided"; ?>
            </span>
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
            <span>
                <?php echo $marks !== "" ? safe($marks) : "Not provided"; ?>
            </span>
        </div>

    </div>

    <div class="button-group">

        <button type="button" class="print-btn"
                onclick="window.print()">
            Print / Download PDF
        </button>

        <button type="button" class="edit-btn"
                onclick="editApplication()">
            Edit Application
        </button>

        <button type="button" class="new-btn"
                onclick="fillAnotherForm()">
            Fill Another Form
        </button>

        <button type="button" class="close-btn"
                onclick="closePage()">
            Close Page
        </button>

    </div>

    <footer>Student Application Portal</footer>

</div>
