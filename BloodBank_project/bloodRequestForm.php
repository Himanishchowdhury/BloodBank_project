<?php 
session_start();
include 'connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if patient_id is available in session
if (!isset($_SESSION['patient_id'])) {
    echo "You must be logged in to request blood.";
    exit;
}

$patient_id = $_SESSION['patient_id'];
$success = $error = "";

// Form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $blood_group = mysqli_real_escape_string($conn, $_POST['blood_group']);
    $units = (int)$_POST['units'];
    $request_date = date('Y-m-d');
    $status = 'pending';

   
    $check = mysqli_query($conn, "SELECT patient_id FROM patient WHERE patient_id = '$patient_id'");
    if (mysqli_num_rows($check) > 0 && $blood_group && $units > 0) {
        // Insert into requests table
        $query = "INSERT INTO requests (patient_id, blood_group, units, request_date, status) 
                  VALUES ('$patient_id', '$blood_group', '$units', '$request_date', '$status')";
        $data = mysqli_query($conn, $query);

        if ($data) {
            $_SESSION['message'] = "Request submitted successfully!";
            header("Location: bloodRequestForm.php");
            exit;
        } else {
            $error = "Database error: " . mysqli_error($conn);
        }
    } else {
        $error = "Invalid data or patient not found.";
    }
}

// Display success message
if (isset($_SESSION['message'])) {
    $success = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Donate Blood</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="text-center text-danger mb-4">Donate Blood</h2>

    <?php if ($success): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" action="" class="p-4 bg-white shadow rounded">

        <!-- Display Logged-in patient ID -->
        <div class="mb-3">
            <label for="patient_id" class="form-label">Logged in Patient ID</label>
            <input type="text" class="form-control" value="<?php echo $patient_id; ?>" readonly>
        </div>

        <!-- Hidden input to send patient_id -->
        <input type="hidden" name="patient_id" value="<?php echo $patient_id; ?>">

        <!-- Blood Group -->
        <div class="mb-3">
            <label for="blood_group" class="form-label">Blood Group</label>
            <select name="blood_group" class="form-select" required>
                <option value="">-- Select Blood Group --</option>
                <?php
                $groups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                foreach ($groups as $group) {
                    echo "<option value='$group'>$group</option>";
                }
                ?>
            </select>
        </div>

        <!-- Units -->
        <div class="mb-3">
            <label for="units" class="form-label">Number of Units</label>
            <input type="number" name="units" class="form-control" min="1" required>
        </div>

        <!-- Submit Button -->
        <button type="submit" name="submit" class="btn btn-danger w-100">Request</button>
    </form>

    <div class="text-center mt-3">
        <a href="patient_displayDetails.php" class="btn btn-secondary">Back</a>
    </div>
</div>
</body>
</html>
