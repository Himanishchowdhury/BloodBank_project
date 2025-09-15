<?php
include("connection.php");

// Handle approval or rejection
if (isset($_GET['request_id']) && isset($_GET['action'])) {
    $request_id = $_GET['request_id'];
    $action = $_GET['action'];
    $status = ($action === 'approve') ? 'approved' : 'rejected';

    // Get request details
    $fetch = mysqli_query($conn, "SELECT blood_group, units FROM requests WHERE request_id='$request_id'");
    $row = mysqli_fetch_assoc($fetch);

    if ($row) {
        $blood_group = $row['blood_group'];
        $units = (int)$row['units'];

        // If approving, check stock first
        if ($status === 'approved') {
            $stockCheck = mysqli_query($conn, "SELECT * FROM blood_stock WHERE blood_group='$blood_group'");
            if (mysqli_num_rows($stockCheck) > 0) {
                $stock = mysqli_fetch_assoc($stockCheck);
                $available = (int)$stock['units_available'];

                if ($available >= $units) {
                    // Enough stock, approve and decrease stock
                    mysqli_query($conn, "UPDATE requests SET status = 'approved' WHERE request_id = '$request_id'");
                    mysqli_query($conn, "UPDATE blood_stock SET units_available = units_available - $units WHERE blood_group='$blood_group'");
                } else {
                    // Not enough stock
                    echo "<script>alert('Insufficient stock for $blood_group.');</script>";
                }
            } else {
                echo "<script>alert('No stock available for $blood_group.');</script>";
            }
        } else {
            // Just reject
            mysqli_query($conn, "UPDATE requests SET status = 'rejected' WHERE request_id = '$request_id'");
        }
    }
}

// Fetch all blood requests
$query = "SELECT * FROM requests";
$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blood Requests</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #d071f9">
<div class="container mt-5">
    <h2 class="text-white text-center">Blood Requests</h2>
    <table class="table table-bordered table-striped mt-4">
        <thead class="table-dark">
            <tr>
                <th>Request ID</th>
                <th>Patient ID</th>
                <th>Blood Group</th>
                <th>Units</th>
                <th>Request Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($data)) {
                $badge = $row['status'] === 'approved' ? 'success' : ($row['status'] === 'rejected' ? 'danger' : 'warning');
                echo "<tr>
                    <td>{$row['request_id']}</td>
                    <td>{$row['patient_id']}</td>
                    <td>{$row['blood_group']}</td>
                    <td>{$row['units']}</td>
                    <td>{$row['request_date']}</td>
                    <td><span class='badge bg-$badge'>" . ucfirst($row['status']) . "</span></td>
                    <td>";
                if ($row['status'] === 'pending') {
                    echo "<a href='?request_id={$row['request_id']}&action=approve' class='btn btn-success btn-sm mb-1'>Approve</a>
                          <a href='?request_id={$row['request_id']}&action=reject' class='btn btn-danger btn-sm'>Reject</a>";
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
