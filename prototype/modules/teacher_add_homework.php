<?php
session_start();// Ξεκινάμε session για χρήση $_SESSION
require_once "../config/db.php";

// Έλεγχος ασφαλείας
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] !== 'professor') {
    die("❌ Forbidden Action");
}

if (!isset($_GET['course_id'])) {// Έλεγχος αν υπάρχει course_id στο URL
    die("❌ Δεν ορίστηκε μάθημα");
}

$course_id = (int) $_GET['course_id'];// Type cast σε int για ασφάλεια

// Αποθήκευση Εργασίας
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $deadline = $_POST['deadline'];

    if ($title === "") {// Απλός έλεγχος υποχρεωτικών πεδίων
        $error = "Ο τίτλος είναι υποχρεωτικός.";
    } else {
        $stmt = $conn->prepare("INSERT INTO homework (course_id, title, due_date) VALUES (?, ?, ?)");
        
        if (!$stmt) {
            die("SQL ERROR: " . $conn->error);
        }

        $stmt->bind_param("iss", $course_id, $title, $deadline);
        $stmt->execute();

        $success = "Η εργασία προστέθηκε επιτυχώς!";
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Νέα Εργασία</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <h2><i class="fa-solid fa-circle-plus"></i> Νέα Εργασία</h2>

    <?php if (isset($error)): ?>
        <p style="color:red; background:#ffe6e6; padding:10px; border-left:4px solid red;">
            <?= $error ?>
        </p>
    <?php endif; ?>

    <?php if (isset($success)): ?>
        <p style="color:green; background:#e6ffe6; padding:10px; border-left:4px solid green;">
            <?= $success ?>
        </p>
        <p>
            <a href="teacher_courses.php" style="font-weight:bold;">
                <i class="fa-solid fa-arrow-left"></i> Επιστροφή στα Μαθήματα
            </a>
            &nbsp;|&nbsp;
            <a href="teacher_homeworks.php" style="font-weight:bold;">
                <i class="fa-solid fa-list"></i> Προβολή Εργασιών
            </a>
        </p>
    <?php else: ?>

    <form method="POST" class="course-form" style="max-width: 500px;">
        <label>Τίτλος Εργασίας:</label>
        <input type="text" name="title" required placeholder="π.χ. Εργασία 1ου Κεφαλαίου">

        <label>Προθεσμία Υποβολής:</label>
        <input type="date" name="deadline" required>

        <button type="submit">
            <i class="fa-solid fa-save"></i> Αποθήκευση
        </button>
        
        <br><br>
        <a href="teacher_courses.php" style="color:#666; text-decoration:none;">
            <i class="fa-solid fa-xmark"></i> Ακύρωση
        </a>
    </form>

    <?php endif; ?>

</body>
</html>