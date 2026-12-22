<?php
require_once __DIR__ . "/../controllers/UserControllers.php";
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Users.php";
require_once __DIR__ . "/../helpers/common.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header("Content-Type: application/json");

function fail($message)
{
    echo json_encode(["success" => false, "error" => $message]);
    exit;
}

$user_id = $_SESSION["user_id"] ?? null;
if (!$user_id) fail("Not logged in");

// folder on the computer, and the path that goes into the database
$saved = saveImage("profile_picture", __DIR__ . "/../../frontend/images/user_profile/", "images/user_profile/");

if ($saved === null) fail("No picture chosen");
if ($saved === false) fail("Upload failed. Use a JPG, PNG or WEBP picture of 2 MB or smaller");

$controllers = new UserControllers($conn);
$old = $controllers->getUserById($user_id)["profile_picture"] ?? null;

if ($controllers->updateProfilePicture($user_id, $saved) === false) {
    unlink(__DIR__ . "/../../frontend/" . $saved);
    fail("Could not update the profile");
}

// remove the previous picture (only if it is inside the user_profile folder)
if ($old && strpos($old, "images/user_profile/") === 0 && strpos($old, "..") === false) {
    @unlink(__DIR__ . "/../../frontend/" . $old);
}

echo json_encode(["success" => true, "filename" => $saved]);