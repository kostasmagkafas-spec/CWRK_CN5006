<?php
// 1. Ενεργοποίηση εμφάνισης σφαλμάτων (για να ξέρουμε τι φταίει αν κάτι δεν πάει καλά)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();// Ξεκινάει η session, απαραίτητο για χρήση $_SESSION



$path_to_db = __DIR__ . '/../config/db.php';// 2.  σύνδεση με τη βάση

if (!file_exists($path_to_db)) {// Αν δεν υπάρχει το αρχείο, εμφανίζει κατανοητό μήνυμα
    die("<h1>ΣΦΑΛΜΑ ΔΙΑΔΡΟΜΗΣ!</h1><p>Το σύστημα ψάχνει το αρχείο εδώ: <br><strong>$path_to_db</strong><br>αλλά δεν το βρίσκει. Ελέγξτε αν υπάρχει ο φάκελος 'config' και το αρχείο 'db.php'.</p>");
}
require_once $path_to_db;
// Έλεγχος αν είμαστε φοιτητές
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] !== 'student') {
   die("❌ Forbidden Action");
}

// 3. Ερώτημα στη βάση για όλα τα μαθήματα
$sql = "SELECT * FROM courses";
$result = $conn->query($sql);

if (!$result) {// Έλεγχος για σφάλμα SQL
    die("Σφάλμα SQL: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Λίστα Μαθημάτων</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>/* Βασικό στυλ σελίδας */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f9fbfb; padding: 20px; }
        h2 { color: #333; border-bottom: 2px solid #72cccc; padding-bottom: 10px; margin-bottom: 20px; }
        
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .course-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 5px solid #72cccc;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .course-card h3 { margin: 0 0 10px 0; color: #333; font-size: 1.2rem; }
        .course-card p { color: #666; font-size: 0.95rem; line-height: 1.5; margin-bottom: 15px; }

        .btn-view {
            display: block;
            text-align: center;
            background-color: #72cccc;
            color: white;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-view:hover { background-color: #5bb0b0; }
    </style>
</head>
<body>

    <h2><i class="fa-solid fa-book-open"></i> Όλα τα Διαθέσιμα Μαθήματα</h2>

    <div class="grid-container">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="course-card">
                    <div>
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= htmlspecialchars($row['description']) ?></p>
                    </div>
                    <a href="student_view_course.php?id=<?= $row['id'] ?>" class="btn-view">
                        <i class="fa-solid fa-eye"></i> Προβολή & Εργασίες
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Δεν βρέθηκαν μαθήματα στη βάση δεδομένων.</p>
        <?php endif; ?>
    </div>

</body>
</html>