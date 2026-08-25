<?php
session_start();
require_once "database.php";

$db = new CoreDatabase();
$pdo = $db->connect();

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");

    if (empty($email)) {

        $error = "Please enter your email address.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Check whether the email exists in the authentication table
        $stmt = $pdo->prepare("
            SELECT id, email
            FROM authentication
            WHERE email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch();

       if ($user) {

    $_SESSION['reset_email'] = $user['email'];

    header("Location: reset-password.php");
    exit();

} else {

            $error = "No account was found with that email address.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Forgot Password - GamePro</title>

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

        .forgot-container {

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

            box-shadow: 0 0 0 3px rgba(255, 215, 0, 0.3);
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

            background: #ffffff;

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

<div class="forgot-container">

    <h2>Forgot Password?</h2>

    <p>
        Enter the email address registered with your GamePro account.
    </p>

    <?php if (!empty($message)): ?>

        <div class="success">
            <?= htmlspecialchars($message) ?>
        </div>

    <?php endif; ?>


    <?php if (!empty($error)): ?>

        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>

    <?php endif; ?>


    <form method="POST" action="">

        <label for="email">
            Email Address
        </label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email"
            required
            autocomplete="email"
        >

        <button type="submit">
            Continue
        </button>

    </form>


    <a href="login.php" class="back">
        ← Back to Login
    </a>

</div>

</body>

</html>