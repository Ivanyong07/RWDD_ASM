<?php

require_once __DIR__ . "/../helpers/commom.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

requireLogin();

header("Content-Type: application/json");
echo json_encode(["success" => true, "role" => $_SESSION["role"]]);
