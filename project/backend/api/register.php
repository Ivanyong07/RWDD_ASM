<?php

require_once __DIR__ . "/../config/Cookies.php";   // must be first

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/UserControllers.php";
require_once __DIR__ . "/../validation/DataValidation.php";
require_once __DIR__ . "/../model/Users.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username  = trim($_POST["username"] ?? "");
    $email     = trim($_POST["email"] ?? "");
    $password  = $_POST["password"] ?? "";
    $age       = trim($_POST["age"] ?? "");
    $tp_number = trim($_POST["tp_number"] ?? "");
    $course    = trim($_POST["course"] ?? "");

    $emailError    = validateEmail($email);
    $passwordError = validatePassword($password);
    $ageError      = validateAge($age);
    $tpError       = validateTpNumber($tp_number);


    if ($username === "") {
        $error = "Please enter a username";
    } elseif ($emailError !== null) {
        $error = $emailError;
    } elseif ($passwordError !== null) {
        $error = $passwordError;
    } elseif ($ageError !== null) {
        $error = $ageError;
    } elseif ($tpError !== null) {
        $error = $tpError;
    } elseif ($course === "") {
        $error = "Please enter a course";
    } else {

        $controller = new UserControllers($conn);
        $existingUser = $controller->checkExistingUser($email, $tp_number, $_SESSION["user_id"]);

        if ($existingUser) {
            if ($existingUser["email"] === $email) {
                $error = "This email is already registered";
            } elseif ($existingUser["tp_number"] === $tp_number) {
                $error = "This Tp Number is already registered";
            }
        } else {

            // create new user
            $user = new Users($username, $password, $email, (int)$age, $tp_number, $course, "seed", 0, 0, "user");

            $newId = $controller->createUser($user);

            // get season id for the leaderboard and rank
            $result = mysqli_query($conn, "SELECT season_id FROM season WHERE is_active = 1 LIMIT 1");
            $season = mysqli_fetch_assoc($result);

            //  get the lowest rank
            $result = mysqli_query($conn, "SELECT rank_id FROM `rank` ORDER BY xp_require ASC LIMIT 1");
            $lowest = mysqli_fetch_assoc($result);

            // create leaderbaord for the user wiht 0 xp
            $stmt = mysqli_prepare($conn, "INSERT INTO leaderboard(user_id, rank_id, season_id, xp_point) VALUES (?,?,?,0)");
            mysqli_stmt_bind_param($stmt, "iii", $newId, $lowest['rank_id'], $season['season_id']);
            mysqli_stmt_execute($stmt);

            session_regenerate_id(true);
            $_SESSION["user_id"] = $newId;
            $_SESSION["role"] = "user";

            $_SESSION["season_id"] = $season["season_id"];

            header("Location: /RSWW/project/frontend/user/index.php");
            exit;
        }
    }
}

if ($error) {
    header("Location: ../../frontend/auth/index.html?error=" . urlencode($error));
    exit;
}
