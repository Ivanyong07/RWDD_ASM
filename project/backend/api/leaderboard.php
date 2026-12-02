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
require_once __DIR__ . '/../controller/LeaderboardControllers.php';

$controller = new LeaderboardControllers($conn);
$method     = $_SERVER['REQUEST_METHOD'];
$user_id    = isset($_GET['user_id']) ? (int) $_GET['user_id'] : null;
$season_id  = isset($_GET['season_id']) ? (int) $_GET['season_id'] : null;

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please login first']);
    exit;
}

if ($season_id === null) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'season_id is required']);
    exit;
}

switch ($method) {

    // Get
    case 'GET':
        // get one user leaderboard
        if ($user_id !== null) {
            $data = $controller->getUserLeaderboard($user_id, $season_id);

            if (!$data) {
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'User not found in leaderboard']);
                break;
            }

            echo json_encode(['success' => true, 'data' => $data]);
            break;
        }

        // get all leaderboard, admin only
        if ($_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Admin only']);
            break;
        }

        echo json_encode(['success' => true, 'data' => $controller->getAllLeaderboard($season_id)]);
        break;

    // Reset, admin only
    case 'DELETE':
        if ($_SESSION['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Admin only']);
            break;
        }

        $controller->resetLeaderboard($season_id);
        echo json_encode(['success' => true, 'message' => 'Leaderboard reset']);
        break;

    default:
        http_response_code(405);
        echo json_encode(['success' => false, 'message' => 'Method not allowed']);
        break;
}
