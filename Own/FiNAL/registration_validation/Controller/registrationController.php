<?php 

function validateName(string $name): string
{
    if($name == ""){
        
        return "Name Required!";

    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $name)){
        
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";

    }
        return "";
}

function validateEmail(string $mail): string
{
    if($mail == ""){
        
        return "Email Required";

    }
    if(!filter_var($mail, FILTER_VALIDATE_EMAIL)){

        return "Must be a valid e-mail address";

    }
        return "";
}

function validatePhone(string $phn): string
{
    if($phn == ""){
        
        return "Number Required";

    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $phn)){
        
        return "Must be a valid Bangladeshi Number!";

    }
    return "";
}

function validateUserName(string $uname): string
{
    if($uname == ""){

        return "User Name Required";

    }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}/$", $uname)){
        
        return "User name must contain 4 to 20 character (letter, number, underscore)";

    }
    return "";
}

function validatePassword(string $pass): string
{
    if($pass == ""){
        
        return "Passworn required";

    }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $pass)){

        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    
    return "";
}

function validateConfirmPassword(string $cpass, string $pass): string
{

    if($cpass = "" ){
        
        return "Confirm password";
    }
    if($cpass != $pass){

        return "Password didn't match!";
        
    }
    return "";
}

$name = $mail = $phn = $uname = $pass = $cpass = "";
$nameErr = $mailErr = $phnErr = $unameErr = $passErr = $cpassErr = "";

if ($_SERVER["REQUEST_METHOD"]?? ""){

    $name = trim($_POST["name"]?? "");
    $mail = trim($_POST["mail"]?? "");
    $phn = trim($_POST["phn"]?? "");
    $uname = trim($_POST["uname"]?? "");
    $pass = trim($_POST["pass"]?? "");
    $cpass = trim($_POST["cpass"]?? "");

    $nameErr = validateName($name);
    $mail = validateEmail($mail);
    $phnErr = validatePhone($phn);
    $unameErr = validateUserName($uname);
    $passErr = validatePassword($pass);
    $cpassErr = validateConfirmPassword($cpass, $pass);

    if( $nameErr == "" && $mail == "" && $phnErr == "" && $unameErr == "" && $passErr == "" && $cpass == ""){
        header("Location: Login.php");
        exit ();
    }

}

?>