<?php
include("connection.php");

// Search filter
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Base query
$query = "SELECT * FROM blood_stock";

// Append WHERE clause if search is provided
if (!empty($search)) {
    $query .= " WHERE blood_group LIKE '%$search%'";
}

// Add ORDER BY clause
$query .= " ORDER BY blood_group ASC";

$data = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #d071f9;
        }
        table {
            background-color: white;
            border-collapse: collapse;
            width: 70%;
            margin: auto;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        h2 {
            margin-top: 20px;
            color: white;
        }
    </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">Available Blood Inventory</h2>

    <!-- Search Bar -->
    <form method="GET" class="mb-4 text-center">
        <input type="text" name="search" class="form-control w-50 d-inline-block" placeholder="Search by Blood Group" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <table class="table table-bordered mt-4">
        <thead class="table-dark">
            <tr>
                <th>Blood Group</th>
                <th>Units Available</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($data) > 0) {
                while ($row = mysqli_fetch_assoc($data)) {
                    echo "<tr>
                            <td>{$row['blood_group']}</td>
                            <td>{$row['units_available']}</td>
                            <td>
                                <a href='edit_inventory.php?blood_id={$row['blood_id']}' class='btn btn-warning btn-sm'>Edit</a>
                                <a href='delete_inventory.php?blood_id={$row['blood_id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                            </td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='3' class='text-center'>No inventory data found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="text-center mt-4">
        <a href="admin_dashboard.php" class="btn btn-primary">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
