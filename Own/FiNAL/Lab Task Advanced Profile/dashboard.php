<?php
require_once __DIR__ . "/db.php";
session_start();

if(empty($_SESSION["logged_in"]))
    {
        header("Location: register.php");
        exit();
    }

$UserName = $_SESSION["username"] ?? "";
$FullName = $_SESSION["full_name"] ?? "";
$Email = $_SESSION["email"] ?? "";
$Gender = $_SESSION["gender"] ?? "";
$Department = $_SESSION["department"] ?? "";
$Skills = $_SESSION["skills"] ?? "";
$Address = $_SESSION["address"] ?? "";
$ProfilePicture = $_SESSION["profile_picture"] ?? "";

// Load latest user details from database
$db = new Database();
$user = $db->getUserByUsername($UserName);
if($user)
    {
        $FullName = $user["full_name"];
        $Email = $user["email"];
        $Gender = $user["gender"];
        $Department = $user["department"];
        $Skills = $user["skills"];
        $Address = $user["address"];
        $ProfilePicture = $user["profile_picture"];
    }

$RememberedCookie = $_COOKIE["remember_profile_user"] ?? "Not Set";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Profile Dashboard</title>
        <link rel="stylesheet" href="Design.css">
    </head>
    <body>
        <h1>User Profile Dashboard</h1>
        <p class="success">Welcome, <?php echo htmlspecialchars($FullName, ENT_QUOTES, 'UTF-8'); ?>!</p>

        <div class="profile-card">
            <?php if($ProfilePicture != ""): ?>
                <img class="profile-pic" src="<?php echo htmlspecialchars($ProfilePicture, ENT_QUOTES, 'UTF-8'); ?>" alt="Profile Picture">
            <?php endif; ?>

            <table class="profile-table">
                <tr>
                    <th>Full Name</th>
                    <td><?php echo htmlspecialchars($FullName, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Email Address</th>
                    <td><?php echo htmlspecialchars($Email, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Username</th>
                    <td><?php echo htmlspecialchars($UserName, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td><?php echo htmlspecialchars($Gender, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Department / Major</th>
                    <td><?php echo htmlspecialchars($Department, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Skills / Interests</th>
                    <td><?php echo htmlspecialchars($Skills, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Residential Address</th>
                    <td><?php echo htmlspecialchars($Address, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Profile Picture Path</th>
                    <td><?php echo htmlspecialchars($ProfilePicture, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <tr>
                    <th>Remember Me Cookie (14 days)</th>
                    <td><?php echo htmlspecialchars($RememberedCookie, ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            </table>
        </div>

        <p><a href="logout.php">Log Out</a></p>
    </body>
</html>
