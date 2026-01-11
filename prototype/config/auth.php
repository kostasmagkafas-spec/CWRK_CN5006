<?php
// auth.php
// helper για RBAC
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/**
 * requireRole(array $allowedRoles)
 * allowedRoles: array με role_id (π.χ. [1] ή [2] ή [1,2])
 */
function requireRole(array $allowedRoles) {
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
    $rid = $_SESSION['role_id'] ?? null;
    if (!in_array($rid, $allowedRoles, true)) {
        // Forbidden - εμφανίζει μήνυμα και σταματά
        http_response_code(403);
        echo "<h1 style='text-align:center;margin-top:50px;color:#a00;'>Forbidden Action</h1>";
        echo "<p style='text-align:center;'><a href='dashboard.php'>Επιστροφή</a></p>";
        exit;
    }
}
?>
