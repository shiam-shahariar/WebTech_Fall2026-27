<?php
require_once __DIR__ . "/db.php";
session_start();

if(!empty($_SESSION["logged_in"]))
    {
        header("Location: dashboard.php");
        exit();
    }

$Identifier = "";
$Password = "";
$IdentifierError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

if(isset($_COOKIE["remember_profile_user"]))
    {
        $Identifier = $_COOKIE["remember_profile_user"];
        $Remember = true;
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Identifier = trim($_POST["identifier"] ?? "");
        $Password = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);

        if($Identifier == "")
            {
                $IdentifierError = "Username or Email Is Required";
            }
        if($Password == "")
            {
                $PasswordError = "Password Is Required";
            }

        if($IdentifierError == "" && $PasswordError == "")
            {
                $db = new Database();
                $user = $db->loginUser($Identifier, $Password);

                if($user)
                    {
                        session_regenerate_id(true);
                        $_SESSION["logged_in"] = true;
                        $_SESSION["full_name"] = $user["full_name"];
                        $_SESSION["email"] = $user["email"];
                        $_SESSION["username"] = $user["username"];
                        $_SESSION["gender"] = $user["gender"];
                        $_SESSION["department"] = $user["department"];
                        $_SESSION["skills"] = $user["skills"];
                        $_SESSION["address"] = $user["address"];
                        $_SESSION["profile_picture"] = $user["profile_picture"];

                        if($Remember)
                            {
                                setcookie("remember_profile_user", $Identifier, time() + (14 * 24 * 60 * 60), "/");
                            }
                        else
                            {
                                setcookie("remember_profile_user", "", time() - 3600, "/");
                            }

                        header("Location: dashboard.php");
                        exit();
                    }
                else
                    {
                        $Message = "Invalid Username/Email or Password";
                    }
            }
    }
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Log In Page</title>
        <link rel="stylesheet" href="Design.css">
    </head>
    <body>
        <h1>Log In Page</h1>

        <form method="post" action="">
            <label for="identifier">Username or Email</label>
            <input type="text" id="identifier" name="identifier" value="<?php echo htmlspecialchars($Identifier, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="error">
                <?php echo $IdentifierError; ?>
            </span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <span class="error">
                <?php echo $PasswordError; ?>
            </span>

            <p>
                <input type="checkbox" name="remember" id="remember" <?php if($Remember) echo "checked"; ?>> Remember Me (14 days)
            </p>

            <input type="submit" id="submit" value="LogIn">
        </form>

        <p class="error"><?php echo $Message; ?></p>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </body>
</html>
