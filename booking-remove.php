<?php
include 'connect.php';
extract($_GET);
$q="update bookings set booking_deleted=1 where booked_hostel='$booked_hostel'";
$res=mysqli_query($conn,$q);
if($res){
    echo "<script>
    alert('data deleted successfully');
    window.location='bookingsShow.php';
</script>";
}else{
    echo "<script>
    alert('Error');
    window.history.back();
</script>";
}

?>