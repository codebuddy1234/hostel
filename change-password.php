<?php session_start();
include('connect.php');
extract($_POST);
$user_email=$_SESSION['user'];
if($new_password==$confirm_new_password){
        $query="update users set Password='$confirm_new_password' where Email='$user_email'";
        $result=mysqli_query($conn,$query);
        if($result){
            echo "<script>
        alert('Password Changes Successfully!!!');
        window.location='profile.php';
    </script>";
        }
}else{
    echo "<script>
        alert('password doesn't match!!!');
        window.history.back();
    </script>";
}

?>