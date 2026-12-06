<?php

require_once __DIR__ . "/../helpers/common.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];


switch ($method) {

    case "GET":
        requireLogin();
        header("Content-Type: application/json");
        echo json_encode(["success" => true, "role" => $_SESSION["role"]]);
        exit;

    default:
        http_response_code(405);
        header("Content-Type: application/json");
        echo json_encode(["success" => false, "error" => "Method not allowed"]);
        exit;
}
