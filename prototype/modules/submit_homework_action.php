<?php
session_start();
require_once "../config/db.php";

// Μόνο φοιτητές
if ($_SESSION['role_id'] !== 'student') {
    die("❌ Forbidden Action");
}

$student_id = $_SESSION['user_id'];
$homework_id = $_POST['homework_id'];

// Έλεγχος upload
if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    die("Σφάλμα στο ανέβασμα αρχείου.");
}

$upload_dir = "../uploads/";
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Unique filename
$filename = time() . "_" . basename($_FILES['file']['name']);
$target_path = $upload_dir . $filename;

if (move_uploaded_file($_FILES['file']['tmp_name'], $target_path)) {

    // Αποθήκευση στη βάση
    $sql = "INSERT INTO submissions (homework_id, student_id, file_path, submitted_at)
            VALUES (?, ?, ?, NOW())";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $homework_id, $student_id, $filename);
    $stmt->execute();

    header("Location: ../dashboard.php");
    exit();
} else {
    echo "Σφάλμα κατά την αποθήκευση του αρχείου.";
}
