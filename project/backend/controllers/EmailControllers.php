<?php

session_start();

require_once __DIR__ . "/../helpers/SMTPHelper.php";

class EmailControllers
{
    // Generate 6-digit OTP
    public function generateOTP()
    {
        return (string) random_int(100000, 999999);
    }

    // Send OTP to user's email
    public function sendOTP($email)
    {
        try {

            // Validate email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Invalid email address.");
            }

            // Generate OTP
            $otp = $this->generateOTP();

            // Store OTP information in session
            $_SESSION["otp"] = password_hash(
                $otp,
                PASSWORD_DEFAULT
            );

            $_SESSION["otp_expiry"] = time() + OTP_EXPIRY;

            $_SESSION["otp_attempts"] = 0;

            $_SESSION["otp_email"] = $email;

            // Email subject
            $subject = "Fun Collectors - Email Verification";

            // Email content
            $message = "
                <html>
                <body>
                    <h2>Fun Collectors</h2>

                    <p>Hello!</p>

                    <p>Your email verification OTP is:</p>

                    <h1>$otp</h1>

                    <p>This OTP will expire in 5 minutes.</p>

                    <p>Please do not share this code with anyone.</p>
                </body>
                </html>
            ";

            // Send email
            $smtp = new SMTPHelper();

            $smtp->sendEmail(
                $email,
                $subject,
                $message
            );

            return [
                "success" => true,
                "message" => "OTP sent successfully."
            ];
        } catch (Exception $e) {

            unset(
                $_SESSION["otp"],
                $_SESSION["otp_expiry"],
                $_SESSION["otp_email"]
            );

            return [
                "success" => false,
                "message" => $e->getMessage()
            ];
        }
    }

    // Verify OTP
    public function verifyOTP($inputOTP)
    {
        if (
            !isset(
                $_SESSION["otp"],
                $_SESSION["otp_expiry"],
                $_SESSION["otp_attempts"]
            )
        ) {
            return [
                "success" => false,
                "message" => "Please request a new OTP."
            ];
        }

        // Check expiration
        if (time() > $_SESSION["otp_expiry"]) {

            unset(
                $_SESSION["otp"],
                $_SESSION["otp_expiry"],
                $_SESSION["otp_attempts"],
                $_SESSION["otp_email"]
            );

            return [
                "success" => false,
                "message" => "OTP has expired."
            ];
        }

        // Limit verification attempts
        if ($_SESSION["otp_attempts"] >= 5) {

            unset(
                $_SESSION["otp"],
                $_SESSION["otp_expiry"],
                $_SESSION["otp_attempts"],
                $_SESSION["otp_email"]
            );

            return [
                "success" => false,
                "message" => "Too many attempts. Request a new OTP."
            ];
        }

        $_SESSION["otp_attempts"]++;

        // Verify OTP
        if (password_verify($inputOTP, $_SESSION["otp"])) {

            $_SESSION["email_verified"] = true;

            $_SESSION["verified_email"] = $_SESSION["otp_email"];

            unset(
                $_SESSION["otp"],
                $_SESSION["otp_expiry"],
                $_SESSION["otp_attempts"],
                $_SESSION["otp_email"]
            );

            return [
                "success" => true,
                "message" => "Email verified successfully."
            ];
        }

        return [
            "success" => false,
            "message" => "Incorrect OTP."
        ];
    }
}
