<?php
session_start();
require_once "database.php";

if (isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $password = trim($_POST['password']);

    if (!empty($password)) {

        $database = new CoreDatabase();
        $pdo = $database->connect();

        $stmt = $pdo->prepare("SELECT password FROM authentication LIMIT 1");
        $stmt->execute();

        $row = $stmt->fetch();

        if ($row && password_verify($password, $row['password'])) {

            $_SESSION['logged_in'] = true;

            header("Location: index.php");
            exit();

        } else {

            $error = "Incorrect Password.";

        }

    } else {

        $error = "Please enter the password.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>GAME PRO Login</title>

<link rel="stylesheet" href="login.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="login-container">

    <div class="login-box">

        <i class="fas fa-hand-fist logo"></i>

        <h2>GAME PRO</h2>

        <p> Falcon Handball Team Management System</p>

        <?php if($error!=""){ ?>

            <div class="error"><?php echo $error; ?></div>

        <?php } ?>

        <form method="POST">

            <div class="input-group">

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter Password"
                    required>

                <span id="togglePassword">
                    <i class="fas fa-eye"></i>
                </span>

            </div>

            <button type="submit">
                <i class="fas fa-right-to-bracket">Login</i>
                
            </button>

        </form>

    </div>

</div>

<script src="login.js"></script>

</body>
</html>