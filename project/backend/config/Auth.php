<?php
// =================================
// * Filename : auth.php
// * Date : 03/12/2026
// * Author : Ivan Yong
// * Description : Block marker from doing anything except GET
// =================================



if ($_SESSION["role"] === "marker" && $_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Marker can only view']);
    exit;
}
