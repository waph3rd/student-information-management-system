
<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_var(
    $_POST["student_id"] ?? "",
    FILTER_VALIDATE_INT
);

$student_number = trim($_POST["student_number"] ?? "");
$first_name = trim($_POST["first_name"] ?? "");
$last_name = trim($_POST["last_name"] ?? "");
$email = trim($_POST["email"] ?? "");
$course = trim($_POST["course"] ?? "");

$year_level = filter_var(
    $_POST["year_level"] ?? "",
    FILTER_VALIDATE_INT
);

$allowed_courses = ["BSIT", "BSCS", "BSIS"];

if (
    !$id || $id < 1 ||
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

    $sql = "UPDATE students SET
            student_number = ?,
            first_name = ?,
            last_name = ?,
            email = ?,
            course = ?,
            year_level = ?
            WHERE student_id = ?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $student_number,
        $first_name,
        $last_name,
        $email,
        $course,
        $year_level,
        $id
    ]);

    header("Location: index.php?message=updated");
    exit;

} catch (PDOException $e) {

    if ($e->getCode() == "23000") {
        die("Student number or email already exists.");
    }

    die("Unable to update student record.");
}

?>
