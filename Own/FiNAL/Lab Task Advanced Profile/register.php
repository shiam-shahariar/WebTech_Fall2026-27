<?php
require_once __DIR__ . "/db.php";
session_start();

if(!empty($_SESSION["logged_in"]))
    {
        header("Location: dashboard.php");
        exit();
    }

$AllowedGenders = ["Male", "Female", "Other"];
$AllowedDepartments = ["CSE", "EEE", "BBA", "Software Engineering", "Architecture", "English"];
$AllowedSkills = ["PHP", "MySQL", "JavaScript", "HTML/CSS", "Python", "UI/UX Design"];

function sanitizeInput(string $data): string
{
    return trim(strip_tags($data));
}

function validateFullName(string $FullName): string
{
    if($FullName == "")
        {
            return "Full Name Required";
        }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $FullName))
        {
            return "Full Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validateEmail(string $Email): string
{
    if($Email == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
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

function validateGender(string $Gender, array $AllowedGenders): string
{
    if($Gender == "")
        {
            return "Gender Is Required";
        }
    if(!in_array($Gender, $AllowedGenders, true))
        {
            return "Please select a valid Gender";
        }
    return "";
}

function validateDepartment(string $Department, array $AllowedDepartments): string
{
    if($Department == "")
        {
            return "Department/Major Is Required";
        }
    if(!in_array($Department, $AllowedDepartments, true))
        {
            return "Please select a valid Department/Major";
        }
    return "";
}

function validateSkills(array $Skills, array $AllowedSkills): string
{
    if(count($Skills) == 0)
        {
            return "Please select at least one Skill or Interest";
        }
    foreach($Skills as $skill)
        {
            if(!in_array($skill, $AllowedSkills, true))
                {
                    return "Invalid Skill or Interest selected";
                }
        }
    return "";
}

function validateAddress(string $Address): string
{
    if($Address == "")
        {
            return "Residential Address Is Required";
        }
    if(strlen($Address) < 5)
        {
            return "Residential Address Must be at least 5 characters";
        }
    return "";
}

// Validate the profile picture upload using its real MIME type and size.
function validateProfilePicture(?array $file, string &$extension): string
{
    $extension = "";
    if($file === null || ($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)
        {
            return "Profile Picture Is Required";
        }
    if(($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK)
        {
            return "The profile picture could not be uploaded";
        }

    $temporaryPath = $file["tmp_name"] ?? "";
    if(!is_string($temporaryPath) || !is_uploaded_file($temporaryPath))
        {
            return "Invalid profile picture upload";
        }

    $fileSize = filesize($temporaryPath);
    if($fileSize === false || $fileSize > 5 * 1024 * 1024)
        {
            return "The profile picture must be no larger than 5 MB";
        }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($temporaryPath);
    $allowedTypes = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];
    if(!is_string($mimeType) || !isset($allowedTypes[$mimeType]))
        {
            return "Only image files (JPEG, PNG, GIF, WebP) are allowed for profile picture";
        }

    $extension = $allowedTypes[$mimeType];
    return "";
}

$FullName = "";
$Email = "";
$UserName = "";
$Password = "";
$ConfirmPassword = "";
$Gender = "";
$Department = "";
$Skills = [];
$Address = "";
$Remember = false;

$FullNameError = "";
$EmailError = "";
$UserNameError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$GenderError = "";
$DepartmentError = "";
$SkillsError = "";
$AddressError = "";
$PictureError = "";
$RegistrationError = "";

// Check if remember me cookie exists (stores email or username for 14 days)
if(isset($_COOKIE["remember_profile_user"]))
    {
        $rememberedValue = $_COOKIE["remember_profile_user"];
        if(filter_var($rememberedValue, FILTER_VALIDATE_EMAIL))
            {
                $Email = $rememberedValue;
            }
        else
            {
                $UserName = $rememberedValue;
            }
        $Remember = true;
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $FullName = sanitizeInput($_POST["full_name"] ?? "");
        $Email = sanitizeInput($_POST["email"] ?? "");
        $UserName = sanitizeInput($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["confirm_password"] ?? "";
        $Gender = sanitizeInput($_POST["gender"] ?? "");
        $Department = sanitizeInput($_POST["department"] ?? "");
        $Skills = isset($_POST["skills"]) && is_array($_POST["skills"]) ? $_POST["skills"] : [];
        $Address = sanitizeInput($_POST["address"] ?? "");
        $Remember = isset($_POST["remember"]);
        $pictureFile = $_FILES["profile_picture"] ?? null;

        // Reject profile_picture[] style uploads; only one file is expected.
        if($pictureFile !== null && is_array($pictureFile["error"] ?? null))
            {
                $pictureFile = null;
                $PictureError = "Invalid profile picture upload";
            }

        $FullNameError = validateFullName($FullName);
        $EmailError = validateEmail($Email);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
        $GenderError = validateGender($Gender, $AllowedGenders);
        $DepartmentError = validateDepartment($Department, $AllowedDepartments);
        $SkillsError = validateSkills($Skills, $AllowedSkills);
        $AddressError = validateAddress($Address);
        $PictureExtension = "";
        if($PictureError == "")
            {
                $PictureError = validateProfilePicture($pictureFile, $PictureExtension);
            }

        if(
            $FullNameError == "" &&
            $EmailError == "" &&
            $UserNameError == "" &&
            $PasswordError == "" &&
            $ConfirmPasswordError == "" &&
            $GenderError == "" &&
            $DepartmentError == "" &&
            $SkillsError == "" &&
            $AddressError == "" &&
            $PictureError == ""
        )
            {
                $db = new Database();
                if($db->userExist($UserName, $Email))
                    {
                        $UserNameError = "Username or Email Already Exists";
                    }
                else
                    {
                        $storedPath = "";
                        $uploadDirectory = __DIR__ . "/uploads";
                        if(!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0750, true) && !is_dir($uploadDirectory))
                            {
                                $PictureError = "Unable to prepare the uploads folder";
                            }
                        else
                            {
                                $fileName = "profile_" . bin2hex(random_bytes(16)) . "." . $PictureExtension;
                                if(move_uploaded_file($pictureFile["tmp_name"], $uploadDirectory . "/" . $fileName))
                                    {
                                        $storedPath = "uploads/" . $fileName;
                                    }
                                else
                                    {
                                        $PictureError = "Unable to save the profile picture";
                                    }
                            }

                        if($PictureError == "")
                            {
                                $skillsString = implode(", ", $Skills);
                                if($db->createUser($FullName, $Email, $UserName, $Password, $Gender, $Department, $skillsString, $Address, $storedPath))
                                    {
                                        session_regenerate_id(true);
                                        $_SESSION["logged_in"] = true;
                                        $_SESSION["full_name"] = $FullName;
                                        $_SESSION["email"] = $Email;
                                        $_SESSION["username"] = $UserName;
                                        $_SESSION["gender"] = $Gender;
                                        $_SESSION["department"] = $Department;
                                        $_SESSION["skills"] = $skillsString;
                                        $_SESSION["address"] = $Address;
                                        $_SESSION["profile_picture"] = $storedPath;

                                        // Remember email/username for 14 days if checked
                                        if($Remember)
                                            {
                                                setcookie("remember_profile_user", $Email, time() + (14 * 24 * 60 * 60), "/");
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
        <title>Comprehensive Profile Registration</title>
        <link rel="stylesheet" href="Design.css">
    </head>
    <body>
        <h1>Comprehensive Profile Registration</h1>

        <form method="post" action="" enctype="multipart/form-data">
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($FullName, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="error">
                <?php echo $FullNameError; ?>
            </span>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="error">
                <?php echo $EmailError; ?>
            </span>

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

            <label>Gender</label>
            <div class="option-group">
                <?php foreach($AllowedGenders as $genderOption): ?>
                    <input type="radio" name="gender" id="gender_<?php echo htmlspecialchars($genderOption, ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo htmlspecialchars($genderOption, ENT_QUOTES, 'UTF-8'); ?>" <?php if($Gender == $genderOption) echo "checked"; ?>>
                    <?php echo htmlspecialchars($genderOption, ENT_QUOTES, 'UTF-8'); ?>
                <?php endforeach; ?>
            </div>
            <span class="error">
                <?php echo $GenderError; ?>
            </span>

            <label for="department">Department / Major</label>
            <select id="department" name="department">
                <option value="">Select Department / Major</option>
                <?php foreach($AllowedDepartments as $deptOption): ?>
                    <option value="<?php echo htmlspecialchars($deptOption, ENT_QUOTES, 'UTF-8'); ?>" <?php if($Department == $deptOption) echo "selected"; ?>>
                        <?php echo htmlspecialchars($deptOption, ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <span class="error">
                <?php echo $DepartmentError; ?>
            </span>

            <label>Skills / Interests</label>
            <div class="option-group">
                <?php foreach($AllowedSkills as $skillOption): ?>
                    <input type="checkbox" name="skills[]" value="<?php echo htmlspecialchars($skillOption, ENT_QUOTES, 'UTF-8'); ?>" <?php if(in_array($skillOption, $Skills, true)) echo "checked"; ?>>
                    <?php echo htmlspecialchars($skillOption, ENT_QUOTES, 'UTF-8'); ?>
                <?php endforeach; ?>
            </div>
            <span class="error">
                <?php echo $SkillsError; ?>
            </span>

            <label for="address">Residential Address</label>
            <textarea id="address" name="address"><?php echo htmlspecialchars($Address, ENT_QUOTES, 'UTF-8'); ?></textarea>
            <span class="error">
                <?php echo $AddressError; ?>
            </span>

            <label for="profile_picture">Profile Picture (JPEG, PNG, GIF, WebP; max 5 MB)</label>
            <input type="file" id="profile_picture" name="profile_picture" accept=".jpg,.jpeg,.png,.gif,.webp,image/jpeg,image/png,image/gif,image/webp">
            <span class="error">
                <?php echo $PictureError; ?>
            </span>

            <p>
                <input type="checkbox" name="remember" id="remember" <?php if($Remember) echo "checked"; ?>> Remember Me (14 days)
            </p>

            <span class="error">
                <?php echo $RegistrationError; ?>
            </span>

            <input type="submit" id="submit" value="Register">
        </form>

        <p>Already have an account? <a href="login.php">Login</a></p>
    </body>
</html>
