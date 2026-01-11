<?php
session_start();// Ξεκινάει η session, χρήσιμο αν θέλεις να αποθηκεύσεις μηνύματα/χρήστη αργότερα
require_once "../config/db.php";// Φόρτωσε τη σύνδεση με τη βάση δεδομένων

if (isset($_POST['register'])) {// Έλεγχος αν η φόρμα εγγραφής υποβλήθηκε
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];       // 'student' ή 'professor'
    $secret_code = trim($_POST['secret_code']);

    // Έλεγχοι
    if (empty($username) || empty($email) || empty($password) || empty($role) || empty($secret_code)) {
        header("Location: ../register.php?error=Παρακαλώ συμπληρώστε όλα τα πεδία");
        exit();
    }

    // Έλεγχος Κωδικού Γραμματείας
    if ($role === 'student' && $secret_code !== 'STUD2025') {
        header("Location: ../register.php?error=Λάθος κωδικός γραμματείας για φοιτητές!");
        exit();
    }
    if ($role === 'professor' && $secret_code !== 'PROF2025') {
        header("Location: ../register.php?error=Λάθος κωδικός γραμματείας για καθηγητές!");
        exit();
    }

    // Κρυπτογράφηση
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ΕΠΙΛΟΓΗ ΠΙΝΑΚΑ ΑΝΑΛΟΓΑ ΜΕ ΤΟΝ ΡΟΛΟ
    if ($role === 'student') {
        $sql = "INSERT INTO students (username, email, password) VALUES (?, ?, ?)";
    } else {
        $sql = "INSERT INTO professors (username, email, password) VALUES (?, ?, ?)";
    }

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt->execute()) {// Εκτέλεση και έλεγχος αποτελέσματος
        header("Location: ../register.php?success=1");
    } else {
        header("Location: ../register.php?error=Το email υπάρχει ήδη.");// Σφάλμα, π.χ. μοναδικό email
    }

} else {
    header("Location: ../register.php");// Αν ο χρήστης μπήκε απευθείας στο script χωρίς POST δεδομένα
}
?>