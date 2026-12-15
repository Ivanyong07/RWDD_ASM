<?php

require_once __DIR__ . "/../config/Cookies.php";   // must be first
require_once __DIR__ . "/../controllers/OtpControllers.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . "/../validation/DataValidation.php";
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/UserControllers.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $emailError = validateEmail($email);

    if ($emailError) {
        $error = $emailError;
    } else if ($password === "") {
        $error = "Please fill in both line";
    } else {
        $controller = new UserControllers($conn);

        $result = $controller->login($email, $password);

        if ($result["status"] === "ok") {
            $user = $result["user"];

            // Password is correct, but the user is NOT logged in yet.
            // We only remember who they are until they type the OTP code.
            session_regenerate_id(true);
            $_SESSION["pending_user_id"] = $user["user_id"];
            $_SESSION["pending_role"] = $user["role"];

            $otp = new OtpControllers($conn);
            if ($otp->sendOtp((int) $user["user_id"], $user["email"], true) === "sent") {
                header("Location: ../../frontend/auth/index.html?form=otp&success=" . urlencode("We sent a 6-digit code to your email."));
                exit;
            }

            unset($_SESSION["pending_user_id"], $_SESSION["pending_role"]);
            $error = "Could not send the code to your email. Please try again later.";
        } elseif ($result["status"] === "locked") {
            $min = intdiv($result["seconds"], 60);
            $sec = $result["seconds"] % 60;
            $error = "Too many wrong passwords. Please try again in {$min}m {$sec}s.";
        } else {
            $error = "Wrong email or password";
        }
    }
}

if ($error) {
    header("Location: ../../frontend/auth/index.html?error=" . urlencode($error));
    exit;
}
// $hash = password_hash("12345678", PASSWORD_DEFAULT);
// echo "{$hash} <br>";
// var_dump(password_verify("12345678", $hash));