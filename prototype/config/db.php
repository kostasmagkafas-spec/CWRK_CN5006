<?php
// Στοιχεία σύνδεσης με τη βάση δεδομένων
$host = "localhost";// Συνήθως localhost για τοπικό server
$user = "root";// Όνομα χρήστη της βάσης δεδομένων
$pass = ""; // Κωδικός πρόσβασης (για XAMPP συνήθως κενό)
$dbname = "university_db";// Το όνομα της βάσης δεδομένων

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$conn->set_charset("utf8"); // Αυτό είναι απαραίτητο για να φαίνονται σωστά τα Ελληνικά
?>