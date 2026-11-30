
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Page</title>

    <link rel="stylesheet" href="../View/Design/Registration.css">
</head>

<body>

    <h1>Registration Page</h1>

    <form method="POST"
          action="RegistrationController.php"
          autocomplete="off">

        <!-- Name -->
        <label>Name</label>

        <input type="text"
               name="Name"
               value="<?php echo htmlspecialchars($Name); ?>"
               autocomplete="off">

        <div class="error">
            <?php echo $errors["Name"] ?? ""; ?>
        </div>


        <!-- Phone -->
        <label>Phone</label>

        <input type="text"
               name="Phone"
               value="<?php echo htmlspecialchars($Phone); ?>"
               autocomplete="off">

        <div class="error">
            <?php echo $errors["Phone"] ?? ""; ?>
        </div>


        <!-- Email -->
        <label>Email</label>

        <input type="text"
               name="Email"
               value="<?php echo htmlspecialchars($Email); ?>"
               autocomplete="off">

        <div class="error">
            <?php echo $errors["Email"] ?? ""; ?>
        </div>


        <!-- Username -->
        <label>User Name</label>

        <input type="text"
               name="UserName"
               autocomplete="off"
               autocapitalize="none"
               spellcheck="false"
               data-lpignore="true"
               data-1p-ignore="true">

        <div class="error">
            <?php echo $errors["UserName"] ?? ""; ?>
        </div>


        <!-- Password -->
        <label>Password</label>

        <input type="password"
               name="Password"
               autocomplete="new-password"
               data-lpignore="true"
               data-1p-ignore="true">

        <div class="error">
            <?php echo $errors["Password"] ?? ""; ?>
        </div>


        <!-- Submit -->
        <button type="submit">Register</button>

    </form>


    <!-- Success Popup -->
    <?php if ($success == true) { ?>

        <script>
            alert("Registration Submitted Successfully!");
        </script>

    <?php } ?>

</body>
</html>
