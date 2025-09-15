
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient All Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">                 
    <style>
        body{
            background: #d071f9;
        }
        table{
            background-color: white;
        
        }
        
        body {
            background: #d071f9;
        }
        table {
            background-color: white;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 4px;
            text-align: center;
        }
        img {
            object-fit: cover;
        }
    
    </style>
</head>

</html>

<?php




include("connection.php");

$query = "SELECT * FROM patient";
$data = mysqli_query($conn,$query);

$total = mysqli_num_rows($data);




if($total != 0){


    ?>
    <h2 align="center"><mark>Patient All Records</mark></h2>
    <div class="container-fluid">
        <div class="mt-2 mb-2 text-end">
            <a href="admin_dashboard.php">
                <button type="submit" name="submit" class="btn btn-primary">GoTo DashBoard</button>
            </a>
        </div>
    </div>

    <center>
    <table border="1" cellspacing="7" width="100%">
        <tr>
        <th width="3%">patient_id</th>
        <th width="8%">patient_image</th>
        <th width="12%">Name</th>
        <th width="13%">Email</th>
        <th width="8%">Password</th>
        <th width="10%">Phone_number</th>
        <th width="5%">gender</th>
        <th width="2%">blood_group</th>
        <th width="3%">age</th>
        <th width="16%">Address</th>
        <th width="12%">Action</th>
        </tr>



    <?php


    while($result = mysqli_fetch_assoc($data)){
        echo "<tr>
                <td>{$result['patient_id']}</td>
                <td><img src= '".$result['patient_image']."' height='80px' width='80px'></td>
                <td>{$result['Name']}</td>
                <td>{$result['Email']}</td>
                <td>{$result['Password']}</td>
                <td>{$result['Phone_number']}</td>
                <td>{$result['gender']}</td>
                <td>{$result['blood_group']}</td>
                <td>{$result['age']}</td>
                <td>{$result['Address']}</td>
                
                
                                
                <td>
                    <a href='admin_update_patientDetails.php?patient_id={$result['patient_id']}' class='btn btn-success btn-sm d-block mb-1'>Update</a>
                    <a href='patient_deleteDetails.php?patient_id={$result['patient_id']}' class='btn btn-danger btn-sm d-block' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                </td>
            </tr>";

    }
}
else{
    echo "No records found";
}

?>
</table>
</center>
