<?php
require_once __DIR__ . "/../../Controller/registrationController.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="UTF-8">
        <meta name="viewport" content="device-weidth, initial-scale=1.0">
        <title>Ragistration Form</title>
        <link rel="stylesheet" href="../Design/">

    </head>

    <body>
        <h1>Registration Form</h1>

        <form method="post" action="">

            <lebel for="name">Full Name: </lebel>
            <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>">
            <span class="error">
                <?php echo $nameErr; ?>
            </span>
            <br>

            <lebel for="mail">Email: </lebel>
            <input type="email" name="mail" id="mail" value="<?php echo htmlspecialchars($name); ?>">
            <span class="error">
                <?php echo $mailErr; ?>
            </span>
            <br>

            <lebel for="phn">Phone: </lebel>
            <input type="tel" name="phn" id="phn" value="<?php echo htmlspecialchars($phn); ?>">
            <span class="error">
                <?php echo $phnErr; ?>
            </span>
            <br>

            <lebel for="uname">User Name: </lebel>
            <input type="text" name="uname" id="uname" value="<?php echo htmlspecialchars($uname); ?>">
            <span class="error">
                <?php echo $unameErr; ?>
            </span>
            <br>

            <lebel for="pass">Password: </lebel>
            <input type="password" name="pass" id="pass" value="<?php echo htmlspecialchars($pass); ?>">
            <span class="error">
                <?php echo $passErr; ?>
            </span>
            <br>

            <lebel for="cpass">Confirm Password: </lebel>
            <input type="password" name="cpass" id="cpass" value="<?php echo htmlspecialchars($cpass); ?>">
            <span class="error">
                <?php echo $cpassErr; ?>
            </span>
            <br>

            <input type="submit" id="submit" value="Register">

        </form>
    </body>
</html>