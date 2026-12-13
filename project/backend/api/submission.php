<?php

// Admin
// update is put
// dleete is delete
// create post only can be done by admin

// User
// join challenge intial post
// user can review their challenge and submission
// user can get all the challenge and their "mine" challenge
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/SubmissionControllers.php";
require_once __DIR__ . "/../controllers/ChallengeControllers.php";
require_once __DIR__ . "/../helpers/common.php";
require_once __DIR__ . "/../model/Submissions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$action = $_POST["action"] ?? $_GET["action"] ?? null;

$controllers = new SubmissionControllers($conn);
$challengeControllers = new ChallengeController($conn);

$imageFolder = __DIR__ . "/../../frontend/images/submissions/";
$imagePath   = "images/submissions/";

$id = isset($_POST["id"]) ? filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT) : false;

switch ($method) {

    case "GET":

        header("Content-Type: application/json");

        switch ($action) {

            case "all":

                requireAdminOrMarker();

                $result = $controllers->getAllSubmissions();

                // the photo is saved as images/submissions/xxx.jpg, the admin pages are one folder deeper
                foreach ($result as &$row) {
                    $row["photo"] = $row["photo_path"] ? "../" . $row["photo_path"] : "";
                    unset($row["photo_path"]);
                }
                unset($row);

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            case "single":
                requireUser();

                $result = $controllers->getSubmissionsByUserId($_SESSION["user_id"]);

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            default:
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "invalid action"]);
                exit;
        }

        break;

    case "PUT":

        // approve or reject: id, action ("approve" or "reject"), reason
        header("Content-Type: application/json");


        switch ($action) { // user can only submit the photo
            case "user":

                requireUser();

                $img = saveImage("image", $imageFolder, $imagePath);

                if (!$img) {
                    http_response_code(422);
                    echo json_encode(["success" => false, "error" => "Image upload failed"]);
                    exit;
                }

                $result = $controllers->submitPhoto($id, $_SESSION["user_id"], $img);
                echo json_encode(["success" => true, "data" => $result]);
                var_dump([
                    "submission_id" => $id,
                    "user_id" => $_SESSION["user_id"],
                    "photo_path" => $img
                ]);
                exit;

            case "admin":
                requireAdminOrMarker();

                $status = $_POST["status"];
                $reason = $_POST["reason"];

                if ($id === false || $id === null || $id <= 0) {
                    http_response_code(422);
                    echo json_encode(["error" => "Invalid submission id"]);
                    exit;
                }

                if (!in_array($status, ["approve", "reject"], true)) {
                    http_response_code(422);
                    echo json_encode(["error" => 'Action must be "approve" or "reject"']);
                    exit;
                }

                $result = $controllers->reviewSubmission($id, $_SESSION["user_id"], $status, $reason);

                echo json_encode(["success" => true, "data" => $result]);
                exit;
        }



    case "DELETE":

        requireAdminOrMarker();

        if ($id === false || $id === null || $id <= 0) {
            http_response_code(422);
            echo json_encode(["error" => "Invalid submission id"]);
            exit;
        }

        $result = $controllers->deleteSubmission($id);

        echo json_encode(["success" => true, "data" => $result]);
        exit;
}
