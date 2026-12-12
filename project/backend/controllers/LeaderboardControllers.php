<?php
// =================================
// * Filename : LeaderboardControllers.php
// * Date : 03/12/2026
// * Author : Ivan Yong
// * Description : For get and reset leaderboard
// =================================


class LeaderboardControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // show all leaderboard, only can be done by admin
    public function getAllLeaderboard()
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT l.user_id, u.username, u.profile_picture, l.xp_points, r.rank_name, r.xp_required
             FROM leaderboard l
             JOIN users u ON u.user_id = l.user_id
             JOIN `rank` r ON r.rank_id = l.rank_id
             ORDER BY l.xp_points DESC"
        );
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    }

    // show one user leaderboard
    public function getUserLeaderboard(int $user_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT l.user_id, u.username, u.profile_picture, l.xp_points, r.rank_name
             FROM leaderboard l
             JOIN users u ON u.user_id = l.user_id
             JOIN `rank` r ON r.rank_id = l.rank_id
             WHERE l.user_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }
}
