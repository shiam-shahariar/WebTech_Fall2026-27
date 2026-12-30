<?php
require_once __DIR__ . "/db/db.php";
session_start();

if(!empty($_SESSION["logged_in"]))
    {
        header("Location: welcome.php");
        exit();
    }

function sanitizeInput(string $data): string
{
    return trim(strip_tags($data));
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
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Strong@S123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}

function validateConfirmPassword(string $Password, string $ConfirmPassword): string
{
    if($ConfirmPassword == "")
        {
            return "Confirm Password Is Required";
        }
    if($Password !== $ConfirmPassword)
        {
            return "Password and Confirm Password do not match";
        }
    return "";
}

function validateAddress(string $Address): string
{
    if($Address == "")
        {
            return "Address Is Required";
        }
    if(strlen($Address) < 5)
        {
            return "Address Must be at least 5 characters";
        }
    return "";
}

// Validate the uploaded NID document using its real MIME type and size.
function validateNidFile(?array $file, string &$extension): string
{
    $extension = "";
    if($file === null || ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)
        {
            return "NID Document Is Required";
        }
    if(($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK)
        {
            return "The NID document could not be uploaded";
        }

    $temporaryPath = $file["tmp_name"] ?? "";
    if(!is_string($temporaryPath) || !is_uploaded_file($temporaryPath))
        {
            return "Invalid NID document upload";
        }

    $fileSize = filesize($temporaryPath);
    if($fileSize === false || $fileSize > 5 * 1024 * 1024)
        {
            return "The NID document must be no larger than 5 MB";
        }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($temporaryPath);
    $allowedTypes = [
        "application/pdf" => "pdf",
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];
    if(!is_string($mimeType) || !isset($allowedTypes[$mimeType]))
        {
            return "Only PDF and image files (JPEG, PNG, WebP) are allowed";
        }

    $extension = $allowedTypes[$mimeType];
    return "";
}

$UserName = "";
$Password = "";
$ConfirmPassword = "";
$Address = "";
$Remember = false;

$UserNameError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$AddressError = "";
$NidError = "";
$RegistrationError = "";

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
        $ConfirmPassword = $_POST["confirm_password"] ?? "";
        $Address = trim($_POST["address"] ?? "");
        $Remember = isset($_POST["remember"]);
        $nidFile = $_FILES["nid_document"] ?? null;

        // Reject nid_document[] style uploads; only one file is expected.
        if($nidFile !== null && is_array($nidFile["error"] ?? null))
            {
                $nidFile = null;
                $NidError = "Invalid NID document upload";
            }

        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
        $AddressError = validateAddress($Address);
        $NidExtension = "";
        if($NidError == "")
            {
                $NidError = validateNidFile($nidFile, $NidExtension);
            }

        if($UserNameError == "" && $PasswordError == "" && $ConfirmPasswordError == "" && $AddressError == "" && $NidError == "")
            {
                $db = new Database();
                if($db->userExist($UserName))
                    {
                        $UserNameError = "Username Already Exists";
                    }
                else
                    {
                        $storedPath = "";
                        $uploadDirectory = __DIR__ . "/uploads";
                        if(!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0750, true) && !is_dir($uploadDirectory))
                            {
                                $NidError = "Unable to prepare the uploads folder";
                            }
                        else
                            {
                                $fileName = "nid_" . bin2hex(random_bytes(16)) . "." . $NidExtension;
                                if(move_uploaded_file($nidFile["tmp_name"], $uploadDirectory . "/" . $fileName))
                                    {
                                        $storedPath = "uploads/" . $fileName;
                                    }
                                else
                                    {
                                        $NidError = "Unable to save the NID document";
                                    }
                            }

                        if($NidError == "")
                            {
                                $cleanAddress = sanitizeInput($Address);
                                if($db->createUser($UserName, $Password, $cleanAddress, $storedPath))
                                    {
                                        session_regenerate_id(true);
                                        $_SESSION["logged_in"] = true;
                                        $_SESSION["username"] = $UserName;
                                        $_SESSION["address"] = $cleanAddress;
                                        $_SESSION["nid_path"] = $storedPath;

                                        // Remember username for 30 days if checked
                                        if($Remember)
                                            {
                                                setcookie("remember_user", $UserName, time() + (30 * 24 * 60 * 60), "/");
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
                                        // Remove uploaded file if DB insert failed
                                        if($storedPath != "" && file_exists(__DIR__ . "/" . $storedPath))
                                            {
                                                unlink(__DIR__ . "/" . $storedPath);
                                            }
                                        $RegistrationError = "Failed for Registration";
                                    }
                            }
                    }
            }
    }
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Registration</title>
        <link rel="stylesheet" href="Design.css">
    </head>
    <body>
        <h1>User Registration Page</h1>

        <!-- multipart/form-data lets the browser send the selected NID file. -->
        <form method="post" action="" enctype="multipart/form-data">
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

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password">
            <span class="error">
                <?php echo $ConfirmPasswordError; ?>
            </span>

            <label for="address">Address</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($Address, ENT_QUOTES, 'UTF-8'); ?></textarea>
            <span class="error">
                <?php echo $AddressError; ?>
            </span>

            <label for="nid_document">NID Document (PDF or Image; max 5 MB)</label>
            <input type="file" id="nid_document" name="nid_document" accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp">
            <span class="error">
                <?php echo $NidError; ?>
            </span>

            <p>
                <input type="checkbox" name="remember" id="remember" <?php if($Remember) echo "checked"; ?>> Remember Me (30 days)
            </p>

            <span class="error">
                <?php echo $RegistrationError; ?>
            </span>

            <input type="submit" id="submit" value="Register">
        </form>

        <p>Already have an account? <a href="login.php">Login</a></p>
    </body>
</html>
