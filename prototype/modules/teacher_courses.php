<?php
session_start();// Ξεκινάμε session για χρήση $_SESSION
require_once __DIR__ . '/../config/db.php';

// RBAC: Επιτρέπεται ΜΟΝΟ σε καθηγητές
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] !== 'professor') {
    die("❌ Forbidden Action");
}

$teacher_id = $_SESSION['user_id'];

// Φέραμε τα μαθήματα που διδάσκει ο καθηγητής
$query = $conn->prepare("SELECT * FROM courses WHERE teacher_id = ?");
$query->bind_param("i", $teacher_id);
$query->execute();
$result = $query->get_result();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Μαθήματα Καθηγητή</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <h2>📘 Τα Μαθήματά μου</h2>

    <?php if ($result->num_rows === 0): ?>
        <p>Δεν έχετε δημιουργήσει ακόμα μαθήματα.</p>
    <?php else: ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Τίτλος</th>
                <th>Περιγραφή</th>
                <th>Ενέργειες</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><strong><?= htmlspecialchars($row['title']); ?></strong></td>
                <td><?= htmlspecialchars($row['description']); ?></td>
                <td>
                    <a href="teacher_add_homework.php?course_id=<?= $row['id'] ?>">
                        <i class="fa-solid fa-circle-plus"></i> Νέα Εργασία
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <?php endif; ?>

</body>
</html>