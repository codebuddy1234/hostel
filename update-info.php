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
                <form action='update-done.php' id='user-info-form' method='POST' class='space-y-4'>
                    <?php $user_profile_data = mysqli_fetch_assoc($result); ?>
                    <div>
                        <label class='block text-sm font-medium text-gray-700'>Firstname:</label>
                        <input name='user_firstname' type='text' value='<?php echo htmlspecialchars($user_profile_data['Firstname']); ?>' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm'>
                    </div>
                    <div>
                        <label class='block text-sm font-medium text-gray-700'>Lastname:</label>
                        <input name='user_lastname' type='text' value='<?php echo htmlspecialchars($user_profile_data['Lastname']); ?>' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm'>
                    </div>
                    <div>
                        <label class='block text-sm font-medium text-gray-700'>Email:</label>
                        <input name='user_email' type='email' id='email' value='<?php echo htmlspecialchars($user_profile_data['Email']); ?>' class='mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm'>
                    </div>
                    <button name='update_ok' type='submit' class='mt-4 w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500'>Update Information</button>
                </form>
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