<?php
// session_start();
include("connection.php");

$patient_id =$_GET['patient_id'];
$query = "DELETE FROM patient WHERE patient_id = '$patient_id'";
$data = mysqli_query($conn, $query);

if($data){
    echo "<script>alert('Record Deleted successfully'); window.location.href='patient_allDetails_display.php';</script>";
}
else{
    echo "<script>alert('Update failed');</script>";
}

?>