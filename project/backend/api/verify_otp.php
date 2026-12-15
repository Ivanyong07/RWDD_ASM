<?php

session_start();
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/OtpControllers.php";

$auth = "../../frontend/auth/index.html";

// The user must have passed the password step first
if (empty($_SESSION["pending_user_id"])) {
    header("Location: $auth?error=" . urlencode("Please login first"));
    exit;
}

$user_id = (int) $_SESSION["pending_user_id"];
$code    = trim($_POST["otp"] ?? "");

if (!preg_match('/^[0-9]{6}$/', $code)) {
    header("Location: $auth?form=otp&error=" . urlencode("Please enter the 6-digit code"));
    exit;
}

$otp    = new OtpControllers($conn);
$result = $otp->verifyOtp($user_id, $code);

if ($result === "ok") {
    // NOW the user is really logged in
    $role = $_SESSION["pending_role"];

    session_regenerate_id(true);
    unset($_SESSION["pending_user_id"], $_SESSION["pending_role"]);
    $_SESSION["user_id"] = $user_id;
    $_SESSION["role"]    = $role;

    if ($role === "admin") {
        header("Location: ../../frontend/admin-marker/index.php");
    } else {
        header("Location: ../../frontend/user/index.php");
    }
    exit;
}

if ($result === "wrong") {
    header("Location: $auth?form=otp&error=" . urlencode("Wrong code. Please try again."));
    exit;
}

// expired / too many wrong tries: start again from the login page
unset($_SESSION["pending_user_id"], $_SESSION["pending_role"]);
header("Location: $auth?error=" . urlencode("Code expired or too many wrong tries. Please login again."));
exit;
