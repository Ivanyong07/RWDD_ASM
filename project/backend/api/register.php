<?php

require_once __DIR__ . "/../config/Cookies.php";   // must be first
require_once __DIR__ . "/../helpers/SMTPHelper.php";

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

        // is this email or TP number already used?
        $existingUser = $controller->findByEmailOrTp($email, $tp_number);

        if ($existingUser) {
            if ($existingUser["email"] === $email) {
                $error = "This email is already registered";
            } elseif ($existingUser["tp_number"] === $tp_number) {
                $error = "This Tp Number is already registered";
            }
        } else {

            // create new user
            $user = new Users($username, $password, $email, (int)$age, $tp_number, $course, "seed", 0, 0, "user");

            try {
                $newId = $controller->createUser($user);
            } catch (mysqli_sql_exception $e) {
                // 1062 = duplicate entry: the UNIQUE index on email blocked a double click
                if ($e->getCode() === 1062) {
                    header("Location: ../../frontend/auth/index.html?form=register&error=" . urlencode("This email is already registered"));
                    exit;
                }
                throw $e;
            }

            // send the welcome email (if it fails, registration still works)
            if ($newId) {
                $smtp = new SMTPHelper();

                $smtp->sendEmail($email, "Welcome to Fun Collectors!", "Hello " . htmlspecialchars($username) . ",<br>Welcome to Fun Collectors! Your account has been created successfully.");
            }

            //  get the lowest rank
            $result = mysqli_query($conn, "SELECT rank_id FROM `rank` ORDER BY xp_required ASC LIMIT 1");
            $lowest = mysqli_fetch_assoc($result);

            // create leaderbaord for the user wiht 0 xp
            $stmt = mysqli_prepare($conn, "INSERT INTO leaderboard(user_id, rank_id, xp_pointS) VALUES (?,?,0)");
            mysqli_stmt_bind_param($stmt, "ii", $newId, $lowest['rank_id']);
            mysqli_stmt_execute($stmt);

            session_regenerate_id(true);
            $_SESSION["user_id"] = $newId;
            $_SESSION["role"] = "user";


            header("Location: ../../frontend/user/index.php");
            exit;
        }
    }
}

if ($error) {
    header("Location: ../../frontend/auth/index.html?error=" . urlencode($error));
    exit;
}
