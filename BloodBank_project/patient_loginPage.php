<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Login Page</title>

    <link rel="stylesheet" href="login.css">
</head>
<body>

    <form action="" method="POST" autocomplete="off">
        <div class="center">
            <h1>Patient Login</h1>

            <div class="form">
                <input type="text" name="username" class="textfiled" placeholder="Username">
                <input type="password" name="password" class="textfiled" placeholder="password">

                <div class="forgetpass"><a href="#" class="link" onclick="message()">Forget password</a></div>

                <input type="submit" name="login" value="login" class="btn">
                <div class="signup">Already have an acount <a href="patient_registarForm.php" class="link">SignUp Here</a></div>

            </div>

        </div>
    </form>


<script>
    function message() {
        alert("password yad koro");
    }
</script>

</body>
</html>

<?php

session_start();
include("connection.php");

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $pwd = $_POST['password'];

    $query = "SELECT * FROM patient WHERE Email='$username' AND Password='$pwd'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['user_email'] = $username;
        header('Location: patient_displayDetails.php');
        exit();
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}







