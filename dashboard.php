<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];

switch ($role) {
    case 'Administrator':
        header("Location: admin_dashboard.php");
        break;
    case 'Teacher':
        header("Location: teacher_dashboard.php");
        break;
    case 'Student':
        header("Location: student_dashboard.php");
        break;
    case 'Parent':
        header("Location: parent_dashboard.php");
        break;
    default:
        echo "Invalid role.";
        exit;
}
?>
