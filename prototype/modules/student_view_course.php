<?php
// Ενεργοποίηση σφαλμάτων για debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../config/db.php';

// Έλεγχος αν είμαστε φοιτητές
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] !== 'student') {
   die("❌ Forbidden Action");
}


$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$student_id = $_SESSION['user_id'];

// 1. Λήψη στοιχείων Μαθήματος
$stmt = $conn->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param("i", $course_id);
$stmt->execute();
$course = $stmt->get_result()->fetch_assoc();

// 2. Λήψη Εργασιών
$stmt_hw = $conn->prepare("SELECT * FROM homework WHERE course_id = ? ORDER BY due_date ASC");
$stmt_hw->bind_param("i", $course_id);
$stmt_hw->execute();
$homeworks = $stmt_hw->get_result();
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Προβολή Μαθήματος</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9fbfb; padding: 20px; }
        .back-btn { display: inline-block; margin-bottom: 20px; color: #555; text-decoration: none; font-weight: bold; }
        .back-btn:hover { color: #72cccc; }

        .header-box { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid #555; }
        .header-box h2 { margin-top: 0; color: #333; }

        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden; }
        th { background: #72cccc; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #555; vertical-align: middle; }
        
        .btn-upload {
            background-color: #28a745; color: white; padding: 6px 12px; 
            text-decoration: none; border-radius: 4px; font-size: 0.9rem; font-weight: bold;
            display: inline-block;
        }
        .btn-upload:hover { background-color: #218838; }
        
        .status-submitted { color: green; font-weight: bold; }
        .status-missing { color: #d9534f; }
    </style>
</head>
<body>

    <a href="student_courses.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Πίσω στα Μαθήματα</a>

    <?php if ($course): ?>
        <div class="header-box">
            <h2><?= htmlspecialchars($course['title']) ?></h2>
            <p><?= nl2br(htmlspecialchars($course['description'])) ?></p>
        </div>

        <h3><i class="fa-solid fa-list-check"></i> Εργασίες Μαθήματος</h3>

        <?php if ($homeworks->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Τίτλος</th>
                        <th>Περιγραφή</th>
                        <th>Προθεσμία</th>
                        <th>Κατάσταση</th>
                        <th>Ενέργεια</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($hw = $homeworks->fetch_assoc()): 
                        // Έλεγχος αν ο φοιτητής έχει ήδη υποβάλει αυτή την εργασία
                        $check_sub = $conn->prepare("SELECT id FROM submissions WHERE homework_id = ? AND student_id = ?");
                        $check_sub->bind_param("ii", $hw['id'], $student_id);
                        $check_sub->execute();
                        $is_submitted = $check_sub->get_result()->num_rows > 0;
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($hw['title']) ?></strong></td>
                        <td><?= htmlspecialchars($hw['description']) ?></td>
                        <td style="color:#d9534f;"><?= date("d-m-Y", strtotime($hw['due_date'])) ?></td>
                        
                        <td>
                            <?php if($is_submitted): ?>
                                <span class="status-submitted"><i class="fa-solid fa-check"></i> Υπεβλήθη</span>
                            <?php else: ?>
                                <span class="status-missing">Εκκρεμεί</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <a href="student_submit.php?hw_id=<?= $hw['id'] ?>" class="btn-upload">
                                <i class="fa-solid fa-upload"></i> <?php echo $is_submitted ? 'Νέα Υποβολή' : 'Υποβολή'; ?>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Δεν υπάρχουν εργασίες για αυτό το μάθημα.</p>
        <?php endif; ?>

    <?php else: ?>
        <p>Το μάθημα δεν βρέθηκε.</p>
    <?php endif; ?>