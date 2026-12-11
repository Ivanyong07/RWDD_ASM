<?php

require_once __DIR__ . "/../model/Rank.php";
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/RankControllers.php";
require_once __DIR__ . "/../helpers/common.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

                $result = $controller->getUserRank($_SESSION["user_id"]);

                echo json_encode([
                    "success" => true,
                    "data" => $result
                ]);

                exit;

            case "next":

                requireUser();

                if (($_SESSION["role"] ?? "") === "user") {
                    $rankController = new RankControllers($conn);
                    $myRank = $rankController->getUserRank($_SESSION["user_id"]);

                    $result["rank"] = $myRank;
                    $result["next_rank"] = $rankController->getNextRank((int)($myRank["xp_point"] ?? 0));
                }

                echo json_encode(["success" => true, "data" => $result]);
                exit;
        }
}
