<?php
// Ενεργοποίηση σφαλμάτων για να βλέπουμε τι γίνεται
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Σύνδεση με τη βάση (με τον ασφαλή τρόπο)
require_once __DIR__ . '/../config/db.php';

// Έλεγχος αν είμαστε φοιτητές
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] !== 'student') {
   die("❌ Forbidden Action");
}
$student_id = $_SESSION['user_id'];

// SQL Query: Φέρνουμε ΟΛΕΣ τις εργασίες και τα ονόματα των μαθημάτων τους
// Επίσης ελέγχουμε αν ο φοιτητής έχει ήδη υποβάλει εργασία (LEFT JOIN submissions)
$sql = "SELECT h.*, c.title as course_title, s.file_path as submitted_file, s.grade 
        FROM homework h 
        JOIN courses c ON h.course_id = c.id 
        LEFT JOIN submissions s ON h.id = s.homework_id AND s.student_id = ?
        ORDER BY h.due_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Οι Εργασίες μου</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> /* Βασικό στυλ σελίδας */
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9fbfb; padding: 20px; }
        h2 { color: #333; border-bottom: 2px solid #72cccc; padding-bottom: 10px; margin-bottom: 20px; }
        /* Στυλ πίνακα */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th { background: #555; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #555; vertical-align: middle; }
        tr:hover { background-color: #f1f1f1; }
        /* Στυλ για tags, status και κουμπιά */
        .tag { background: #e0f7fa; color: #006064; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: bold; }
        .status-ok { color: green; font-weight: bold; }
        .status-pending { color: #d9534f; font-weight: bold; }
        
        .btn-upload {
            display: inline-block; background-color: #28a745; color: white; 
            padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.9rem; font-weight: bold;
        }
        .btn-upload:hover { background-color: #218838; }
        
        .grade-badge { background: #ffc107; color: #333; padding: 3px 8px; border-radius: 10px; font-weight: bold; font-size: 0.9rem; }
    </style>
</head>
<body>

    <h2><i class="fa-solid fa-list-check"></i> Λίστα Εργασιών</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Μάθημα</th>
                    <th>Τίτλος Εργασίας</th>
                    <th>Προθεσμία</th>
                    <th>Κατάσταση</th>
                    <th>Βαθμός</th>
                    <th>Ενέργεια</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): 
                    $is_submitted = !empty($row['submitted_file']);
                ?>
                <tr>
                    <td><span class="tag"><?= htmlspecialchars($row['course_title']) ?></span></td>
                    <td><strong><?= htmlspecialchars($row['title']) ?></strong></td>
                    <td style="color:#d9534f; font-weight:bold;"><?= date("d-m-Y", strtotime($row['due_date'])) ?></td>
                    
                    <td>
                        <?php if($is_submitted): ?>
                            <span class="status-ok"><i class="fa-solid fa-check"></i> Υπεβλήθη</span>
                        <?php else: ?>
                            <span class="status-pending">Εκκρεμεί</span>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php 
                        if ($row['grade'] !== null) {
                            echo "<span class='grade-badge'>" . $row['grade'] . "/10</span>";
                        } else {
                            echo "-";
                        }
                        ?>
                    </td>

                    <td>
                        <a href="student_submit.php?hw_id=<?= $row['id'] ?>" class="btn-upload">
                            <i class="fa-solid fa-upload"></i> <?= $is_submitted ? 'Αλλαγή' : 'Υποβολή' ?>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Δεν υπάρχουν εργασίες στο σύστημα.</p>
    <?php endif; ?>

</body>
</html>