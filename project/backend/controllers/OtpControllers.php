<?php
// =================================
// * Filename : OtpControllers.php
// * Description : Create + email + check the 6-digit login code (OTP)
// =================================
require_once __DIR__ . "/../helpers/SMTPHelper.php";

class OtpControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Create a new code and email it.
    // Returns: "sent"  = email sent
    //          "wait"  = asked again within 60 seconds (only when $force is false)
    //          "fail"  = the email could not be sent
    public function sendOtp(int $user_id, string $email, bool $force = false): string
    {
        if (!$force) {
            $stmt = mysqli_prepare($this->conn, "SELECT last_sent FROM otps WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            $old = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

            if ($old && time() - (int) $old["last_sent"] < 60) {
                return "wait";
            }
        }

        // random_int is secure (never use rand() for codes). Example result: "048213"
        $code = str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);

        // Save only the HASH of the code, never the real code
        $hash    = password_hash($code, PASSWORD_DEFAULT);
        $now     = time();
        $expires = $now + 5 * 60; // valid for 5 minutes

        // REPLACE = overwrite the old code of this user (one active code per user)
        $stmt = mysqli_prepare($this->conn, "REPLACE INTO otps (user_id, code_hash, expires_at, attempts, last_sent) VALUES (?, ?, ?, 0, ?)");
        mysqli_stmt_bind_param($stmt, "isii", $user_id, $hash, $expires, $now);
        mysqli_stmt_execute($stmt);

        $smtp = new SMTPHelper();

        return $smtp->sendEmail(
            $email,
            "Fun Collectors - Login OTP",
            "Your OTP code is: " . htmlspecialchars($code) .
                "<br>This code expires in 5 minutes."
        ) ? "sent" : "fail";
    }

    // Check the code the user typed.
    // Returns: "ok", "wrong", or "expired" (expired, missing, or 5 wrong tries already)
    public function verifyOtp(int $user_id, string $input): string
    {
        $stmt = mysqli_prepare($this->conn, "SELECT code_hash, expires_at, attempts FROM otps WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        if (!$row || time() > (int) $row["expires_at"] || (int) $row["attempts"] >= 5) {
            return "expired";
        }

        if (!password_verify($input, $row["code_hash"])) {
            $stmt = mysqli_prepare($this->conn, "UPDATE otps SET attempts = attempts + 1 WHERE user_id = ?");
            mysqli_stmt_bind_param($stmt, "i", $user_id);
            mysqli_stmt_execute($stmt);
            return "wrong";
        }

        // Correct: delete it so the same code can never be used twice
        $stmt = mysqli_prepare($this->conn, "DELETE FROM otps WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        return "ok";
    }
}
