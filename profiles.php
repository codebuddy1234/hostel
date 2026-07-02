<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Finder - Profile</title>
    <link rel="stylesheet" href="afterlogin.css">
</head>
<body>
<?php
    include('Header.html');
    include('connect.php');
    $query="select * from users where Firstname='Lokesh'";
    $result=mysqli_query($conn,$query);
    if($result){
        echo "
            <!-- Profile Section -->
     <section class='profile'>
        <h2>Your Profile</h2>
        
        <!-- User Information -->
        <div class='user-info'>
            <h3>Personal Information</h3>
            <form id='user-info-form'>
        ";
        while($row=mysqli_fetch_assoc($result)){
            echo "<label for='username'>Username:</label>
            <input type='text' value='".$row['Firstname']." ". $row['Lastname']."' disabled>
             <label for=iemail'>Email:</label>
                <input type='email' id='email' value='".$row['Email']."' disabled>
            ";
      
        
?>

                
                
               
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" value="1234567890">
                <button type="button" onclick="updateUserInfo()">Update Information</button>
            </form>
        </div>

        <!-- Change Password -->
        <div class="change-password">
            <h3>Change Password</h3>
            <form id="change-password-form">
                <label for="current-password">Current Password:</label>
                <input type="password" id="current-password" required>
                <label for="new-password">New Password:</label>
                <input type="password" id="new-password" required>
                <label for="confirm-password">Confirm New Password:</label>
                <input type="password" id="confirm-password" required>
                <button type="button" onclick="changePassword()">Change Password</button>
            </form>
        </div>

        <!-- Booking History -->
        <div class="booking-history">
            <h3>Your Booking History</h3>
            <ul id="booking-history-list">
                <!-- Booking history items will be dynamically inserted here -->
            </ul>
        </div>
    </section>

    <!-- Footer Section -->
    <footer>
        <div class="contact-info">
            <p>Contact us: webmail@example.com</p>
        </div>
        <div class="social-media">
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
            <a href="#">Instagram</a>
        </div>
    </footer>
 <?php 
   }  
}
?>

    <script src="script.js"></script>
</body>
</html>
