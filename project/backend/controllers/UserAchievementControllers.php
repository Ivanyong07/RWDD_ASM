<?php
// =================================
// * Filename : UserAchievementControllers.php
// * Date : 10/11/2026
// * Author : Ivan Yong
// * Description : For unlocking, getting and removing user achievements
// =================================

require_once __DIR__ . '/../model/UserAchievement.php';
require_once __DIR__ . "/../controllers/UserControllers.php";
require_once __DIR__ . "/../controllers/AchievementControllers.php";

class UserAchievementControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function checkAndUnlockedAchievement(int $user_id, int $achievement_id)
    {
        // 1. get the achievement
        $stmt = mysqli_prepare($this->conn, "SELECT requirement_value FROM achievement WHERE achievement_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $achievement_id);
        mysqli_stmt_execute($stmt);
        $achievement = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$achievement) {
            return ["success" => false, "message" => "Achievement not found."];
        }

        // 2. already unlocked?
        $stmt = mysqli_prepare($this->conn, "SELECT 1 FROM user_achievement WHERE user_id = ? AND achievement_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $achievement_id);
        mysqli_stmt_execute($stmt);

        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            return ["success" => false, "message" => "Already unlocked."];
        }

        // 3. user's xp from the leaderboard
        $stmt = mysqli_prepare($this->conn, "SELECT xp_points FROM leaderboard WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        $xp = (int)($row["xp_points"] ?? 0);

        if ($xp < (int)$achievement["requirement_value"]) {
            return ["success" => false, "message" => "Not enough XP. You have {$xp}, need {$achievement["requirement_value"]}."];
        }

        // 4. unlock
        $stmt = mysqli_prepare($this->conn, "INSERT INTO user_achievement (user_id, achievement_id, unlocked_at) VALUES (?, ?, NOW())");
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $achievement_id);
        if (!mysqli_stmt_execute($stmt)) {
            return ["success" => false, "message" => "Failed to unlock achievement."];
        }

        return ["success" => true, "message" => "Achievement unlocked!"];
    }

    public function getAllUserAchievement()
    {
        $result = mysqli_query(
            $this->conn,
            "SELECT ua.user_id, ua.achievement_id, ua.unlocked_at,
                a.achievement_name, a.achievement_description, a.achievement_image,
                u.username
         FROM user_achievement ua
         JOIN achievement a ON a.achievement_id = ua.achievement_id
         JOIN users u ON u.user_id = ua.user_id
         ORDER BY ua.unlocked_at DESC"
        );

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function getUserAchievement(int $user_id) // display all the achievement unlocked by a user
    {
        $stmt = mysqli_prepare($this->conn, "SELECT ua.user_id, ua.achievement_id, ua.unlocked_at, a.achievement_name, 
        a.achievement_description, a.achievement_image, a.requirement_value FROM user_achievement ua JOIN achievement a ON 
        a.achievement_id = ua.achievement_id WHERE ua.user_id = ?");

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
