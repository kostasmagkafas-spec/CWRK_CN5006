<?php
// Debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../config/db.php';

// Έλεγχος αν είμαστε φοιτητές
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] !== 'student') {
   die("❌ Forbidden Action");
}

$student_id = $_SESSION['user_id'];

// SQL: Φέρνουμε τις υποβολές του συγκεκριμένου φοιτητή και τους βαθμούς
$sql = "SELECT s.submitted_at, s.grade, 
               h.title as homework_title, 
               c.title as course_title
        FROM submissions s
        JOIN homework h ON s.homework_id = h.id
        JOIN courses c ON h.course_id = c.id
        WHERE s.student_id = ?
        ORDER BY s.submitted_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Οι Βαθμολογίες μου</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>/* Βασικό στυλ σελίδας */
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9fbfb; padding: 20px; }
        h2 { color: #333; border-bottom: 2px solid #72cccc; padding-bottom: 10px; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th { background: #555; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #555; vertical-align: middle; }
        tr:hover { background-color: #f1f1f1; }
/* Στυλ για badge βαθμού */
        .grade-badge {
            display: inline-block; padding: 6px 12px; border-radius: 20px; font-weight: bold; color: white; min-width: 50px; text-align: center;
        }
        .grade-good { background-color: #28a745; } /* Πράσινο */
        .grade-avg { background-color: #ffc107; color: #333; } /* Κίτρινο */
        .grade-bad { background-color: #dc3545; } /* Κόκκινο */
        .grade-pending { background-color: #6c757d; } /* Γκρι */
    </style>
</head>
<body>

    <h2><i class="fa-solid fa-star"></i> Οι Βαθμολογίες μου</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Μάθημα</th>
                    <th>Εργασία</th>
                    <th>Ημερομηνία Υποβολής</th>
                    <th>Βαθμός</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): 
                    $grade = $row['grade'];
                    
                    // Λογική εμφάνισης βαθμού
                    if ($grade === null) {
                        $display_grade = "Εκκρεμεί";
                        $class = "grade-pending";
                    } else {
                        $display_grade = $grade . " / 10";
                        if ($grade >= 8) $class = "grade-good";
                        elseif ($grade >= 5) $class = "grade-avg";
                        else $class = "grade-bad";
                    }
                ?>
                <tr>
                    <td style="color:#007bff; font-weight:bold;"><?= htmlspecialchars($row['course_title']) ?></td>
                    <td><?= htmlspecialchars($row['homework_title']) ?></td>
                    <td><?= date("d/m/Y", strtotime($row['submitted_at'])) ?></td>
                    <td>
                        <span class="grade-badge <?= $class ?>">
                            <?= $display_grade ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Δεν υπάρχουν καταχωρημένες βαθμολογίες ή υποβολές.</p>
    <?php endif; ?>

</body>
</html>