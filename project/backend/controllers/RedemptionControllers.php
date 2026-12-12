<?php
// =================================
// * Filename : RedemptionsControllers.php
// * Date : 10/11/2026
// * Author : Ivan Yong
// * Description : For create, get, update and delete redemptions
// =================================

require_once __DIR__ . '/../model/Redemptions.php';

class RedemptionsControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Create
    public function createRedemption(Redemptions $redemption)
    {
        $user_id      = $redemption->getUserId();
        $reward_id    = $redemption->getRewardId();
        $points_spend = $redemption->getPointsSpent();

        $stmt = mysqli_prepare($this->conn, "INSERT INTO redemptions(user_id, reward_id, points_spend) VALUES (?,?,?)");
        mysqli_stmt_bind_param($stmt, "iii", $user_id, $reward_id, $points_spend);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_insert_id($this->conn);
    }

    public function getAllRedemptions()
    {
        $result = mysqli_query(
            $this->conn,
            "SELECT r.redemption_id, r.user_id, r.reward_id,
                r.points_spend, r.redeemed_at,
                re.reward_item, re.description, re.points_cost, re.image,
                u.username, u.email
         FROM redemptions r
         JOIN rewards re ON re.reward_id = r.reward_id
         JOIN users u ON u.user_id = r.user_id
         ORDER BY r.redeemed_at DESC"
        );

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function getRedemptionId(int $redemption_id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT redemption_id, 
        user_id, reward_id, points_spend, redeemed_at 
        FROM redemptions WHERE redemption_id = ?");


        mysqli_stmt_bind_param($stmt, "i", $redemption_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function getRedemptionsByUserId(int $user_id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT redemption_id, user_id, reward_id, points_spend, redeemed_at FROM redemptions WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function updateRedemption(int $redemption_id, Redemptions $redemption)
    {
        $user_id      = $redemption->getUserId();
        $reward_id    = $redemption->getRewardId();
        $points_spend = $redemption->getPointsSpent();

        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE redemptions
            SET user_id = ?, reward_id = ?, points_spend = ?
          WHERE redemption_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "iiii", $user_id, $reward_id, $points_spend, $redemption_id);

        return mysqli_stmt_execute($stmt);
    }

    public function deleteRedemption(int $redemption_id)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM redemptions WHERE redemption_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $redemption_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_stmt_affected_rows($stmt);
    }

    public function redeemReward(int $reward_id, int $user_id)
    {
        mysqli_begin_transaction($this->conn);

        try {
            $stmt = mysqli_prepare($this->conn, "SELECT points_cost FROM rewards WHERE reward_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $reward_id);
            mysqli_stmt_execute($stmt);
            $reward = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if (!$reward) {
                mysqli_rollback($this->conn);
                return ["success" => false, "message" => "Reward not found."];
            }

            $stmt = mysqli_prepare($this->conn, "SELECT points_balance FROM users WHERE user_id = ? FOR UPDATE");
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            $points_spend = (int)$reward["points_cost"];

            if (!$user || (int)$user["points_balance"] < $points_spend) {
                mysqli_rollback($this->conn);
                return ["success" => false, "message" => "Not enough points balance."];
            }

            $stmt = mysqli_prepare($this->conn, "UPDATE users SET points_balance = points_balance - ? WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "ii", $points_spend, $user_id);
            mysqli_stmt_execute($stmt);

            $stmt = mysqli_prepare($this->conn, "INSERT INTO redemptions (user_id, reward_id, points_spend, redeemed_at) VALUES (?, ?, ?, NOW())");
            mysqli_stmt_bind_param($stmt, "iii", $user_id, $reward_id, $points_spend);
            mysqli_stmt_execute($stmt);

            mysqli_commit($this->conn);

            return ["success" => true, "message" => "Reward redeemed!"];
        } catch (Throwable $e) {
            mysqli_rollback($this->conn);
            throw $e;
        }
    }

    public function getUserRedemptions(int $user_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT rd.user_id, rd.reward_id, rd.points_spend, rd.redeemed_at,
                    r.reward_item, r.description, r.points_cost, r.image
            FROM redemptions rd
            JOIN rewards r ON r.reward_id = rd.reward_id
            WHERE rd.user_id = ?
            ORDER BY rd.redeemed_at DESC"
        );

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
