<?php
session_start();

require_once "database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $currentPassword = trim($_POST['current_password'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $confirmEmail = trim($_POST['confirm_email'] ?? '');

    if (empty($currentPassword) || empty($email) || empty($confirmEmail)) {

        $error = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif ($email !== $confirmEmail) {

        $error = "Email addresses do not match.";

    } else {

        $database = new CoreDatabase();
        $pdo = $database->connect();

        /*
         * Get the existing authentication account
         */
        $stmt = $pdo->prepare("
            SELECT id, password
            FROM authentication
            LIMIT 1
        ");

        $stmt->execute();

        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$account) {

            $error = "Authentication account not found.";

        } elseif (!password_verify($currentPassword, $account['password'])) {

            $error = "Current password is incorrect.";

        } else {

            /*
             * Save the email address
             */
            $update = $pdo->prepare("
                UPDATE authentication
                SET email = ?
                WHERE id = ?
            ");

            $update->execute([
                $email,
                $account['id']
            ]);

            $success = "Email address registered successfully.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register Email - GAME PRO</title>

<link rel="stylesheet" href="login.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

<style>

.register-email-link {
    margin-top: 20px;
    text-align: center;
}

.register-email-link a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

.register-email-link a:hover {
    color: #ffd700;
    text-decoration: underline;
}

.success {
    color: #ffffff;
    background: rgba(0, 128, 0, 0.65);
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.error {
    color: #ffffff;
    background: rgba(180, 0, 0, 0.65);
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 15px;
}

</style>

</head>

<body>

<div class="login-container">

    <div class="login-box">

        <i class="fas fa-envelope logo"></i>

        <h2>Register Email</h2>

        <p>
            Register your email address so you can reset your password
            if you forget it.
        </p>

        <?php if ($success) { ?>

            <div class="success">
                <?php echo htmlspecialchars($success); ?>
            </div>

        <?php } ?>

        <?php if ($error) { ?>

            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="input-group">

                <input
                    type="password"
                    name="current_password"
                    placeholder="Current Password"
                    required>

            </div>

            <div class="input-group">

                <input
                    type="email"
                    name="email"
                    placeholder="Enter Email Address"
                    required
                    autocomplete="email">

            </div>

            <div class="input-group">

                <input
                    type="email"
                    name="confirm_email"
                    placeholder="Confirm Email Address"
                    required
                    autocomplete="email">

            </div>

            <button type="submit">

                <i class="fas fa-envelope"></i>

                Register Email

            </button>

        </form>

        <div class="register-email-link">

            <a href="login.php">
                <i class="fas fa-arrow-left"></i>
                Back to Login
            </a>

        </div>

    </div>

</div>

</body>
</html>