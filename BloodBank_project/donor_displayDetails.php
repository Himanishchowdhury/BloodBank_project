<?php
session_start();
include("connection.php");

// Ensure that user is logged in
if (!isset($_SESSION['user_email'])) {
    header('Location: donor_loginPage.php');
    exit();
}

$email = $_SESSION['user_email'];

// Fetch donor info based on the logged-in email
$query = "SELECT * FROM donor WHERE Email = '$email'";
$data = mysqli_query($conn, $query);

// Check if donor exists
if (mysqli_num_rows($data) > 0) {
    $row = mysqli_fetch_assoc($data);
    $donor_id = $row['donor_id']; // Get donor_id for donation history
} else {
    echo "<script>alert('Donor not found.'); window.location='donor_loginPage.php';</script>";
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Display Donor Records</title>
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

<h2 class="text-center text-white mt-3">Your Details</h2>
<center>
    <table border="1" cellpadding="10">
        <tr><th>Name</th><td><?= $row['Name'] ?></td></tr>
        <tr><th>Gender</th><td><?= $row['gender'] ?></td></tr>
        <tr><th>Email</th><td><?= $row['Email'] ?></td></tr>
        <tr><th>Phone</th><td><?= $row['Phone_number'] ?></td></tr>
        <tr><th>Blood Group</th><td><?= $row['blood_group'] ?></td></tr>
        <tr><th>Address</th><td><?= $row['Address'] ?></td></tr>
        <tr><th>Last Donation Date</th><td><?= $row['last_donation_date'] ?></td></tr>

        <?php if (!empty($row['donor_image'])): ?>
            <tr>
                <th>Profile Image</th>
                <td><img src="<?= $row['donor_image'] ?>" class="profile"></td>
            </tr>
        <?php endif; ?>
    </table>

    <br>
    <a href="donor_update_display.php?donor_id=<?= $row['donor_id'] ?>"><button class="btn btn-info">Update Your Info</button></a>
    <a href="logout.php"><button class="btn btn-secondary">Logout</button></a>
    <a href="donor_update_image.php"><button class="btn btn-warning">Add Profile Image</button></a>
    <a href="bloodDonationsForm.php"><button class="btn btn-success">Donations Request</button></a>
</center>

<?php
// Fetch donation requests for this donor
$query = "SELECT * FROM donations WHERE donor_id = '$donor_id' ORDER BY donation_date DESC";
$data = mysqli_query($conn, $query);
?>

<div class="container mt-5">
    <h2 class="text-center text-white">Donation Requests</h2>

    <table class="table table-bordered mt-4">
        <thead class="table-dark">
            <tr>
                <th>Donation ID</th>
                <th>Donor ID</th>
                <th>Blood Group</th>
                <th>Units</th>
                <th>Donation Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($data) > 0) {
                while ($row = mysqli_fetch_assoc($data)) {
                    $status = $row['status'];
                    $badgeClass = 'bg-warning';
                    if ($status == 'approved') $badgeClass = 'bg-success';
                    elseif ($status == 'rejected') $badgeClass = 'bg-danger';

                    echo "<tr>
                            <td>{$row['donation_id']}</td>
                            <td>{$row['donor_id']}</td>
                            <td>{$row['blood_group']}</td>
                            <td>{$row['units']}</td>
                            <td>{$row['donation_date']}</td>
                            <td><span class='badge $badgeClass'>" . ucfirst($status) . "</span></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='text-center'>No donation requests found.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
