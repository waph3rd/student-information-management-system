
<?php

require_once "db.php";

$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $sql = "SELECT * FROM students
            WHERE student_number LIKE ?
            OR first_name LIKE ?
            OR last_name LIKE ?
            OR course LIKE ?
            ORDER BY student_id DESC";

    $stmt = $pdo->prepare($sql);
    $keyword = "%$search%";

    $stmt->execute([
        $keyword,
        $keyword,
        $keyword,
        $keyword
    ]);

} else {

    $sql = "SELECT * FROM students
            ORDER BY student_id DESC";

    $stmt = $pdo->query($sql);
}

$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Student Management System</h2>

        <a href="create.php" class="btn btn-primary">
            + Add Student
        </a>
    </div>

    <?php if (isset($_GET["message"])): ?>
        <div class="alert alert-success">
            <?php
            $messages = [
                "added" => "Student successfully added.",
                "updated" => "Student successfully updated.",
                "deleted" => "Student successfully deleted."
            ];

            echo e(
                $messages[$_GET["message"]]
                ?? "Operation completed."
            );
            ?>
        </div>
    <?php endif; ?>

    <div class="card shadow">

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="input-group">

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search student..."
                           value="<?= e($search) ?>">

                    <button class="btn btn-dark">
                        Search
                    </button>

                    <a href="index.php"
                       class="btn btn-secondary">
                        Reset
                    </a>

                </div>
            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Student Number</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Year</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($students) > 0): ?>

                        <?php foreach ($students as $student): ?>

                            <tr>
                                <td><?= e($student["student_id"]) ?></td>

                                <td><?= e($student["student_number"]) ?></td>

                                <td>
                                    <?= e($student["first_name"]) ?>
                                    <?= e($student["last_name"]) ?>
                                </td>

                                <td><?= e($student["email"]) ?></td>

                                <td><?= e($student["course"]) ?></td>

                                <td><?= e($student["year_level"]) ?></td>

                                <td>
                                    <a href="edit.php?id=<?= e($student["student_id"]) ?>"
                                       class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="delete.php"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this student?');">

                                        <input type="hidden"
                                               name="student_id"
                                               value="<?= e($student["student_id"]) ?>">

                                        <button type="submit"
                                                class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                No student records found.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <p class="text-muted">
                Total records: <?= count($students) ?>
            </p>

        </div>
    </div>

</div>

</body>
</html>
