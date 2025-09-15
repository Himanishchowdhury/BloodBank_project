<?php
// session_start();
include("connection.php");

$donor_id =$_GET['donor_id'];
$query = "DELETE FROM donor WHERE donor_id = '$donor_id'";
$data = mysqli_query($conn, $query);

if($data){
    echo "<script>alert('Record Deleted successfully'); window.location.href='donor_allDetails_display.php';</script>";
}
else{
    echo "<script>alert('Update failed');</script>";
}

?>