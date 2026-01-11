<?php
// teacher_submissions.php

// Debugging 
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 1. Σύνδεση Auth & DB
require_once '../config/auth.php'; 
require_once '../config/db.php';

// 2. Έλεγχος Ρόλου: ΜΟΝΟ ΚΑΘΗΓΗΤΕΣ 
requireRole(['professor']);

$teacher_id = $_SESSION['user_id'];
$msg = "";

// --- 1. ΛΟΓΙΚΗ ΑΠΟΘΗΚΕΥΣΗΣ ΒΑΘΜΟΥ ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_grade'])) {
    $submission_id = intval($_POST['submission_id']);
    $grade = intval($_POST['grade']);

    // Ενημέρωση του βαθμού στη βάση
    $update_stmt = $conn->prepare("UPDATE submissions SET grade = ? WHERE id = ?");
    $update_stmt->bind_param("ii", $grade, $submission_id);
    
    if ($update_stmt->execute()) {
        $msg = "<div style='color:green; font-weight:bold; margin-bottom:10px;'>✅ Ο βαθμός αποθηκεύτηκε!</div>";
    } else {
        $msg = "<div style='color:red;'>Σφάλμα: " . $conn->error . "</div>";
    }
}

// --- 2. ΦΟΡΤΩΣΗ ΥΠΟΒΟΛΩΝ ---

$sql = "SELECT s.id as submission_id, s.file_path, s.submitted_at, s.grade,
               st.username as student_name, st.email as student_email,
               h.title as homework_title,
               c.title as course_title
        FROM submissions s
        JOIN homework h ON s.homework_id = h.id
        JOIN courses c ON h.course_id = c.id
        JOIN students st ON s.student_id = st.id
        WHERE c.teacher_id = ?
        ORDER BY s.submitted_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Υποβολές & Βαθμολόγηση</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9fbfb; padding: 20px; }
        h2 { color: #333; border-bottom: 2px solid #72cccc; padding-bottom: 10px; margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th { background: #555; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #555; vertical-align: middle; }
        tr:hover { background-color: #f1f1f1; }

        .btn-download {
            background-color: #17a2b8; color: white; padding: 5px 10px; 
            text-decoration: none; border-radius: 4px; font-size: 0.85rem; font-weight: bold;
        }
        .btn-download:hover { background-color: #138496; }
        
        /* Στυλ για τη φόρμα βαθμολόγησης */
        .grade-form { display: flex; align-items: center; gap: 5px; }
        .input-grade { width: 50px; padding: 5px; border: 1px solid #ccc; border-radius: 4px; text-align: center; }
        .btn-save { background-color: #28a745; color: white; border: none; padding: 6px 10px; border-radius: 4px; cursor: pointer; }
        .btn-save:hover { background-color: #218838; }
    </style>
</head>
<body>

    <h2><i class="fa-solid fa-marker"></i> Βαθμολόγηση Εργασιών</h2>
    <?= $msg ?>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Φοιτητής</th>
                    <th>Εργασία / Μάθημα</th>
                    <th>Αρχείο</th>
                    <th>Βαθμολογία (0-10)</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <strong><?= htmlspecialchars($row['student_name']) ?></strong>
                        <br><span style="font-size:0.8rem; color:#888;"><?= htmlspecialchars($row['submitted_at']) ?></span>
                    </td>
                    <td>
                        <strong><?= htmlspecialchars($row['homework_title']) ?></strong>
                        <br><span style="font-size:0.8rem; color:#007bff;"><?= htmlspecialchars($row['course_title']) ?></span>
                    </td>
                    <td>
                        <a href="../<?= htmlspecialchars($row['file_path']) ?>" class="btn-download" download>
                            <i class="fa-solid fa-download"></i> Λήψη
                        </a>
                    </td>
                    <td>
                        <form method="POST" class="grade-form">
                            <input type="hidden" name="submission_id" value="<?= $row['submission_id'] ?>">
                            
                            <input type="number" name="grade" class="input-grade" min="0" max="10" 
                                   value="<?= htmlspecialchars($row['grade'] ?? '') ?>" placeholder="-">
                            
                            <button type="submit" name="submit_grade" class="btn-save" title="Αποθήκευση">
                                <i class="fa-solid fa-check"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Δεν υπάρχουν υποβολές για βαθμολόγηση.</p>
    <?php endif; ?>

</body>
</html>