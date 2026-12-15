<?php

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/UserAchievementControllers.php";
require_once __DIR__ . "/../model/UserAchievement.php";
require_once __DIR__ . "/../helpers/common.php";


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$controllers = new UserAchievementControllers($conn);
$action = $_POST["action"] ?? $_GET["action"] ?? null;

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

switch ($method) {

    case "GET":

        header("Content-Type: application/json");

        switch ($action) {

            case "history":

                requireAdminOrMarker();

                $result = $controllers->getAllUserAchievement();

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            case "single":

                requireUser();

                $result = $controllers->getUserAchievement($_SESSION["user_id"]);

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            default:
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "invalid action"]);
                exit;
        }

    case "POST":

        requireUser();

        $id = (int)($_POST["id"] ?? 0);

        $result = $controllers->checkAndUnlockedAchievement(
            (int)$_SESSION["user_id"],
            $id
        );

        echo json_encode($result);

        exit;
}
