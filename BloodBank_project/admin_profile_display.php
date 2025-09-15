<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <style>
        body{
            background: #d071f9;
            font-family: Arial, sans-serif;
        }
        table{
            background-color: white;
            border-collapse: collapse;
            width: 50%;
        }
        
        
    </style>
</head>

</html>

<?php


session_start();
include("connection.php");

if (!isset($_SESSION['user_email'])) {
    header('Location: admin_loginPage.php');
    exit();
}

$email = $_SESSION['user_email'];
$query = "SELECT * FROM admin WHERE Email='$email'";
$data = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($data);
?>

<h2 align="center">Your Details</h2>
<center>
<table border="1" >
    <tr><th>Name</th><td><?= $row['Name'] ?></td></tr>
    <tr><th>Email</th><td><?= $row['Email'] ?></td></tr>
    <tr><th>Password</th><td><?= $row['Password'] ?></td></tr>
    <tr><th>Phone Number</th><td><?= $row['Phone Number'] ?></td></tr>
</table>


<br>
<!-- <a href="admin_update_display.php?id=<?php= $row['id'] ?>"><button>Update Your Info</button></a> -->
<a href="logout.php"><input type="submit" name="" class="btn" value="Logout"></a>
<!-- <a href="addAddress.php"><input type="submit" name="" value="Add Address"></a> -->
<!-- <a href="donor_update_image.php"><input type="submit" name="" value="Add Profile_image"></a> -->
</center>

