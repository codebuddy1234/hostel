<?php
include 'connect.php';

extract($_GET);
$book_now='true'? 1 : 0;
$q="INSERT INTO `bookings`( `booked_hostel`, `booked_user`, `booked_status`) VALUES ('$hostel_name','$user','$book_now')";
$result=mysqli_query($conn,$q);
if($result){
    echo "<script>
        alert('".$hostel_name."your hostel is booked!!, Thank You !!!');
        window.location='bookingsShow.php';
    </script>";
} else{
    echo "<script>
    alert('Error');
    window.history.back();
</script>";
}
?>