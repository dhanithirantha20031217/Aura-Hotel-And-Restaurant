<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkAuth($allowed_role = null) {
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
        header("Location: ../index.php");
        exit;
    }
    
    if ($allowed_role && $_SESSION['role'] !== $allowed_role) {
        // Unauthorized access -> redirect to assigned dashboard
        header("Location: ../dashboards/" . $_SESSION['role'] . ".php");
        exit;
    }
}
?>