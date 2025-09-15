<?php

session_start();
include("connection.php");

// Make sure the user is logged in
if (!isset($_SESSION['user_email'])) {
    header('Location: admin_loginPage.php');
    exit();
}

// Get donor_id from URL
if (!isset($_GET['donor_id'])) {
    echo "<script>alert('Donor ID not found.'); window.location.href='admin_dashboard.php';</script>";
    exit();
}

$donor_id = $_GET['donor_id'];

// Fetch donor data
$query = "SELECT * FROM donor WHERE donor_id = '$donor_id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Handle update form submission
if (isset($_POST['update'])) {
    $Name = $_POST['Name'];
    $emailNew = $_POST['Email'];
    $Password = $_POST['Password'];
    $Phone_number = $_POST['Phone_number'];
    $Address = $_POST['Address'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $last_donation_date = $_POST['last_donation_date'];
    
    

    $updateQuery = "UPDATE donor SET 
        `Name` = '$Name',
        `Email` = '$emailNew',
        `Password` = '$Password',
        `Phone_number` = '$Phone_number',
        `Address` = '$Address',
        `age` = '$age',
        `gender` = '$gender',
        `blood_group` = '$blood_group',
        `last_donation_date` = " . ($last_donation_date ? "'$last_donation_date'" : "NULL") . "
        WHERE donor_id = '$donor_id'";

    if (mysqli_query($conn, $updateQuery)) {
        // If email was changed, update session too
        $_SESSION['user_email'] = $emailNew;

        echo "<script>alert('Updated Successfully'); window.location.href='donor_allDetails_display.php';</script>";
    } else {
        echo "<script>alert('Update Failed');</script>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
    <style>
        *{
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }
        body{
            background-color: #d071f9;
            padding: 0 10px;
        }
        .container{
            max-width: 500px;
            width: 100%;
            background-color: white;
            margin: 20px auto;
            padding: 30px;
            box-shadow: 5px 5px 5px rgba(0, 0, 0, 0.5);
        }
        .container .title{
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
            color: #d071f9;
            text-transform: uppercase;
            text-align: center;
        }
        .container .form{
            width: 100%;
        }
        .container .form .input_field{
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .container .form .input_field label{
            width: 200px;
            margin-right: 10px;
            font-size: 14px;
        }
        .container .form .input_field .input{
            width: 100%;
            outline: none;
            border: 1px solid #d071f9;
            font-size: 15px;
            padding: 8px 10px;
            border-radius: 3px;
            transition: all 0.5s ease;
        }

        .container .form .input_field .textarea,
        .container .form .input_field .custom_select
        {
            width: 100%;
            outline: none;
            border: 1px solid #d071f9;
            font-size: 15px;
            padding: 8px 10px;
            border-radius: 3px;
            transition: all 0.5s ease;
        }
        .container .form .input_field .btn{
            width: 100%;
            padding: 8px 10px;
            font-size: 15px;
            border: 0;
            background: #d071f9;
            cursor: pointer;
            border-radius: 3px;
            outline: none;
        }
        .container .form .input_field .btn:hover{
            background-color: purple;
        }
    </style>
</head>
<body>
<div class="container">
    <form action="#" method="POST" autocomplete="off">
        <div class="title">Update User Details</div>
        <div class="form">
            <div class="input_field">
                <label>Name</label>
                <input type="text" class="input" name="Name" value="<?php echo $row['Name']; ?>" required>
            </div>
            <div class="input_field">
                <label>Email</label>
                <input type="text" class="input" name="Email" value="<?php echo $row['Email']; ?>" required>
            </div>
            <div class="input_field">
                <label>Password</label>
                <input type="text" class="input" name="Password" value="<?php echo $row['Password']; ?>" required>
            </div>
            <div class="input_field">
                <label>Phone Number</label>
                <input type="text" class="input" name="Phone_number" value="<?php echo $row['Phone_number']; ?>" required>
            </div>
            <div class="input_field">
                <label>Address</label>
                <input type="text" class="input" name="Address" value="<?php echo $row['Address']; ?>" required>
            </div>
            <div class="input_field">
                <label>age</label>
                <input type="text" class="input" name="age" value="<?php echo $row['age']; ?>" required>
            </div>
            <div class="input_field">
                <label>Gender</label>
                <select class="custom_select" name="gender" required>
                    <option value="">Select</option>
                    <option value="Male" <?php if($row['gender'] == 'Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($row['gender'] == 'Female') echo 'selected'; ?>>Female</option>
                </select>            
            </div>
            <div class="input_field">
                <label>Blood Group</label>
                <input type="text" class="input" name="blood_group" value="<?php echo $row['blood_group']; ?>" required>
            </div>
            <div class="input_field">
                <label>Last Donation Date</label>
                <input type="date" class="input" name="last_donation_date" 
                    value="<?php echo $row['last_donation_date'] ? $row['last_donation_date'] : ''; ?>">
            </div>

            <div class="input_field">
                <input type="submit" value="Update" class="btn" name="update">
            </div>
        </div>
    </form>
</div>
</body>
</html>
