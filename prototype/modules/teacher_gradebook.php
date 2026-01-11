<?php
// Debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start(); // Ξεκινάμε session για χρήση $_SESSION
require_once __DIR__ . '/../config/db.php';

// Έλεγχος πρόσβασης
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] !== 'professor') {
    die("❌ Forbidden Action");
}

$teacher_id = $_SESSION['user_id'];

// SQL: Φέρνουμε όλες τις βαθμολογημένες (και μη) εργασίες για τα μαθήματα του καθηγητή
$sql = "SELECT st.username as student_name, st.email,
               h.title as homework_title, 
               c.title as course_title,
               s.grade, s.submitted_at
        FROM submissions s
        JOIN homework h ON s.homework_id = h.id
        JOIN courses c ON h.course_id = c.id
        JOIN students st ON s.student_id = st.id
        WHERE c.teacher_id = ?
        ORDER BY c.title ASC, st.username ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Βαθμολόγιο</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>     /* Βασικό στυλ σελίδας */
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9fbfb; padding: 20px; }
        h2 { color: #333; border-bottom: 2px solid #72cccc; padding-bottom: 10px; margin-bottom: 20px; }
         /* Στυλ πίνακα */
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th { background: #555; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; color: #555; vertical-align: middle; }
        tr:hover { background-color: #f1f1f1; }

        .grade-badge {/* Στυλ για badges βαθμών */
            display: inline-block;
            padding: 5px 10px;
            border-radius: 15px;
            font-weight: bold;
            color: white;
            min-width: 40px;
            text-align: center;
        }
        .grade-high { background-color: #28a745; } /* Πράσινο για βαθμούς > 8 */
        .grade-med { background-color: #ffc107; color: #333; } /* Κίτρινο για 5-8 */
        .grade-low { background-color: #dc3545; } /* Κόκκινο για < 5 */
        .grade-none { background-color: #e2e6ea; color: #666; } /* Γκρι για αβαθμολόγητα */
    </style>
</head>
<body>

    <h2><i class="fa-solid fa-star"></i> Συγκεντρωτικό Βαθμολόγιο</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Μάθημα</th>
                    <th>Φοιτητής</th>
                    <th>Εργασία</th>
                    <th>Ημ/νία Υποβολής</th>
                    <th>Βαθμός</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): 
                    // Χρωματισμός βαθμού
                    $grade = $row['grade'];
                    $class = 'grade-none';
                    $display = '-';

                    if ($grade !== null) {
                        $display = $grade . " / 10";
                        if ($grade >= 8) $class = 'grade-high';
                        elseif ($grade >= 5) $class = 'grade-med';
                        else $class = 'grade-low';
                    }
                ?>
                <tr>
                    <td style="color:#007bff; font-weight:bold;"><?= htmlspecialchars($row['course_title']) ?></td>
                    <td>
                        <?= htmlspecialchars($row['student_name']) ?>
                        <div style="font-size:0.8rem; color:#888;"><?= htmlspecialchars($row['email']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($row['homework_title']) ?></td>
                    <td><?= date("d/m/Y", strtotime($row['submitted_at'])) ?></td>
                    <td>
                        <span class="grade-badge <?= $class ?>">
                            <?= $display ?>
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Δεν υπάρχουν καταχωρημένες βαθμολογίες.</p>
    <?php endif; ?>

</body>
</html>