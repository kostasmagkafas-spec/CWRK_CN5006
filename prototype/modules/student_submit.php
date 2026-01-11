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

$student_id = $_SESSION['user_id'];
$message = "";

// 1. Φέρνουμε ΟΛΕΣ τις διαθέσιμες εργασίες για το Dropdown
$sql_all = "SELECT h.id, h.title, h.due_date, c.title as course_title 
            FROM homework h 
            JOIN courses c ON h.course_id = c.id 
            ORDER BY h.due_date ASC";
$result_all = $conn->query($sql_all);

// Αν υπάρχει ID στο URL (π.χ. από το κουμπί 'Υποβολή'), το κρατάμε
$selected_hw_id = isset($_GET['hw_id']) ? intval($_GET['hw_id']) : 0;


// 2. ΛΟΓΙΚΗ ΑΝΕΒΑΣΜΑΤΟΣ ΑΡΧΕΙΟΥ (Όταν πατηθεί το κουμπί 'Ανέβασμα')
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['submission_file'])) {
    
    // Παίρνουμε το ID της εργασίας από τη φόρμα
    $homework_id = intval($_POST['homework_id']);
    
    if ($homework_id > 0) {
        $target_dir = __DIR__ . "/../uploads/"; // Φάκελος uploads
        
        // Δημιουργία φακέλου αν δεν υπάρχει
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $filename = time() . "_" . basename($_FILES["submission_file"]["name"]);
        $target_file = $target_dir . $filename;
        $db_file_path = "uploads/" . $filename; 

        // Μετακίνηση αρχείου
        if (move_uploaded_file($_FILES["submission_file"]["tmp_name"], $target_file)) {
            
            // Διαγραφή παλιάς υποβολής για την ίδια εργασία
            $del = $conn->prepare("DELETE FROM submissions WHERE homework_id = ? AND student_id = ?");
            $del->bind_param("ii", $homework_id, $student_id);
            $del->execute();

            // Εισαγωγή νέας
            $ins = $conn->prepare("INSERT INTO submissions (homework_id, student_id, file_path) VALUES (?, ?, ?)");
            $ins->bind_param("iis", $homework_id, $student_id, $db_file_path);
            
            if ($ins->execute()) {
                $message = "<div style='background:#d4edda; color:#155724; padding:15px; border-radius:5px; margin-bottom:20px;'>✅ Η εργασία ανέβηκε επιτυχώς!</div>";
                // Κρατάμε την επιλογή για να φαίνεται
                $selected_hw_id = $homework_id; 
            } else {
                $message = "<div style='color:red;'>Σφάλμα βάσης: " . $conn->error . "</div>";
            }
        } else {
            $message = "<div style='color:red;'>Σφάλμα κατά το ανέβασμα. Ελέγξτε τα δικαιώματα του φακέλου uploads.</div>";
        }
    } else {
        $message = "<div style='color:red;'>Παρακαλώ επιλέξτε μια εργασία από τη λίστα.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <title>Υποβολή Εργασίας</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f9fbfb; padding: 20px; }
        .box { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-top: 5px solid #72cccc; }
        h2 { margin-top: 0; color: #333; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        
        label { font-weight: bold; display: block; margin-bottom: 8px; color: #555; }
        select, input[type="file"] { width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 5px; background: #fdfdfd; }
        
        button { background: #28a745; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-size: 1rem; width: 100%; transition: 0.3s; }
        button:hover { background: #218838; }
        
        .info-note { font-size: 0.9rem; color: #777; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="box">
        <?= $message ?>
        
        <h2>📤 Υποβολή Εργασίας</h2>
        
        <form method="POST" enctype="multipart/form-data">
            
            <label for="homework_select">1. Επιλέξτε Εργασία:</label>
            <select name="homework_id" id="homework_select" required>
                <option value="">-- Επιλέξτε από τη λίστα --</option>
                <?php 
                if ($result_all->num_rows > 0) {
                    while($row = $result_all->fetch_assoc()) {
                        // Αν το ID ταιριάζει με αυτό του URL, το επιλέγουμε αυτόματα
                        $selected = ($row['id'] == $selected_hw_id) ? "selected" : "";
                        $date = date("d/m", strtotime($row['due_date']));
                        echo "<option value='{$row['id']}' $selected>{$row['course_title']} - {$row['title']} (Λήξη: $date)</option>";
                    }
                }
                ?>
            </select>

            <label>2. Επιλέξτε Αρχείο (PDF, Word, Zip):</label>
            <input type="file" name="submission_file" required>
            
            <p class="info-note">
                <i class="fa-solid fa-circle-info"></i> Αν έχετε ήδη υποβάλει εργασία για το επιλεγμένο μάθημα, η νέα υποβολή θα αντικαταστήσει την παλιά.
            </p>

            <button type="submit"><i class="fa-solid fa-cloud-arrow-up"></i> Ανέβασμα Εργασίας</button>
        </form>

    </div>

</body>
</html>