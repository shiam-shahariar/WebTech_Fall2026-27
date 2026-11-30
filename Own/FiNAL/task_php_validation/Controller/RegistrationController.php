
<?php

require_once __DIR__ . '/../Model/RegistrationModel.php';

$model = new RegistrationModel();

$errors = array();

$success = false;

$Name = "";
$Phone = "";
$Email = "";
$UserName = "";

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $Name = trim($_POST["Name"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $UserName = trim($_POST["UserName"] ?? "");
    $Password = $_POST["Password"] ?? "";

    $errors["Name"] = $model->validateName($Name);
    $errors["Phone"] = $model->validatePhone($Phone);
    $errors["Email"] = $model->validateEmail($Email);
    $errors["UserName"] = $model->validateUserName($UserName);
    $errors["Password"] = $model->validatePassword($Password);

    if (
        $errors["Name"] == "" &&
        $errors["Phone"] == "" &&
        $errors["Email"] == "" &&
        $errors["UserName"] == "" &&
        $errors["Password"] == ""
    )
    {
        $success = true;

        // Clear all fields
        $Name = "";
        $Phone = "";
        $Email = "";
        $UserName = "";
        $Password = "";
    }
}

require_once __DIR__ . '/../View/Pages/Registration.php';

?>
