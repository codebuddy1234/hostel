<?php 
session_start();
include('connect.php');

if (isset($_SESSION['user'])) {
    $user_email = $_SESSION['user'];
    extract($_POST);

    if (isset($update_ok)) {
        $query = "UPDATE users SET Firstname='$user_firstname', Lastname='$user_lastname' WHERE Email='$user_email'";
        $result = mysqli_query($conn, $query);
        if ($result) {
            echo "<script>
            alert('Profile updated successfully!');
            window.location='profile.php';
          </script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
} else {
    echo "<script>
            alert('Unauthorized access. Please log in.');
            window.location='login.html';
          </script>";
}
?>
