<?php
require_once "auth.php";
require_once "database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $current = trim($_POST['current_password']);
    $new = trim($_POST['new_password']);
    $confirm = trim($_POST['confirm_password']);

    if (empty($current) || empty($new) || empty($confirm)) {

        $error = "Please fill in all fields.";

    } elseif ($new !== $confirm) {

        $error = "New passwords do not match.";

    } else {

        $database = new CoreDatabase();
        $pdo = $database->connect();

        $stmt = $pdo->prepare("SELECT id, password FROM authentication LIMIT 1");
        $stmt->execute();

        $row = $stmt->fetch();

        if (!$row) {

            $error = "Authentication record not found.";

        } elseif (!password_verify($current, $row['password'])) {

            $error = "Current password is incorrect.";

        } else {

            $newHash = password_hash($new, PASSWORD_DEFAULT);

            $update = $pdo->prepare("UPDATE authentication SET password = ? WHERE id = ?");
            $update->execute([$newHash, $row['id']]);

            $success = "Password changed successfully.";

        }

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Change Password</title>

<link rel="stylesheet" href="login.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

</head>

<body>

<div class="login-container">

<div class="login-box">

<i class="fas fa-key logo"></i>

<h2>Change Password</h2>

<?php if($success){ ?>
<div class="success"><?php echo $success; ?></div>
<?php } ?>

<?php if($error){ ?>
<div class="error"><?php echo $error; ?></div>
<?php } ?>

<form method="POST">

<div class="input-group">
<input type="password" name="current_password" placeholder="Current Password" required>
</div>

<div class="input-group">
<input type="password" name="new_password" placeholder="New Password" required>
</div>

<div class="input-group">
<input type="password" name="confirm_password" placeholder="Confirm New Password" required>
</div>

<button type="submit">

<i class="fas fa-save"></i>

Update Password

</button>

</form>

<br>

<a href="index.php">
<i class="fas fa-arrow-left"></i>
Back to Dashboard
</a>

</div>

</div>

</body>
</html>