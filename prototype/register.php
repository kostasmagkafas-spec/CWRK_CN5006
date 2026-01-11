<?php session_start(); ?>// Ξεκινάμε συνεδρία για να διαχειριστούμε μηνύματα λάθους ή επιτυχίας 
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Εγγραφή - UEL</title>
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
            <li><a href="login.php">Σύνδεση</a></li>
        </ul>
    </nav>

    <div class="auth-container">
        <div class="auth-form">
            <h2><i class="fa-solid fa-user-plus"></i> Εγγραφή</h2>
            
            <?php if (isset($_GET['error'])): ?>
                <p style="color: red; background: #ffe6e6; padding: 10px; border-radius: 5px; text-align: center;">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($_GET['error']) ?>
                </p>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <p style="color: green; background: #e6ffe6; padding: 10px; border-radius: 5px; text-align: center;">
                    <i class="fa-solid fa-check-circle"></i> Επιτυχής εγγραφή! <br>
                    <a href="login.php" style="font-weight: bold;">Συνδεθείτε εδώ.</a>
                </p>
            <?php endif; ?>

            <form action="actions/register_action.php" method="POST">
                
                <label>Όνομα Χρήστη (Username)</label>
                <input type="text" name="username" required placeholder="π.χ. user123">

                <label>Email</label>
                <input type="email" name="email" required placeholder="name@example.com">

                <label>Κωδικός Πρόσβασης</label>
                <input type="password" name="password" required placeholder="********">

                <label>Ρόλος</label>
                <select name="role" required>
                    <option value="student">Φοιτητής</option>
                    <option value="professor">Καθηγητής</option>
                </select>

                <label>Κωδικός Εγγραφής</label>
                <input type="text" name="secret_code" placeholder="π.χ. STUD2025" required>

                <button type="submit" name="register">
                    <i class="fa-solid fa-check"></i> Εγγραφή
                </button>
            </form>

            <p style="text-align: center; margin-top: 15px;">
                Έχετε ήδη λογαριασμό; <a href="login.php" style="color: #72cccc; font-weight: bold;">Σύνδεση</a>
            </p>
        </div>
    </div>

</body>
</html>