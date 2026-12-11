<?php


require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/RedemptionControllers.php";
require_once __DIR__ . "/../model/Redemptions.php";
require_once __DIR__ . "/../helpers/common.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$action = $_POST["action"] ?? $_GET["action"] ?? null;
$controllers = new RedemptionsControllers($conn);


$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

switch ($method) {

    case "GET":
        switch ($action) {

            case "all":

                requireAdminOrMarker();

                header("Content-Type: application/json");

                $result = $controllers->getAllRedemptions();

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            case "single":

                requireUser();


                $result = $controllers->getUserRedemptions($_SESSION["user_id"]);

                echo json_encode(["success" => true, "data" => $result]);
                exit;


            default:
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "invalid action"]);
                exit;
        }

    case "POST":

        requireUser();

        header("Content-Type: application/json");

        if ($id === false || $id === null || $id <= 0) {
            echo json_encode(["success" => false, "message" => "Invalid reward id"]);
            exit;
        }

        $result = $controllers->redeemReward($id, $_SESSION["user_id"]);

        echo json_encode($result);
        exit;
}
