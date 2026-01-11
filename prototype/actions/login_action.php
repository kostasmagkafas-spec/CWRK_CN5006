<?php
session_start();// Ξεκινάει η session. Απαραίτητο για χρήση $_SESSION
require_once '../config/db.php'; //ελεγχος επιτυχούς σύνδεσης

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);// Αφαιρεί κενά από την αρχή/τέλος του email
    $password = $_POST['password']; // Λαμβάνει το password όπως δόθηκε

    // Χρήση mysqli (όχι PDO)
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {// Έλεγχος αν η προετοιμασία του statement απέτυχε
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("s", $email);// Δένει την παράμετρο email (τύπος s = string)
    $stmt->execute();

    $result = $stmt->get_result();// Λαμβάνει το αποτέλεσμα του query
    $user = $result->fetch_assoc();// Παίρνει τα δεδομένα ως associative array

    if ($user && password_verify($password, $user['password'])) {// Έλεγχος αν υπάρχει χρήστης και αν το password ταιριάζει με το hash στη βάση

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = $user['role'];  // student ή teacher

        header("Location: ../dashboard.php");
        exit();// Σταματά την εκτέλεση του script μετά την ανακατεύθυνση

    } else {
        header("Location: ../login.php?error=Λάθος στοιχεία σύνδεσης");  //εμφάνιση λάθος στοιχεία σύνδεσης
        exit();
    }
}
?>
