
<?php

require_once "db.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid student ID.");
}

$stmt = $pdo->prepare(
    "SELECT * FROM students WHERE student_id = ?"
);

$stmt->execute([$id]);

$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    die("Student record not found.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4>Edit Student Information</h4>
        </div>

        <div class="card-body">

            <form action="update.php" method="POST">

                <input type="hidden"
                       name="student_id"
                       value="<?= e($student["student_id"]) ?>">

                <div class="mb-3">
                    <label>Student Number</label>
                    <input type="text"
                           name="student_number"
                           class="form-control"
                           value="<?= e($student["student_number"]) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>First Name</label>
                    <input type="text"
                           name="first_name"
                           class="form-control"
                           value="<?= e($student["first_name"]) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>Last Name</label>
                    <input type="text"
                           name="last_name"
                           class="form-control"
                           value="<?= e($student["last_name"]) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="<?= e($student["email"]) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label>Course</label>
                    <select name="course" class="form-select" required>

                        <?php
                        $courses = ["BSIT", "BSCS", "BSIS"];

                        foreach ($courses as $course):
                        ?>

                            <option value="<?= e($course) ?>"
                                <?= $student["course"] === $course
                                    ? "selected" : "" ?>>
                                <?= e($course) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label>Year Level</label>
                    <select name="year_level" class="form-select" required>

                        <?php for ($year = 1; $year <= 4; $year++): ?>

                            <option value="<?= $year ?>"
                                <?= (int)$student["year_level"] === $year
                                    ? "selected" : "" ?>>
                                <?= $year ?>
                            </option>

                        <?php endfor; ?>

                    </select>
                </div>

                <button type="submit" class="btn btn-warning">
                    Update Student
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
