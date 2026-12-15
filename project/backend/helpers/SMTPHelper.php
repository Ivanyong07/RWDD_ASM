<?php

require_once __DIR__ . "/../config/EmailConfig.php";

class SMTPHelper
{
    private $socket;

    // Read SMTP server response
    private function readResponse()
    {
        $response = "";

        while ($line = fgets($this->socket, 515)) {
            $response .= $line;

            // SMTP multiline response ends with a space after status code
            if (isset($line[3]) && $line[3] === " ") {
                break;
            }
        }

        return $response;
    }

    // Send SMTP command and validate response
    private function sendCommand($command, $expectedCode)
    {
        if ($command !== null) {
            fwrite($this->socket, $command . "\r\n");
        }

        $response = $this->readResponse();

        if (substr($response, 0, 3) != $expectedCode) {
            throw new Exception("SMTP Error: " . trim($response));
        }

        return $response;
    }

    // Establish SMTP connection
    public function connectSMTP()
    {
        $this->socket = fsockopen(
            SMTP_HOST,
            SMTP_PORT,
            $errorCode,
            $errorMessage,
            30
        );

        if (!$this->socket) {
            throw new Exception("Connection failed: " . $errorMessage);
        }

        stream_set_timeout($this->socket, 30);

        $this->sendCommand(null, "220");

        // Introduce application to SMTP server
        $this->sendCommand("EHLO localhost", "250");

        // Request TLS encryption
        $this->sendCommand("STARTTLS", "220");

        $tls = stream_socket_enable_crypto(
            $this->socket,
            true,
            STREAM_CRYPTO_METHOD_TLS_CLIENT
        );

        if ($tls !== true) {
            throw new Exception("TLS encryption failed.");
        }

        // Introduce application again after TLS
        $this->sendCommand("EHLO localhost", "250");

        return true;
    }

    // Authenticate Gmail SMTP account
    private function authenticateSMTP()
    {
        $this->sendCommand("AUTH LOGIN", "334");

        $this->sendCommand(
            base64_encode(SMTP_USERNAME),
            "334"
        );

        $this->sendCommand(
            base64_encode(SMTP_PASSWORD),
            "235"
        );

        return true;
    }

    // Send email
    public function sendEmail($receiver, $subject, $message)
    {
        try {

            $this->connectSMTP();

            $this->authenticateSMTP();

            // Specify sender
            $this->sendCommand(
                "MAIL FROM:<" . SMTP_USERNAME . ">",
                "250"
            );

            // Specify recipient
            $this->sendCommand(
                "RCPT TO:<" . $receiver . ">",
                "250"
            );

            // Start email content
            $this->sendCommand("DATA", "354");

            $headers = [
                "From: Fun Collectors <" . SMTP_USERNAME . ">",
                "To: " . $receiver,
                "Subject: " . $subject,
                "MIME-Version: 1.0",
                "Content-Type: text/html; charset=UTF-8"
            ];

            $emailContent = implode("\r\n", $headers);
            $emailContent .= "\r\n\r\n";
            $emailContent .= $message;

            // Prevent SMTP commands being interpreted inside email body
            $emailContent = preg_replace(
                '/(?m)^\./',
                '..',
                $emailContent
            );

            fwrite(
                $this->socket,
                $emailContent . "\r\n.\r\n"
            );

            $this->sendCommand(null, "250");

            $this->sendCommand("QUIT", "221");

            fclose($this->socket);

            return true;
        } catch (Exception $e) {

            if (is_resource($this->socket)) {
                fclose($this->socket);
            }

            error_log($e->getMessage());

            throw $e;
        }
    }
}
