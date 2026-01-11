<?php
session_start();// Ξεκινάμε τη συνεδρία για να αποθηκεύσουμε πληροφορίες χρήστη
require_once "config/db.php";// Σύνδεση με τη βάση δεδομένων

$error = '';// Αρχικοποίηση μεταβλητής για μηνύματα λάθους

if ($_SERVER["REQUEST_METHOD"] == "POST") {// Έλεγχος αν η φόρμα υποβλήθηκε
    $email = trim($_POST['email']);// Καθαρισμός email
    $password = trim($_POST['password']);// Καθαρισμός κωδικού

    // 1. Ψάχνουμε στους Φοιτητές
    $stmt = $conn->prepare("SELECT * FROM students WHERE email = ?");// Προετοιμασία SQL για αποφυγή SQL Injection
    if (!$stmt) { die("Σφάλμα SQL (Students): " . $conn->error); }// Έλεγχος προετοιμασίας statement
    
    $stmt->bind_param("s", $email);// Δέσμευση παραμέτρου
    $stmt->execute();// Εκτέλεση query
    $result = $stmt->get_result();// Λήψη αποτελέσματος

    if ($row = $result->fetch_assoc()) {// Αν βρεθεί χρήστης
        if (password_verify($password, $row['password'])) {// Έλεγχος κωδικού με hashing
            $_SESSION['user_id'] = $row['id'];// Αποθήκευση id χρήστη στη συνεδρία
            $_SESSION['username'] = $row['username'];// Αποθήκευση username
            $_SESSION['role_id'] = 'student'; // Ορισμός ρόλου
            header("Location: dashboard.php");// Προώθηση στο dashboard
            exit();
        } else {
            $error = "Λάθος κωδικός!";// Αν ο κωδικός είναι λάθος
        }
    } else {
        // 2. Ψάχνουμε στους Καθηγητές
        $stmt = $conn->prepare("SELECT * FROM professors WHERE email = ?");
        if (!$stmt) { die("Σφάλμα SQL (Professors): " . $conn->error); }

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {// Αν βρεθεί καθηγητής
            if (password_verify($password, $row['password'])) {// Έλεγχος κωδικού
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username']; 
                $_SESSION['role_id'] = 'professor'; 
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Λάθος κωδικός!";
            }
        } else {
            $error = "Ο χρήστης δεν βρέθηκε!";// Αν δεν υπάρχει χρήστης στη βάση
        }
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Σύνδεση - UEL</title>
    <link rel="stylesheet" href="assets/css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <nav>
        <div class="logo">
            <a href="index.php" style="text-decoration: none; color: white;">
                <h1 style="margin: 0; font-size: 28px; line-height: 1;">UEL</h1>
            </a>
        </div>
        <ul>
            <li><a href="index.php">Αρχική</a></li>
            <li><a href="register.php">Εγγραφή</a></li>
        </ul>
    </nav>

    <div class="auth-container">
        <div class="auth-form">
            <h2><i class="fa-solid fa-right-to-bracket"></i> Σύνδεση</h2>
            
            <?php if($error): ?>
                <p style="color: red; text-align: center; background: #ffe6e6; padding: 10px; border-radius: 5px;">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?= $error ?>
                </p>
            <?php endif; ?>

            <form method="POST">
                <label>Email:</label>
                <div style="position: relative;">
                    <input type="email" name="email" required placeholder="name@example.com">
                </div>

                <label>Κωδικός:</label>
                <div style="position: relative;">
                    <input type="password" name="password" required placeholder="********">
                </div>

                <button type="submit">
                    <i class="fa-solid fa-sign-in-alt"></i> Είσοδος
                </button>
            </form>

            <p style="text-align: center; margin-top: 15px;">
                Δεν έχετε λογαριασμό; <a href="register.php" style="color: #72cccc; font-weight: bold;">Εγγραφή εδώ</a>
            </p>
        </div>
    </div>

</body>
</html>