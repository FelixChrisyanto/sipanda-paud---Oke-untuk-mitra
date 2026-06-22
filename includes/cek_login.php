<?php
// cek_login.php - Global session and role access check
// Usage: include '../includes/cek_login.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// 2. Role-based folder access protection
// Get the current directory name (e.g., 'admin', 'guru', 'ortu')
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Mapping folder names to session roles
// This ensures that an 'ortu' user cannot manually type '/admin/dashboard.php'
$role_mapping = [
    'admin' => 'admin',
    'guru' => 'guru',
    'tu' => 'tu',
    'kepsek' => 'kepsek',
    'ortu' => 'ortu'
];

if (isset($role_mapping[$current_dir])) {
    $required_role = $role_mapping[$current_dir];
    
    // If user's role doesn't match the folder role, redirect to their own dashboard
    if ($_SESSION['role'] !== $required_role) {
        // Special case: Admin can access everything? 
        // User asked for "folder tiap role", usually implies separation.
        // For now, strict separation:
        header("Location: ../" . $_SESSION['role'] . "/dashboard.php");
        exit;
    }
}
?>
