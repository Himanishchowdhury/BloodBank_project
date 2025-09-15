<?php
include("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="form.css"> -->
    <title>Registration Form</title>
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

        .container .form .input_field .textarea{
            width: 100%;
            outline: none;
            border: 1px solid #d071f9;
            font-size: 15px;
            padding: 8px 10px;
            border-radius: 3px;
            transition: all 0.5s ease;
        }
        .custom_select{
            position: relative;
            width: 100%;
            height: 40px;
            border: 1px solid #d071f9;
            /* appearance: none; */
            border-radius: 3px;
            outline: none;
        }
        .container .form .input_field .input:focus,
        .container .form .input_field .textarea:focus,
        .container .form .input_field select:focus
        {
            border: 1px solid purple;
        }
        /* .container .form .input_field p {
            font-size: 14px;
            color: #757575;l
        } */
        .container .form .input_field .check{
            width: 15px;
            height: 15px;
            position: relative;
            display: block;
            cursor: pointer;
        }
        .container .form .input_field .check input[type="chechbox"]{
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
            
        }
        .container .form .input_field .check .checkmark:before {
            content: "";
            position: absolute;
            left: 2px;
            top: 1px;
            width: 2px;
            height: 8px;
            border: 2px solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(-45deg);
        }
        .container .form .input_field .check input[type="checkbox"]:checked ~ .checkmark {
            background: #d071f9;
        }
        .container .form .input_field .check input[type="checkbox"]:checked ~ .checkmark:before{
            display: block;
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
        .container .form .input_field:last-child{
            margin-bottom: 0;
        }
        .container .form .input_field .btn:hover{
            background-color: purple;
        }
        @media (max-width:420px) {
            .container .form .input_field{
                flex-direction: column;
                align-items: flex-start;
            }
            .container .form .input_field label{
                margin-bottom: 5px;
            }
            .container .form .input_field.terms{
                flex-direction: row;
            }
        }
        #errorMsg {
            display: block;
            margin-top: 4px;
            font-size: 13px;
            color: red;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #8a2be2;
            color: white;
        }

        
        
    </style>

</head>
<body>

<div class="container">
    <form action="#" method="POST" enctype="multipart/form-data" autocomplete="off">
        <div class="title">
            Registration Form 
        </div>
        <div class="form">
            <div class="input_field">
                <label>Doner Image</label>
                <input type="file" class="input" name="uploadfile" required>
            </div>
            <div class="input_field">
                <label>Name</label>
                <input type="text" class="input" name="Name" required>
            </div>
            <div class="input_field">
                <label>Email</label>
                <input type="email" class="input" name="Email" required>
            </div>
            <div class="input_field">
                <label>Password</label>
                <input type="password" class="input" id="Password" name="Password" required>
            </div>
            <div class="input_field">
                <label>Confirm Password</label>
                <div style="width: 100%;">
                    <input type="password" class="input" id="cPassword" name="cPassword" required>
                    <span id="errorMsg" style="color: red; font-size: 14px; margin-top: 4px;"></span>
                </div>
            </div>
            <div class="input_field">
                <label>Phone Number</label>
                <input type="text" class="input" name="Phone_number" required>
            </div>
            <div class="input_field">
                <label>Address</label>
                <input type="text" class="input" name="Address" required>
            </div>
            <div class="input_field">
                <label>Age</label>
                <input type="text" class="input" name="age" required>
            </div>
            <div class="input_field">
                <label>Gender</label>
                    <select class="custom_select" name="gender" required>
                        <option value="">Select</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>            
            </div>
            <div class="input_field">
                <label>Blood Group</label>
                <input type="text" class="input" name="blood_group" required>
            </div>
            <!-- <div class="input_field">
                <label>Last donation_date</label>
                <input type="text" class="input" name="last_donation_date" required>
            </div> -->
            <div class="input_field terms">
                <label class="check">
                    <input type="checkbox" required>
                    <span class="chechmark"></span>
                </label>
                <p>Agree all terms and conditions</p> 
            </div>
            <div class="input_field">
                <input type="submit" value="Register" class="btn" name="register">
            </div>
        </div>
    </form>
</div>


<script>
    function checkPassword() {
        const pass = document.getElementById("Password").value;
        const cpass = document.getElementById("cPassword").value;
        const errorMsg = document.getElementById("errorMsg");

        if (pass !== cpass) {
            errorMsg.textContent = "Passwords do not match!";
            return false;
        }
        errorMsg.textContent = "";
        return true;
    }
    document.getElementById("Password").addEventListener("keyup", checkPassword);
    document.getElementById("cPassword").addEventListener("keyup", checkPassword);

    // function checkPassword(){
    //     let password = document.getElementById("password").value;
    //     let cpassword = document.getElementById("cpassword").value;
    // }
</script>
    
</body>
</html>

<?php

if(isset($_POST['register'])) {

    $query = "SELECT * FROM donor WHERE Email ='{$_POST['Email']}'";
    $run = mysqli_query($conn, $query);
    $data= mysqli_fetch_array($run);
    if($data){
        echo "<script>
                    alert('Already Registered this Email');
                    setTimeout(function() {
                        window.location.href = 'donor_loginPage.php';
                    }, );
                </script>";
    }
    else{

        $filename = $_FILES["uploadfile"]["name"];
        $tempname = $_FILES["uploadfile"]["tmp_name"];
        $folder = "Image/".$filename;
        move_uploaded_file($tempname, $folder);

        $Name = $_POST['Name'];
        $Email = $_POST['Email'];
        $Password = $_POST['Password'];
        $cPassword = $_POST['cPassword'];
        $Phone_number = $_POST['Phone_number'];
        $Address = $_POST['Address'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $blood_group = $_POST['blood_group'];
        // $last_donation_date	 = $_POST['last_donation_date'];

        // PHP validation
        if ($Password !== $cPassword) {
                echo "<script>alert('Passwords do not match');</script>";
                exit;
            }

        $query = "INSERT INTO donor (`donor_id`,`donor_image`,`Name`,`Email`,`Password`,`cPassword`,`Phone_number`,`Address`,`age`,`gender`,`blood_group`,`last_donation_date`) VALUES(NULL,'$folder','$Name','$Email','$Password','$cPassword','$Phone_number','$Address','$age','$gender','$blood_group',NULL)";
        $data = mysqli_query($conn,$query);
        if($data){
                echo "<script>
                    alert('Registration Successfully');
                    setTimeout(function() {
                        window.location.href = 'donor_loginPage.php';
                    }, );
                </script>";
            } 
            else {
                echo "<script>alert('Failed to Registration');</script>";
            }
        }

 

}



?>