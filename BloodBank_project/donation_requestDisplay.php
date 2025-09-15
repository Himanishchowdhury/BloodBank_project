<?php
include("connection.php");

// Handle approval or rejection
if (isset($_GET['donation_id']) && isset($_GET['action'])) {
    $donation_id = $_GET['donation_id'];
    $action = $_GET['action'];
    $status = ($action === 'approve') ? 'approved' : 'rejected';

    // Get donation details
    $fetch = mysqli_query($conn, "SELECT blood_group, units FROM donations WHERE donation_id='$donation_id'");
    $row = mysqli_fetch_assoc($fetch);

    if ($row) {
        $blood_group = $row['blood_group'];
        $units = (int)$row['units'];

        // Update donation status
        mysqli_query($conn, "UPDATE donations SET status = '$status' WHERE donation_id = '$donation_id'");

        // If approved, update blood stock
        if ($status === 'approved') {
            $stockCheck = mysqli_query($conn, "SELECT * FROM blood_stock WHERE blood_group='$blood_group'");
            if (mysqli_num_rows($stockCheck) > 0) {
                // Update existing stock
                mysqli_query($conn, "UPDATE blood_stock SET units_available = units_available + $units WHERE blood_group='$blood_group'");
            } else {
                // Insert new stock record
                mysqli_query($conn, "INSERT INTO blood_stock (blood_group, units_available) VALUES ('$blood_group', $units)");
            }
        }
    }
}

// Fetch all donations
$query = "SELECT * FROM donations";
$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donations Request</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #d071f9">
<div class="container mt-5">
    <h2 class="text-white text-center">Donation Requests</h2>
    <table class="table table-bordered table-striped mt-4">
        <thead class="table-dark">
            <tr>
                <th>Donation ID</th>
                <th>Donor ID</th>
                <th>Blood Group</th>
                <th>Units</th>
                <th>Donation Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($data)) {
                $badge = $row['status'] === 'approved' ? 'success' : ($row['status'] === 'rejected' ? 'danger' : 'warning');
                echo "<tr>
                    <td>{$row['donation_id']}</td>
                    <td>{$row['donor_id']}</td>
                    <td>{$row['blood_group']}</td>
                    <td>{$row['units']}</td>
                    <td>{$row['donation_date']}</td>
                    <td><span class='badge bg-$badge'>{$row['status']}</span></td>
                    <td>";
                if ($row['status'] === 'pending') {
                    echo "<a href='?donation_id={$row['donation_id']}&action=approve' class='btn btn-success btn-sm mb-1'>Approve</a>
                          <a href='?donation_id={$row['donation_id']}&action=reject' class='btn btn-danger btn-sm'>Reject</a>";
                } else {
                    echo "<span class='text-muted'>No actions</span>";
                }
                echo "</td></tr>";
            } ?>
        </tbody>
    </table>
    <div class="text-center">
        <a href="admin_dashboard.php" class="btn btn-primary">Back to Dashboard</a>
    </div>
</div>
</body>
</html>
