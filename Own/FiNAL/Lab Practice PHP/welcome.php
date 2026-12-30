<?php
require_once __DIR__ . "/db/db.php";
session_start();

if(empty($_SESSION["logged_in"]))
    {
        header("Location: register.php");
        exit();
    }

$UserName = $_SESSION["username"] ?? "";
$Address = $_SESSION["address"] ?? "";
$NidPath = $_SESSION["nid_path"] ?? "";

// Load fresh details from database if available
$db = new Database();
$user = $db->getUserByUsername($UserName);
if($user)
    {
        $Address = $user["address"];
        $NidPath = $user["nid_path"];
    }

$RememberedUser = $_COOKIE["remember_user"] ?? "Not Set";
$ext = strtolower(pathinfo($NidPath, PATHINFO_EXTENSION));
$isImage = in_array($ext, ["jpg", "jpeg", "png", "webp"], true);
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Welcome</title>
        <link rel="stylesheet" href="Design.css">
    </head>
    <body>
        <h1>Welcome, <?php echo htmlspecialchars($UserName, ENT_QUOTES, 'UTF-8'); ?>!</h1>

        <div class="info-box">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($UserName, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Address:</strong> <?php echo htmlspecialchars($Address, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>Remember Me Cookie:</strong> <?php echo htmlspecialchars($RememberedUser, ENT_QUOTES, 'UTF-8'); ?></p>
            <p><strong>NID Document Path:</strong> <?php echo htmlspecialchars($NidPath, ENT_QUOTES, 'UTF-8'); ?></p>

            <?php if($NidPath != ""): ?>
                <?php if($isImage): ?>
                    <img src="<?php echo htmlspecialchars($NidPath, ENT_QUOTES, 'UTF-8'); ?>" alt="Uploaded NID Document">
                <?php else: ?>
                    <p><a href="<?php echo htmlspecialchars($NidPath, ENT_QUOTES, 'UTF-8'); ?>" target="_blank">View Uploaded NID Document</a></p>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <p><a href="logout.php">Log Out</a></p>
    </body>
</html>
