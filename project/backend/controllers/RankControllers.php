<?php
// =================================
// * Filename : RankControllers.php
// * Date : 23/11/2026
// * Author : Ivan Yong
// * Description : For create, get, update and delete ranks
// =================================

// getAllRank()
// getRankId($id)
// createRank($rank)
// updateRank($id, $rank)
// deleteRank($id)

require_once __DIR__ . '/../model/Rank.php';

class RankControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // show all available rank
    public function getAllRank()
    {
        $result = mysqli_query($this->conn, "SELECT rank_id, rank_name, xp_required FROM `rank` ORDER BY xp_required ASC");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }


    public function getUserRank(int $user_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT r.rank_id, r.rank_name, r.xp_required, l.xp_points
             FROM leaderboard l
             JOIN `rank` r ON r.rank_id = l.rank_id
             WHERE l.user_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function addXpToLeaderboard(int $user_id, int $challenge_id)
    {
        // 1. Add XP to leaderboard
        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE leaderboard
         SET xp_points = xp_points + (
             SELECT xp_reward
             FROM challenges
             WHERE challenge_id = ?
         )
         WHERE user_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ii", $challenge_id, $user_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        // 2. Add points to users table
        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE users
         SET points_balance = points_balance + (
             SELECT points_reward
             FROM challenges
             WHERE challenge_id = ?
         )
         WHERE user_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "ii", $challenge_id, $user_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        // 3. Update user's rank based on XP
        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE leaderboard
         SET rank_id = (
             SELECT rank_id
             FROM `rank`
             WHERE xp_required <= leaderboard.xp_points
             ORDER BY xp_required DESC
             LIMIT 1
         )
         WHERE user_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $user_id);

        return mysqli_stmt_execute($stmt);
    }

    public function getNextRank(int $xp)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT rank_id, rank_name, xp_required FROM `rank`
         WHERE xp_required > ? ORDER BY xp_required ASC LIMIT 1"
        );
        mysqli_stmt_bind_param($stmt, "i", $xp);
        mysqli_stmt_execute($stmt);

        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
    }
}
