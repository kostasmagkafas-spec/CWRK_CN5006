<?php
session_start();// Ξεκινάμε session για χρήση $_SESSION

// Έλεγχος αν ο χρήστης είναι συνδεδεμένος
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");// Αν δεν είναι, ανακατεύθυνση στη σελίδα login
    exit();
}

$role = $_SESSION['role_id'];     // 'student' ή 'professor'
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Dashboard</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- ΕΣΩΤΕΡΙΚΟ CSS ΓΙΑ ΤΟ DASHBOARD --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            height: 100vh;
            background-color: #f0f4f4; /* Πολύ απαλό βεραμάν φόντο */
        }

        /* HEADER */
        .top-bar {
            background-color: #fff;
            height: 70px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 4px 10px rgba(114, 204, 204, 0.2); /* Σκιά στο χρώμα του θέματος */
            z-index: 10;
            border-bottom: 3px solid #72cccc;
        }

        .brand {
            font-size: 1.4rem;
            font-weight: bold;
            color: #555;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .brand i {
            color: #72cccc;
            font-size: 1.8rem;
        }

        .user-info {
            font-size: 1rem;
            color: #555;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background-color: #fff;
            color: #d9534f;
            border: 1px solid #d9534f;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 30px; /* Στρογγυλεμένο κουμπί */
            font-size: 0.9rem;
            transition: 0.3s;
            font-weight: 600;
        }

        .logout-btn:hover {
            background-color: #d9534f;
            color: white;
        }

        /* MAIN LAYOUT */
        .main-container {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background-color: #72cccc; /* ΤΟ ΧΡΩΜΑ ΤΗΣ ΑΡΧΙΚΗΣ */
            background-image: linear-gradient(180deg, #72cccc 0%, #5bb0b0 100%); /* Ελαφρύ ντεγκραντέ */
            color: white;
            display: flex;
            flex-direction: column;
            padding-top: 30px;
            box-shadow: 4px 0 10px rgba(0,0,0,0.05);
        }

        .role-badge {
            text-align: center;
            background-color: rgba(255,255,255,0.2);
            padding: 12px;
            margin: 0 20px 30px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .menu-link {
            display: flex;
            align-items: center;
            padding: 16px 25px;
            color: #fff;
            text-decoration: none;
            transition: 0.3s;
            border-left: 5px solid transparent;
            font-size: 1.05rem;
        }

        .menu-link i {
            width: 30px;
            font-size: 1.2rem;
            margin-right: 10px;
            opacity: 0.9;
        }

        .menu-link:hover {
            background-color: rgba(255,255,255,0.1);
            border-left: 5px solid #fff;
            padding-left: 30px;
        }

        /* IFRAME AREA */
        .content-area {
            flex: 1;
            background-color: #f9fbfb;
            padding: 20px;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
            background: white;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
    </style>
</head>

<body onload="setGreeting()">
    <div class="top-bar">
        <div class="brand">
            <i class="fa-solid fa-graduation-cap"></i>
            <span>UEL Dashboard</span>
        </div>
        <div class="user-info">
            <span id="dynamic-greeting">Γεια σου</span>, 
<strong><?php echo htmlspecialchars($username); ?></strong>
            <a href="actions/logout.php" class="logout-btn">
                <i class="fa-solid fa-power-off"></i> Έξοδος
            </a>
        </div>
    </div>

    <div class="main-container">

        <nav class="sidebar">
            <div class="role-badge">
                <?php echo ($role === 'professor') ? '🎓 ΚΑΘΗΓΗΤΗΣ' : '📚 ΦΟΙΤΗΤΗΣ'; ?>
            </div>

            <?php if ($role === 'professor'): ?>
                <a href="modules/teacher_add_course.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-circle-plus"></i> Δημιουργία Μαθήματος
                </a>
                <a href="modules/teacher_courses.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-book-bookmark"></i> Τα Μαθήματά μου
                </a>
                <a href="modules/teacher_homeworks.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-pen-nib"></i> Ανάρτηση Εργασιών
                </a>
                <a href="modules/teacher_submissions.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-folder-open"></i> Υποβολές Φοιτητών
                </a>
                <a href="modules/teacher_gradebook.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-marker"></i> Βαθμολόγηση
                </a>
            <?php endif; ?>

            <?php if ($role === 'student'): ?>
                <a href="modules/student_courses.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-book-open"></i> Τα Μαθήματά μου
                </a>
                <a href="modules/student_homeworks.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-list-check"></i> Οι Εργασίες μου
                </a>
                <a href="modules/student_submit.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-file-arrow-up"></i> Υποβολή Εργασίας
                </a>
                <a href="modules/student_grades.php" target="contentFrame" class="menu-link">
                    <i class="fa-solid fa-star"></i> Βαθμολογίες
                </a>
            <?php endif; ?>
        </nav>

        <main class="content-area">
            <iframe name="contentFrame" src="modules/welcome.php"></iframe>
        </main>

    </div><script src="assets/js/script.js"></script>
</body>


</html>