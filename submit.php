<?php
// Helper function to safely escape output against XSS attacks
function clean_output(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Check whether the page was accessed directly (GET) or via form submission (POST)
$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');
$errors = [];

// Variables to store sanitized input values
$fullname = '';
$dob = '';
$gender = '';
$email = '';
$phone = '';
$address = '';
$usn = '';
$branch = '';
$semester = '';
$skills = [];
$declaration = '';

if ($isPost) {
    // 1. Full Name
    $fullname = trim($_POST['fullname'] ?? '');
    if ($fullname === '') {
        $errors[] = 'Full name is required.';
    }

    // 2. Date of Birth (required, valid date, not in the future)
    $dob = trim($_POST['dob'] ?? '');
    if ($dob === '') {
        $errors[] = 'Date of birth is required.';
    } else {
        $dobObj = DateTime::createFromFormat('Y-m-d', $dob);
        $today = date('Y-m-d');
        if (!$dobObj || $dobObj->format('Y-m-d') !== $dob) {
            $errors[] = 'Enter a valid date of birth.';
        } elseif ($dob > $today) {
            $errors[] = 'Date of birth cannot be in the future.';
        }
    }

    // 3. Gender
    $gender = trim($_POST['gender'] ?? '');
    if ($gender === '') {
        $errors[] = 'Gender is required.';
    }

    // 4. Email
    $email = trim($_POST['email'] ?? '');
    if ($email === '') {
        $errors[] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    }

    // 5. Phone (10 digits)
    $phone = trim($_POST['phone'] ?? '');
    if ($phone === '') {
        $errors[] = 'Phone number is required.';
    } elseif (!preg_match('/^\d{10}$/', $phone)) {
        $errors[] = 'Phone number must be exactly 10 digits.';
    }

    // 6. Address
    $address = trim($_POST['address'] ?? '');
    if ($address === '') {
        $errors[] = 'Address is required.';
    }

    // 7. USN
    $usn = trim($_POST['usn'] ?? '');
    if ($usn === '') {
        $errors[] = 'USN is required.';
    }

    // 8. Branch
    $branch = trim($_POST['branch'] ?? '');
    if ($branch === '') {
        $errors[] = 'Branch is required.';
    }

    // 9. Semester
    $semester = trim($_POST['semester'] ?? '');
    if ($semester === '') {
        $errors[] = 'Semester is required.';
    }

    // 10. Skills (at least one checkbox selected)
    $rawSkills = $_POST['skills'] ?? [];
    if (!is_array($rawSkills) || count($rawSkills) === 0) {
        $errors[] = 'Select at least one skill.';
    } else {
        foreach ($rawSkills as $skill) {
            $trimmedSkill = trim((string) $skill);
            if ($trimmedSkill !== '') {
                $skills[] = $trimmedSkill;
            }
        }
        if (count($skills) === 0) {
            $errors[] = 'Select at least one skill.';
        }
    }

    // 11. Declaration
    $declaration = trim($_POST['declaration'] ?? '');
    if ($declaration === '') {
        $errors[] = 'You must accept the declaration.';
    }
}

$isSuccess = ($isPost && count($errors) === 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isSuccess ? 'Registration Successful' : 'Student Registration Form'; ?></title>
    <!-- Relative path to our CSS file -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <?php if (!$isPost): ?>
            <!-- Shown when submit.php is opened directly without submitting the form -->
            <header class="form-header">
                <h1>Student Registration Form</h1>
                <p class="subtitle">No registration details were submitted.</p>
            </header>
            <div class="result-body">
                <div class="alert-box alert-info">
                    Please fill out and submit the Student Registration Form first.
                </div>
                <div class="form-actions">
                    <a href="index.html" class="btn btn-primary">Go to Registration Form</a>
                </div>
            </div>

        <?php elseif (count($errors) > 0): ?>
            <!-- Shown if server-side PHP validation finds any errors -->
            <header class="form-header">
                <h1>Student Registration Form</h1>
                <p class="subtitle">Please fix the errors below and try again.</p>
            </header>
            <div class="result-body">
                <div class="alert-box alert-error">
                    <strong>Submission failed due to the following errors:</strong>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo clean_output($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="form-actions">
                    <a href="index.html" class="btn btn-primary">Back to registration</a>
                </div>
            </div>

        <?php else: ?>
            <!-- Shown when all PHP checks pass -->
            <header class="form-header">
                <h1>Registration Successful</h1>
                <p class="subtitle">Your student registration details have been recorded below.</p>
            </header>
            <div class="result-body">
                <div class="table-wrap">
                    <table class="details-table">
                        <tbody>
                            <tr>
                                <th>Full Name</th>
                                <td><?php echo clean_output($fullname); ?></td>
                            </tr>
                            <tr>
                                <th>Date of Birth</th>
                                <td><?php echo clean_output($dob); ?></td>
                            </tr>
                            <tr>
                                <th>Gender</th>
                                <td><?php echo clean_output($gender); ?></td>
                            </tr>
                            <tr>
                                <th>Email Address</th>
                                <td><?php echo clean_output($email); ?></td>
                            </tr>
                            <tr>
                                <th>Phone Number</th>
                                <td><?php echo clean_output($phone); ?></td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td><?php echo nl2br(clean_output($address)); ?></td>
                            </tr>
                            <tr>
                                <th>USN</th>
                                <td><?php echo clean_output($usn); ?></td>
                            </tr>
                            <tr>
                                <th>Branch</th>
                                <td><?php echo clean_output($branch); ?></td>
                            </tr>
                            <tr>
                                <th>Semester</th>
                                <td><?php echo clean_output($semester); ?></td>
                            </tr>
                            <tr>
                                <th>Skills</th>
                                <td><?php echo clean_output(implode(', ', $skills)); ?></td>
                            </tr>
                            <tr>
                                <th>Declaration</th>
                                <td><?php echo clean_output($declaration); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="form-actions">
                    <a href="index.html" class="btn btn-primary">Back to registration</a>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
