<?php
session_start();
require_once __DIR__ . '/../config/db.php';

/* Έλεγχος αν ο χρήστης είναι συνδεδεμένος και αν είναι καθηγητής */
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role_id']) || $_SESSION['role_id'] !== 'professor') {
    die("<h1>❌ Forbidden Action</h1>");
}

$error = null;// Μεταβλητές για μηνύματα σφάλματος ή επιτυχίας
$success = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {// Έλεγχος αν υποβλήθηκε η φόρμα

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $teacher_id = $_SESSION['user_id']; 

    if (empty($title)) {// Απλός έλεγχος: ο τίτλος δεν μπορεί να είναι κενός
        $error = "Ο τίτλος δεν μπορεί να είναι κενός.";
    } else {
        // Εισαγωγή στον πίνακα courses
        $sql = "INSERT INTO courses (title, description, teacher_id) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $title, $description, $teacher_id);

        if ($stmt->execute()) {// Εκτέλεση και έλεγχος αποτελέσματος
            $success = "Το μάθημα δημιουργήθηκε με επιτυχία!";
        } else {
            $error = "Σφάλμα κατά τη δημιουργία: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Δημιουργία Μαθήματος</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <h2 class="create-course-title">
        <i class="fa-solid fa-folder-plus"></i> Δημιουργία Μαθήματος
    </h2>

    <?php if ($error): ?>
        <p style="color:red; background:#ffe6e6; padding:15px; border-left:5px solid red; border-radius:4px;">
            <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
        </p>
    <?php endif; ?>

    <?php if ($success): ?>
        <div style="background:#e6ffe6; padding:20px; border-left:5px solid green; border-radius:4px;">
            <p style="color:green; font-weight:bold; font-size:1.1rem;">
                <i class="fa-solid fa-check-circle"></i> <?= $success ?>
            </p>
            <div style="margin-top:15px;">
                <a href="teacher_courses.php" style="font-weight:bold; margin-right:15px;">
                    <i class="fa-solid fa-book"></i> Προβολή Μαθημάτων
                </a>
                <a href="teacher_add_course.php">
                    <i class="fa-solid fa-plus"></i> Δημιουργία Νέου
                </a>
            </div>
        </div>
    <?php else: ?>

    <form class="course-form" method="POST" style="max-width: 600px; margin-top:20px;">
        <label>Τίτλος Μαθήματος:</label>
        <input type="text" name="title" required placeholder="π.χ. Προγραμματισμός Διαδικτύου">

        <label>Περιγραφή:</label>
        <textarea name="description" placeholder="Μια σύντομη περιγραφή του μαθήματος..."></textarea>

        <button type="submit">
            <i class="fa-solid fa-save"></i> Δημιουργία
        </button>
    </form>

    <?php endif; ?>

</body>
</html>