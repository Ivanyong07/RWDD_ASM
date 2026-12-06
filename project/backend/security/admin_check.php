<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: /RSWW/project/frontend/auth/index.html");
    exit;
}

$role = $_SESSION["role"] ?? "";

if ($role !== "admin" && $role !== "marker") {
    header("Location: /RSWW/project/frontend/user/index.php");
    exit;
}
