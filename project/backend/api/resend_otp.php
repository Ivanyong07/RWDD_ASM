<?php

session_start();
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/userControllers.php";
require_once __DIR__ . "/../controllers/OtpControllers.php";

$auth = "../../frontend/auth/index.html";

if (empty($_SESSION["pending_user_id"])) {
    header("Location: $auth?error=" . urlencode("Please login first"));
    exit;
}

$user_id = (int) $_SESSION["pending_user_id"];

$users = new UserControllers($conn);
$user  = $users->getUserById($user_id);

$otp    = new OtpControllers($conn);
$result = $otp->sendOtp($user_id, $user["email"]); // 60 second cooldown applies here

if ($result === "sent") {
    header("Location: $auth?form=otp&success=" . urlencode("A new code was sent to your email."));
} elseif ($result === "wait") {
    header("Location: $auth?form=otp&error=" . urlencode("Please wait 60 seconds before asking for a new code."));
} else {
    header("Location: $auth?form=otp&error=" . urlencode("Could not send the email. Please try again later."));
}
exit;
