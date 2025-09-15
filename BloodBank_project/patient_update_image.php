<?php

session_start();
include("connection.php");

// Redirect if not logged in
if (!isset($_SESSION['user_email'])) {
    header('Location: patient_loginPage.php');
    exit();
}

$email = $_SESSION['user_email'];

// Handle image upload
if (isset($_POST['submit'])) {
    $files = $_FILES['patient_image'];
    $uploadDir = __DIR__ . '/Images';

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $uploaded = 0;

    for ($i = 0; $i < count($files['name']); $i++) {
        if ($files['error'][$i] === 0) {
            $file_name = basename($files['name'][$i]);
            $tempname = $files['tmp_name'][$i];
            $db_path = 'Images/' . $file_name;
            $targetFile = $uploadDir . '/' . $file_name;

            if (move_uploaded_file($tempname, $targetFile)) {
                // Save image path to usertable
                $stmt = $conn->prepare("UPDATE patient SET patient_image = ? WHERE Email = ?");
                $stmt->bind_param("ss", $db_path, $email);
                $stmt->execute();
                $uploaded++;
            }
        }
    }
    echo "<script>alert('✅ $uploaded image(s) uploaded successfully'); window.location.href='patient_displayDetails.php';</script>";
    //echo "<p style='color:green;'>✅ $uploaded image(s) uploaded successfully.</p>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>patient Image</title>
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
    </style>
</head>
<body>
<div class="container">
    <form action="#" method="POST" enctype="multipart/form-data">
        <div class="form">
            <div class="title">Add Profile Image</div>
            <div class="input_field">
                <label>Add Profile Image</label>
                <input type="file" name="patient_image[]" multiple required>
            </div>
            <div class="input_field">
                <input type="submit" value="Add Image" class="btn" name="submit">
            </div>
        </div>
    </form>
</div>
</body>
</html>
