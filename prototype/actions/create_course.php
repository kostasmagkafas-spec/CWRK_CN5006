<?php
session_start();
require '../modules/courses.php';

//έλεγχος ρόλου
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] !== 'professor') {  

}

// 1️⃣ Δημιουργία μαθήματος
createCourse($_POST['title'], $_POST['description']);

// 2️⃣ Παίρνουμε το id του μαθήματος
$course_id = $GLOBALS['conn']->insert_id;

// 3️⃣ Συνδέουμε καθηγητή με μάθημα
assignTeacherToCourse($_SESSION['user_id'], $course_id);

header("Location: ../dashboard.php?course=ok");
exit;
