<?php
require_once __DIR__ . "/../controllers/UserControllers.php";
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Users.php";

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

$file = $_FILES["profile_picture"] ?? null;
if (!$file || $file["error"] !== UPLOAD_ERR_OK) fail("Upload failed");
if ($file["size"] > 2 * 1024 * 1024) fail("Picture must be 2 MB or smaller");

$allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
if (!isset($allowed[$mime])) fail("Only JPG, PNG or WEBP pictures are allowed");

$folder = __DIR__ . "/../images/user_profile/";
if (!is_dir($folder)) mkdir($folder, 0755, true);

$filename = "user_" . $user_id . "_" . bin2hex(random_bytes(8)) . "." . $allowed[$mime];
if (!move_uploaded_file($file["tmp_name"], $folder . $filename)) fail("Could not save the picture");

$controllers = new UserControllers($conn);
$old = $controllers->getUserById($user_id)["profile_picture"] ?? null;

if ($controllers->updateProfilePicture($user_id, $filename) === false) {
    unlink($folder . $filename);
    fail("Could not update the profile");
}

if ($old && basename($old) === $old) @unlink($folder . $old);   // remove the old picture

echo json_encode(["success" => true, "filename" => $filename]);