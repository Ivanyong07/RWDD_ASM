<?php

// getAllRank()
// getRankId($id)
// createRank($rank)
// updateRank($id, $rank)
// deleteRank($id)

// season -> rank -> leaderboard -> user 

require_once __DIR__ . "/../model/Rank.php";
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/RankControllers.php";
require_once __DIR__ . "/../helpers/common.php";

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$action = $_POST["action"] ?? $_GET["action"] ?? null;
$controller = new RankControllers($conn);

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

switch ($method) {

    case "GET":

        $data = ['all_rank' => $controller->getAllRank()];

        // normal user also gets own rank
        if ($_SESSION['role'] !== 'admin') {
            $data['my_rank'] = $controller->getUserRank($_SESSION['user_id'], $_SESSION['season_id']);
        }

        echo json_encode(['success' => true, 'data' => $data]);
        break;
}
