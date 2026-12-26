
<?php
// Accept only form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit();
}

// Securely read form values
function safe($field) {
    return htmlspecialchars(
        trim($_POST[$field] ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

// Get submitted details
$name          = safe("name");
$dob           = safe("dob");
$email         = safe("email");
$mobile        = safe("mobile");
$gender        = safe("gender");
$course        = safe("course");
$qualification = safe("qualification");
$marks         = safe("marks");
$city          = safe("city");
$address       = safe("address");

// Server-side validation
$errors = [];

if (
    $name === "" || $dob === "" || $email === "" ||
    $mobile === "" || $gender === "" || $course === "" ||
    $qualification === "" || $address === ""
) {
    $errors[] = "Please fill all required fields.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}

if (!preg_match("/^[0-9]{10}$/", $mobile)) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}

if (!isset($_POST["confirm"])) {
    $errors[] = "Please confirm your information.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Application Details</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            padding: 30px 15px;
            background: linear-gradient(135deg, #667eea, #764ba2, #f093fb);
        }

        .result-container {
            max-width: 750px;
            margin: 20px auto;
            padding: 35px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.18);
        }

        .success-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #dcfce7;
            color: #16a34a;
            font-size: 35px;
        }

        h2 {
            text-align: center;
            color: #5b45b5;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        h3 {
            color: white;
            background: linear-gradient(90deg, #667eea, #764ba2);
            padding: 12px 15px;
            border-radius: 7px;
            margin: 22px 0 15px;
            font-size: 16px;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
        }

        .detail-box {
            padding: 13px;
            background: #f7f6ff;
            border: 1px solid #e8e4ff;
            border-radius: 8px;
            overflow-wrap: anywhere;
        }

        .detail-box.full {
            grid-column: 1 / -1;
        }

        .detail-box strong {
            display: block;
            color: #7654d6;
            font-size: 12px;
            margin-bottom: 6px;
        }

        .detail-box span {
            color: #333;
            font-size: 14px;
        }

        .button-group {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
            margin-top: 30px;
        }

        button, .button {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: 0.3s;
        }

        .print-btn {
            background: #16a34a;
            color: white;
        }

        .edit-btn {
            background: #667eea;
            color: white;
        }

        .new-btn {
            background: #764ba2;
            color: white;
        }

        .close-btn {
            background: #e9e9ef;
            color: #444;
        }

        button:hover, .button:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        .error {
            padding: 18px;
            background: #fff0f0;
            border: 1px solid #ffcccc;
            border-radius: 8px;
            color: #b91c1c;
            line-height: 1.8;
        }

        footer {
            text-align: center;
            margin-top: 25px;
            color: #999;
            font-size: 12px;
        }

        @media (max-width: 600px) {
            .result-container {
                padding: 22px 16px;
            }

            .details {
                grid-template-columns: 1fr;
            }

            .detail-box.full {
                grid-column: auto;
            }

            .button-group {
                flex-direction: column;
            }

            button, .button {
                width: 100%;
            }
        }

        /* Print / PDF layout */
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .result-container {
                max-width: 100%;
                margin: 0;
                padding: 10px;
                box-shadow: none;
            }

            .button-group,
            footer {
                display: none !important;
            }

            h3 {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .detail-box {
                break-inside: avoid;
            }
        }
    </style>
</head>

<body>

<div class="result-container">

    <?php if (!empty($errors)): ?>

        <h2>Application Error</h2>

        <div class="error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>

        <div class="button-group">
            <a href="index.html" class="button edit-btn">
                Return to Form
            </a>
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
                <span><?php echo $name; ?></span>
            </div>

            <div class="detail-box">
                <strong>Date of Birth</strong>
                <span><?php echo $dob; ?></span>
            </div>

            <div class="detail-box">
                <strong>Email Address</strong>
                <span><?php echo $email; ?></span>
            </div>

            <div class="detail-box">
                <strong>Mobile Number</strong>
                <span><?php echo $mobile; ?></span>
            </div>

            <div class="detail-box">
                <strong>Gender</strong>
                <span><?php echo $gender; ?></span>
            </div>

            <div class="detail-box">
                <strong>City</strong>
                <span><?php echo $city !== "" ? $city : "Not provided"; ?></span>
            </div>

            <div class="detail-box full">
                <strong>Address</strong>
                <span><?php echo $address; ?></span>
            </div>

        </div>

        <h3>Education Information</h3>

        <div class="details">

            <div class="detail-box">
                <strong>Course</strong>
                <span><?php echo $course; ?></span>
            </div>

            <div class="detail-box">
                <strong>Qualification</strong>
                <span><?php echo $qualification; ?></span>
            </div>

            <div class="detail-box">
                <strong>Marks / Percentage</strong>
                <span><?php echo $marks !== "" ? $marks : "Not provided"; ?></span>
            </div>

        </div>

        <div class="button-group">

            <button class="print-btn" onclick="window.print()">
                Print / Download PDF
            </button>

            <button class="edit-btn" onclick="editApplication()">
                Edit Application
            </button>

            <a href="index.html" class="button new-btn">
                Fill Another Form
            </a>

            <button class="close-btn" onclick="closePage()">
                Close Page
            </button>

        </div>

        <footer>
            Student Application Portal
        </footer>

    <?php endif; ?>

</div>

<script>
    function editApplication() {
        // Return focus to the original form tab.
        if (window.opener && !window.opener.closed) {
            window.opener.focus();
            window.close();
        } else {
            alert("Please return to your original form tab to edit your details.");
        }
    }

    function closePage() {
        window.close();

        // Browsers may block closing tabs not opened by JavaScript.
        setTimeout(function () {
            if (!window.closed) {
                alert("Your browser does not allow this page to close automatically. Please close this tab manually.");
            }
        }, 300);
    }
</script>

</body>
</html>
