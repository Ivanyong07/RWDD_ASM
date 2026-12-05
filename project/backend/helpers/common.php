<?php

function goBack(string $location)
{
    header("Location: " . $location);
    exit;
}

function requireLogin() // for all the user such as get the leaderboard or rank
{
    if (empty($_SESSION["user_id"])) {
        http_response_code(401);
        header("Content-Type: application/json");
        echo json_encode(["success" => false, "error" => "Not logged in"]);
        exit;
    }
}

function denyJson(int $status, string $message) // set http code
{
    http_response_code($status);
    header("Content-Type: application/json");
    echo json_encode(["success" => false, "error" => $message]);
    exit;
}

function requireAdmin(string $location = "") // only admin can perform the function
{
    if (($_SESSION["role"] ?? "") !== "admin") {

        if ($location === "") {
            denyJson(403, "Admin only");
        }
    } else {
        goBack($location);
    }
}

function requireUser() // only user can perform the function
{
    if (($_SESSION["role"] ?? "") !== "user") {
        denyJson(403, "User only");
    }
}

function requireAdminOrMarker() // allow both role to use it
{

    $role = $_SESSION["role"];
    if ($role !== "admin" && $role !== "marker") {
        denyJson(403, "Admin or marker only");
    }
}


function saveImage(string $field, string $folder, string $path)
{
    // check is the file is uploaded
    if (!isset($_FILES[$field]) || $_FILES[$field]["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    //store the field into $_FILES
    // [
    //     "name" => "photo.jpg",
    //     "type" => "image/jpeg",
    //     "tmp_name" => "/tmp/php123",
    //     "error" => 0,
    //     "size" => 102400
    // ]
    $file = $_FILES[$field];

    if ($file["error"] !== UPLOAD_ERR_OK || $file["size"] > 2 * 1024 * 1024) {
        return false;
    }

    $types = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);

    if (!isset($types[$mime])) {
        return false;
    }

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $name = bin2hex(random_bytes(8)) . "." . $types[$mime];

    if (!move_uploaded_file($file["tmp_name"], $folder . $name)) {
        return false;
    }

    return $path . $name;
}
