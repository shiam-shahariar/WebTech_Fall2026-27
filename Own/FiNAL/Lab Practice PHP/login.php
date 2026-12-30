<?php
require_once __DIR__ . "/db/db.php";
session_start();

if(!empty($_SESSION["logged_in"]))
    {
        header("Location: welcome.php");
        exit();
    }

function validateUserName(string $UserName): string
{
    if($UserName == "")
        {
            return "Username Is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword(string $Password): string
{
    if($Password == "")
        {
            return "Password Is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

// Check if remember me cookie exists
if(isset($_COOKIE["remember_user"]))
    {
        $UserName = $_COOKIE["remember_user"];
        $Remember = true;
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);

        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new Database();
                $user = $db->loginUser($UserName, $Password);

                if($user)
                    {
                        session_regenerate_id(true);
                        $_SESSION["logged_in"] = true;
                        $_SESSION["username"] = $user["username"];
                        $_SESSION["address"] = $user["address"];
                        $_SESSION["nid_path"] = $user["nid_path"];

                        if($Remember)
                            {
                                setcookie("remember_user", $user["username"], time() + (30 * 24 * 60 * 60), "/");
                            }
                        else
                            {
                                setcookie("remember_user", "", time() - 3600, "/");
                            }

                        header("Location: welcome.php");
                        exit();
                    }
                else
                    {
                        $Message = "Invalid Username or Password";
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
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="error">
                <?php echo $UserNameError; ?>
            </span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <span class="error">
                <?php echo $PasswordError; ?>
            </span>

            <p>
                <input type="checkbox" name="remember" id="remember" <?php if($Remember) echo "checked"; ?>> Remember Me (30 days)
            </p>

            <input type="submit" id="submit" value="LogIn">
        </form>

        <p class="error"><?php echo $Message; ?></p>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </body>
</html>
