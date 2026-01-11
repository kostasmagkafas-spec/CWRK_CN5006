<?php
session_start();// Ξεκινάει η session για να μπορούμε να την χειριστούμε
session_unset();// Αφαιρεί όλες τις μεταβλητές της session (π.χ. $_SESSION['user_id'])
session_destroy();// Καταστρέφει την session εντελώς, διαγράφοντας τα session data
header("Location: ../index.php");// Ανακατεύθυνση στην αρχική σελίδα μετά το logout
exit();
?>