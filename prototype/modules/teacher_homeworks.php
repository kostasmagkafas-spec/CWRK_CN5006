<?php
session_start();// Ξεκινάμε session για χρήση $_SESSION
require_once "../config/db.php";

// Έλεγχος ασφαλείας
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] !== 'professor') {
    die("❌ Forbidden Action");
}

$teacher_id = $_SESSION['user_id'];

// SQL Query
$stmt = $conn->prepare("
    SELECT
        h.id AS homework_id,
        h.title AS homework,
        h.due_date,
        c.title AS course
    FROM homework h
    JOIN courses c ON h.course_id = c.id
    WHERE c.teacher_id = ?
    ORDER BY h.due_date
");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Οι Εργασίες μου</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <h2>📝 Οι Εργασίες μου</h2>

    <?php if ($result->num_rows === 0): ?>
        <p>Δεν υπάρχουν εργασίες.</p>
    <?php else: ?>

    <table>
        <thead>
            <tr>
                <th>Μάθημα</th>
                <th>Εργασία</th>
                <th>Προθεσμία</th>
                <th>Ενέργειες</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['course']) ?></td>
                <td><?= htmlspecialchars($row['homework']) ?></td>
                <td><?= htmlspecialchars($row['due_date']) ?></td>
                <td>
                    <a href="teacher_submissions.php?homework_id=<?= $row['homework_id'] ?>">
                        <i class="fa-solid fa-file-arrow-down"></i> Υποβολές
                    </a> 
                    &nbsp;|&nbsp;
                    <a href="teacher_gradebook.php">
                        <i class="fa-solid fa-marker"></i> Βαθμολόγηση
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <?php endif; ?>

</body>
</html>