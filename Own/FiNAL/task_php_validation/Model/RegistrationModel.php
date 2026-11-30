
<?php

class RegistrationModel
{
    function validateName($Name)
    {
        if ($Name == "")
        {
            return "Name Required";
        }

        if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters and spaces";
        }

        return "";
    }

    function validatePhone($Phone)
    {
        if ($Phone == "")
        {
            return "Phone Number Required";
        }

        if (!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
        {
            return "Enter a valid Bangladeshi phone number";
        }

        return "";
    }

    function validateEmail($Email)
    {
        if ($Email == "")
        {
            return "Email Required";
        }

        if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a valid Email Address";
        }

        return "";
    }

    function validateUserName($UserName)
    {
        if ($UserName == "")
        {
            return "User Name Required";
        }

        if (!preg_match("/^[a-zA-Z][a-zA-Z0-9_]{3,19}$/", $UserName))
        {
            return "Username must start with a letter and contain 4-20 characters";
        }

        return "";
    }

    function validatePassword($Password)
    {
        if ($Password == "")
        {
            return "Password Required";
        }

        if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$/", $Password))
        {
            return "Password must contain 8 characters, uppercase, lowercase and a number";
        }

        return "";
    }
}

?>
