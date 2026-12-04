
<?php

require_once "db.php";

// Only allow form submissions
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: create.php");
    exit;
}

// Get information from the form
$student_number = trim($_POST["student_number"] ?? "");
$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$course = trim($_POST["course"] ?? "");

$year_level = filter_var(
    $_POST["year_level"] ?? "",
    FILTER_VALIDATE_INT
);

// Allowed courses
$allowed_courses = ["BSIT", "BSCS", "BSIS"];

// Validate the submitted information
if (
    $student_number === "" ||
    $first_name === "" ||
    $last_name === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    !in_array($course, $allowed_courses, true) ||
    !in_array($year_level, [1, 2, 3, 4], true)
) {
    die("Invalid input. Please check the submitted information.");
}

try {

    // SQL query to insert a student
    $sql = "INSERT INTO students
            (student_number, first_name, last_name,
             email, course, year_level)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    // Execute the query using the submitted values
    $stmt->execute([
        $student_number,
        $first_name,
        $last_name,
        $email,
        $course,
        $year_level
    ]);

    // Return to the main page
    header("Location: index.php?message=added");
    exit;

} catch (PDOException $e) {

    if ($e->getCode() == "23000") {
        die("Student number or email already exists.");
    }

    die("Unable to save student record.");
}

?>
