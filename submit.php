<?php
require __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method.'
    ]);
    exit;
}

function cleanInput($value) {
    return trim((string)($value ?? ''));
}

$full_name = cleanInput($_POST['full_name'] ?? '');
$email = cleanInput($_POST['email'] ?? '');
$phone = cleanInput($_POST['phone'] ?? '');
$dob = cleanInput($_POST['dob'] ?? '');
$gender = cleanInput($_POST['gender'] ?? '');
$course = cleanInput($_POST['course'] ?? '');
$address = cleanInput($_POST['address'] ?? '');

$errors = [];

// Required field validation
if ($full_name === '' || strlen($full_name) > 80) {
    $errors[] = 'Please enter a valid full name.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
    $errors[] = 'Please enter a valid email address.';
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors[] = 'Phone number must contain exactly 10 digits.';
}

$date = DateTime::createFromFormat('!Y-m-d', $dob);

if (!$date || $date->format('Y-m-d') !== $dob || $dob > date('Y-m-d')) {
    $errors[] = 'Please enter a valid date of birth.';
}

$allowed_genders = [
    'Male',
    'Female',
    'Other',
    'Prefer not to say'
];

if (!in_array($gender, $allowed_genders, true)) {
    $errors[] = 'Please select a valid gender.';
}

$allowed_courses = [
    'B.E. Computer Science and Engineering',
    'B.E. Information Science and Engineering',
    'B.E. Electronics and Communication',
    'B.E. Mechanical Engineering',
    'BCA',
    'BBA',
    'Other'
];

if (!in_array($course, $allowed_courses, true)) {
    $errors[] = 'Please select a valid course.';
}

if ($address === '' || strlen($address) > 300) {
    $errors[] = 'Please enter a valid address.';
}

// Return validation errors
if (!empty($errors)) {
    http_response_code(422);

    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors)
    ]);

    exit;
}

// Save the registration in the database
try {
    $pdo = getDatabase();

    $stmt = $pdo->prepare(
        'INSERT INTO registrations (full_name, email, phone, dob, gender, course, address)
         VALUES (:full_name, :email, :phone, :dob, :gender, :course, :address)'
    );

    $stmt->execute([
        ':full_name' => $full_name,
        ':email' => $email,
        ':phone' => $phone,
        ':dob' => $dob,
        ':gender' => $gender,
        ':course' => $course,
        ':address' => $address,
    ]);

    $registration_id = (int)$pdo->lastInsertId();
} catch (Throwable $e) {
    error_log('Database error: ' . $e->getMessage());
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Could not save your registration. Please try again later.'
    ]);

    exit;
}

// Successful response
echo json_encode([
    'success' => true,
    'message' => 'Registration successful!',
    'data' => [
        'Registration ID' => $registration_id,
        'Full name' => $full_name,
        'Email address' => $email,
        'Phone number' => $phone,
        'Date of birth' => $dob,
        'Gender' => $gender,
        'Course' => $course,
        'Address' => $address
    ]
]);
