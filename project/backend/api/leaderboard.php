<?php
// =================================
// * Filename : leaderboard.php
// * Date : 03/12/2026
// * Author : Ivan Yong
// * Description : API for get and reset leaderboard
// =================================

header('Content-Type: application/json; charset=utf-8');
session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../controllers/LeaderboardControllers.php';
require_once __DIR__ . "/../helpers/common.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$controller = new LeaderboardControllers($conn);

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$action = $_POST["action"] ?? $_GET["action"] ?? null;

$user_id    = isset($_GET['user_id']) ? (int) $_GET['user_id'] : null;
$season_id  = isset($_GET['season_id']) ? (int) $_GET['season_id'] : null;

switch ($method) {

    // Get
    case 'GET':

        header("Content-Type: application/json");

        switch ($action) {

            case "all":

                requireLogin();
                $result = $controller->getAllLeaderboard($_SESSION["season_id"]);
                echo json_encode([
                    "success" => true,
                    "data" => $result
                ]);

                exit;

            case "single":

                requireUser();

                $result = $controller->getUserLeaderboard($_SESSION["user_id"], $_SESSION["season_id"]);

                echo json_encode(["success" => true, "data" => $result]);

                exit;
        }
        exit;

        // Reset, admin only
    case 'DELETE':
        requireAdmin("../../frontend/admin-marker/leaderboard.php?auth=not_allowed");

        $controller->resetLeaderboard($_SESSION[$season_id]);
        echo json_encode(['success' => true, 'message' => 'Leaderboard reset']);
        break;
}
