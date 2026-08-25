<?php
session_start();
require_once "database.php";

$db = new CoreDatabase();
$pdo = $db->connect();

$error = "";
$success = "";

// Make sure the user came from forgot-password.php
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot-password.php");
    exit();
}

$email = $_SESSION['reset_email'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $password = $_POST['password'] ?? "";
    $confirm_password = $_POST['confirm_password'] ?? "";

    // Check password fields
    if (empty($password) || empty($confirm_password)) {

        $error = "Please fill in both password fields.";

    } elseif ($password !== $confirm_password) {

        $error = "The passwords do not match.";

    } elseif (strlen($password) < 8) {

        $error = "Password must be at least 8 characters long.";

    } else {

        // Securely hash the new password
        $hashed_password = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        // Update password
        $stmt = $pdo->prepare("
            UPDATE authentication
            SET password = ?
            WHERE email = ?
        ");

        $stmt->execute([
            $hashed_password,
            $email
        ]);

        // Remove reset session
        unset($_SESSION['reset_email']);

        $success = "Your password has been changed successfully.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Reset Password - GamePro</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            font-family: Arial, sans-serif;

            background: #0b1f17;
        }

        .reset-container {

            width: 100%;
            max-width: 420px;

            padding: 35px;

            background: darkgreen;

            border-radius: 20px;

            box-shadow:
                0 10px 30px rgba(0, 0, 0, 0.4);
        }

        h2 {
            margin-top: 0;

            text-align: center;

            color: #ffd700;
        }

        p {
            text-align: center;

            color: white;

            line-height: 1.5;
        }

        label {
            display: block;

            margin-bottom: 8px;

            color: white;

            font-weight: bold;
        }

        input {
            width: 100%;

            padding: 13px;

            border: none;

            border-radius: 10px;

            margin-bottom: 15px;

            font-size: 16px;

            outline: none;
        }

        input:focus {
            box-shadow:
                0 0 0 3px rgba(255, 215, 0, 0.3);
        }

        button {
            width: 100%;

            padding: 13px;

            border: none;

            border-radius: 10px;

            background: #300445;

            color: white;

            font-size: 16px;

            font-weight: bold;

            cursor: pointer;

            transition: 0.2s;
        }

        button:hover {
            background: white;

            color: #300445;
        }

        .success {
            margin-bottom: 15px;

            padding: 12px;

            border-radius: 8px;

            background: #d4edda;

            color: #155724;
        }

        .error {
            margin-bottom: 15px;

            padding: 12px;

            border-radius: 8px;

            background: #f8d7da;

            color: #721c24;
        }

        .email {
            color: #ffd700;

            font-weight: bold;
        }

        .back {
            display: block;

            margin-top: 15px;

            text-align: center;

            color: white;

            text-decoration: none;
        }

        .back:hover {
            color: #ffd700;
        }

    </style>

</head>

<body>

<div class="reset-container">

    <h2>Reset Password</h2>

    <p>
        Create a new password for:
    </p>

    <p class="email">
        <?= htmlspecialchars($email) ?>
    </p>

    <?php if (!empty($error)): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <?php if (!empty($success)): ?>

        <div class="success">
            <?= htmlspecialchars($success) ?>
        </div>

        <a href="login.php" class="back">
            Continue to Login
        </a>

    <?php else: ?>

        <form method="POST">

            <label for="password">
                New Password
            </label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter new password"
                minlength="8"
                required
            >

            <label for="confirm_password">
                Confirm New Password
            </label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                placeholder="Confirm new password"
                minlength="8"
                required
            >

            <button type="submit">
                Reset Password
            </button>

        </form>

    <?php endif; ?>

</div>

</body>

</html>