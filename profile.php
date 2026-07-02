<?php session_start();
if(!$_SESSION['user']){
    echo "<script>
    window.location='login.html';
    </script>";
}else{
$user_email = $_SESSION['user'];
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Finder - Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900">
    <?php
    include('Header.html');
    include('connect.php');
    $query = "select * from users where Email='$user_email'";
    $result = mysqli_query($conn, $query);
    if ($result) {
    ?>
        <!-- Profile Section -->
        <section class='profile max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-lg mt-10'>
            <h2 class='text-3xl font-bold mb-6 text-center'>Your Profile</h2>
            
            <!-- User Information -->
            <div class='user-info mb-8'>
                <h3 class='text-xl font-semibold mb-4'>Personal Information</h3>
                <form action='update-info.php' method='POST' id='user-info-form'  class='space-y-4'>
                    <?php $user_profile_data=mysqli_fetch_assoc($result)  ?>
                        <div>
                            <label for='firstname' class='block text-sm font-medium text-gray-700'>Username:</label>
                            <input type='text' value='<?php echo $user_profile_data['Firstname'] ?>' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm' disabled>
                        </div>
                        <div>
                            <label for='lastname' class='block text-sm font-medium text-gray-700'>Username:</label>
                            <input type='text' value='<?php echo$user_profile_data['Lastname']; ?>' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm' disabled>
                        </div>
                        <div>
                            <label for='email' class='block text-sm font-medium text-gray-700'>Email:</label>
                            <input type='email' id='email' value='<?php echo $user_profile_data['Email']; ?>' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm' disabled>
                        </div>
                    <button name='update' type='submit'  class='mt-4 w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500'>Update Information</button>
                </form>
            </div>

            <!-- Change Password -->
            <div class='change-password mb-8'>
                <h3 class='text-xl font-semibold mb-4'>Change Password</h3>
                <form id='change-password-form' method='post' action='change-password.php' class='space-y-4'>
                    <div>
                        <label for='current-password' class='block text-sm font-medium text-gray-700'>Current Password:</label>
                        <input name='current_password' type='password' id='current-password' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm' required>
                    </div>
                    <div>
                        <label for='new-password' class='block text-sm font-medium text-gray-700'>New Password:</label>
                        <input name='new_password' type='password' id='new-password' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm' required>
                    </div>
                    <div>
                        <label for='confirm-password' class='block text-sm font-medium text-gray-700'>Confirm New Password:</label>
                        <input name='confirm_new_password' type='password' id='confirm-password' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm' required>
                    </div>
                    <button type='submit' name='change_password' class='mt-4 w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500'>Change Password</button>
                </form>
            </div>

            <!-- Booking History -->
            <div class='booking-history'>
                <h3 class='text-xl font-semibold mb-4'>Your Booking History</h3>
                <ul id='booking-history-list' class='space-y-4'>
                    <!-- Booking history items will be dynamically inserted here -->
                </ul>
            </div>
        </section>

        <!-- Footer Section -->
        <footer class='bg-gray-800 text-white mt-10'>
            <div class='container mx-auto px-6 py-4 flex flex-col md:flex-row justify-between items-center'>
                <div class='contact-info text-center md:text-left'>
                    <p>Contact us: webmail@example.com</p>
                </div>
                <div class='social-media flex space-x-4 mt-4 md:mt-0'>
                    <a href='#' class='hover:text-blue-400'>Facebook</a>
                    <a href='#' class='hover:text-blue-400'>Twitter</a>
                    <a href='#' class='hover:text-blue-400'>Instagram</a>
                </div>
            </div>
        </footer>

    <?php
    }
    ?>

    <script src='script.js'></script>
</body>

</html>
<?php
}
?>