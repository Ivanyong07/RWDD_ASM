<?php
// =================================
// * Filename : LeaderboardControllers.php
// * Date : 03/12/2026
// * Author : Ivan Yong
// * Description : For get and reset leaderboard
// =================================

// getAllLeaderboard($season_id)
// getUserLeaderboard($user_id, $season_id)
// resetLeaderboard($season_id)

class LeaderboardControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // show all leaderboard, only can be done by admin
    public function getAllLeaderboard(int $season_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT l.user_id, u.username, l.xp_point, r.rank_name
             FROM leaderboard l
             JOIN users u ON u.user_id = l.user_id
             JOIN `rank` r ON r.rank_id = l.rank_id
             WHERE l.season_id = ?
             ORDER BY l.xp_point DESC"
        );
        mysqli_stmt_bind_param($stmt, "i", $season_id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    }

    // show one user leaderboard
    public function getUserLeaderboard(int $user_id, int $season_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT l.user_id, u.username, l.xp_point, r.rank_name
             FROM leaderboard l
             JOIN users u ON u.user_id = l.user_id
             JOIN `rank` r ON r.rank_id = l.rank_id
             WHERE l.user_id = ? AND l.season_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ii", $user_id, $season_id);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    // reset leaderboard, only can be done by admin
    public function resetLeaderboard(int $season_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE leaderboard SET xp_point = 0 WHERE season_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $season_id);
        return mysqli_stmt_execute($stmt);
    }
}
