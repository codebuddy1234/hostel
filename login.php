<?php 
session_start(); // Start the session

include('connect.php'); // Include your database connection

extract($_POST); // Extract variables from the POST array

// Ensure that the email variable is set before querying
if (isset($email)) {
    $query = "SELECT * FROM users WHERE Email='$email' and Password='$password'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_fetch_assoc($result)) {
        $_SESSION['user'] = $email; // Store user email in the session
        $user_email= $_SESSION['user'];
        $query="select * from users where Email='$user_email' ";
        $result=mysqli_query($conn,$query);
        if($result){
            $user_data=mysqli_fetch_assoc($result);
           
            echo "<script>
            alert('Welcome ".$user_data['Firstname']." ".$user_data['Lastname']."');
            window.location='home.php';
        </script>";
        }

       
    } else {
        echo "<script>
            window.location='error.html';      
        </script>";
    }
} else {
    echo "<script>
        alert('Email not provided');
        window.location='error.html';      
    </script>";
}

?>
