<?php
session_start();
include("connection.php");

// Redirect if not logged in
if (!isset($_SESSION['user_email'])) {
    header('Location: patient_loginPage.php');
    exit();
}

$email = $_SESSION['user_email'];
$query = "SELECT * FROM patient WHERE Email='$email'";
$data = mysqli_query($conn, $query);

// Handle missing or invalid patient record
if (!$data || mysqli_num_rows($data) === 0) {
    echo "<script>alert('Patient record not found.'); window.location.href='logout.php';</script>";
    exit();
}

$row = mysqli_fetch_assoc($data);

// Set patient_id in session
$_SESSION['patient_id'] = $row['patient_id'];
$patient_id = $row['patient_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Display Patient Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #d071f9;
        }
        table {
            background-color: white;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        img.profile {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #000;
        }
    </style>
</head>
<body>

<h2 class="text-center text-white mt-4">Your Details</h2>
<center>
    <table border="1">
        <tr><th>Name</th><td><?= $row['Name'] ?></td></tr>
        <tr><th>Email</th><td><?= $row['Email'] ?></td></tr>
        <tr><th>Phone Number</th><td><?= $row['Phone_number'] ?></td></tr>
        <tr><th>Gender</th><td><?= $row['gender'] ?></td></tr>
        <tr><th>Blood Group</th><td><?= $row['blood_group'] ?></td></tr>
        <tr><th>Age</th><td><?= $row['age'] ?></td></tr>
        <tr><th>Address</th><td><?= $row['Address'] ?></td></tr>

        <?php if (!empty($row['patient_image'])): ?>
            <tr>
                <th>Profile Image</th>
                <td><img src="<?= $row['patient_image'] ?>" class="profile"></td>
            </tr>
        <?php endif; ?>
    </table>

    <br>
    <a href="patient_update_display.php?patient_id=<?= $row['patient_id'] ?>"><button class="btn btn-info">Update Your Info</button></a>
    <a href="logout.php"><button class="btn btn-secondary">Logout</button></a>
    <a href="patient_update_image.php"><button class="btn btn-warning">Add Profile Image</button></a>
    <a href="bloodRequestForm.php"><button class="btn btn-success">Blood Request</button></a>
</center>

<!-- Blood Request History -->
<?php
$requestQuery = "SELECT * FROM requests WHERE patient_id = '$patient_id' ORDER BY request_date DESC";
$requestData = mysqli_query($conn, $requestQuery);
?>

<div class="container mt-5">
    <h2 class="text-center text-white">Blood Requests</h2>

    <table class="table table-bordered mt-4">
        <thead class="table-dark">
            <tr>
                <th>Request ID</th>
                <th>Patient ID</th>
                <th>Blood Group</th>
                <th>Units</th>
                <th>Request Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($requestData) > 0) {
                while ($req = mysqli_fetch_assoc($requestData)) {
                    $status = $req['status'];
                    $badgeClass = 'bg-warning';
                    if ($status == 'approved') $badgeClass = 'bg-success';
                    elseif ($status == 'rejected') $badgeClass = 'bg-danger';

                    echo "<tr>
                            <td>{$req['request_id']}</td>
                            <td>{$req['patient_id']}</td>
                            <td>{$req['blood_group']}</td>
                            <td>{$req['units']}</td>
                            <td>{$req['request_date']}</td>
                            <td><span class='badge $badgeClass'>" . ucfirst($status) . "</span></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No Blood requests found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
