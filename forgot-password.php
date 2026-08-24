<?php
session_start();

require_once "database.php";

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {

        $error = "Please enter your email address.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $database = new CoreDatabase();
        $pdo = $database->connect();

        /*
         * Find the authentication account
         */
        $stmt = $pdo->prepare("
            SELECT id, email
            FROM authentication
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($account) {

            /*
             * Generate a secure random token
             */
            $token = bin2hex(random_bytes(32));

            /*
             * Store only the hash of the token
             */
            $tokenHash = hash('sha256', $token);

            /*
             * Token expires after 30 minutes
             */
            $expiresAt = date(
                'Y-m-d H:i:s',
                time() + (30 * 60)
            );

            /*
             * Remove previous unused reset requests
             */
            $delete = $pdo->prepare("
                DELETE FROM password_resets
                WHERE authentication_id = ?
            ");

            $delete->execute([$account['id']]);

            /*
             * Store the new reset request
             */
            $insert = $pdo->prepare("
                INSERT INTO password_resets
                (
                    authentication_id,
                    token_hash,
                    expires_at
                )
                VALUES (?, ?, ?)
            ");

            $insert->execute([
                $account['id'],
                $tokenHash,
                $expiresAt
            ]);

            /*
             * Reset link
             *
             * We will configure email sending
             * in the next step.
             */
            $resetLink = "http://localhost/GAMEPRO/reset-password.php?token=" . urlencode($token);

            /*
             * TEMPORARY MESSAGE FOR TESTING
             *
             * We will replace this with an actual email.
             */
            $message = "Reset link generated. For testing: " . $resetLink;

        } else {

            /*
             * Don't reveal whether an email exists.
             */
            $message = "If that email address is registered, a password reset link has been generated.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Forgot Password - GAME PRO</title>

<link rel="stylesheet" href="login.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="login-container">

    <div class="login-box">

        <i class="fas fa-key logo"></i>

        <h2>Forgot Password?</h2>

        <p>
            Enter your email address and we will help you reset your password.
        </p>

        <?php if ($error != "") { ?>

            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>

        <?php if ($message != "") { ?>

            <div class="success">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="input-group">

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email address"
                    required
                    autocomplete="email">

            </div>

            <button type="submit">

                <i class="fas fa-paper-plane"></i>

                Send Reset Link

            </button>

        </form>

        <br>

        <a href="login.php">

            <i class="fas fa-arrow-left"></i>

            Back to Login

        </a>

    </div>

</div>

</body>
</html>