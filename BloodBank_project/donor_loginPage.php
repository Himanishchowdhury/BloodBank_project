<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>

    <link rel="stylesheet" href="login.css">
</head>
<body>

<form action="" method="POST" autocomplete="off">
    <div class="center">
        <h1>Login</h1>

        <div class="form">
            <input type="text" name="username" class="textfiled" placeholder="Username" required>
            <input type="password" name="password" class="textfiled" placeholder="Password" required>

            <div class="forgetpass"><a href="#" class="link" onclick="message()">Forget password</a></div>

            <input type="submit" name="login" value="Login" class="btn">
            <div class="signup">Don't have an account? <a href="donor_registarForm.php" class="link">Sign Up Here</a></div>
        </div>
    </div>
</form>

<script>
    function message() {
        alert("Password yaad karo 😅");
    }
</script>

</body>
</html>

<?php
session_start();
include("connection.php");

if (isset($_POST['login'])) {
    $email = $_POST['username'];
    $password = $_POST['password'];

    // Basic sanitization
    $email = mysqli_real_escape_string($conn, $email);
    $password = mysqli_real_escape_string($conn, $password);

    // Fetch donor
    $query = "SELECT * FROM donor WHERE Email='$email' AND Password='$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) == 1) {
        $donor = mysqli_fetch_assoc($result);
        
        $_SESSION['user_email'] = $donor['Email'];          // Optional
        $_SESSION['donor_id'] = $donor['donor_id'];         // ✅ Save donor_id for later use

        header('Location: donor_displayDetails.php');
        exit();
    } else {
        echo "<script>alert('Invalid email or password');</script>";
    }
}
?>
