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

        header("Content-Type: application/json");

        switch ($action) {

            case "all":

                requireLogin();

                $result = $controller->getAllRank();

                echo json_encode([
                    "success" => true,
                    "data" => $result
                ]);

                exit;




            case "single":

                requireUser();

                $result = $controller->getUserRank($_SESSION["session_id"], $_SESSION["user_id"]);

                echo json_encode([
                    "success" => true,
                    "data" => $result
                ]);

                exit;
        }
}
