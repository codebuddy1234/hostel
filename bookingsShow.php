<?php session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Finder</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body class="bg-gray-100 text-gray-900">

<?php
        include('Header.html');
        include('connect.php');
    ?>
    <!-- Booking Information Section -->
    <section class="p-4">
        <h2 class="text-2xl font-semibold mb-4">Your Bookings</h2>

        <!-- Search Bar -->
        <div class="mb-4 flex space-x-2">
            <input type="text" id="search-input" placeholder="Search bookings..." class="w-full p-2 border rounded-md">
            <button onclick="searchBookings()" class="bg-blue-500 text-white px-4 py-2 rounded-md">Search</button>
        </div>

        <!-- Booking Details -->
        <div class="space-y-4" id="booking-list">
            <?php
                $q="select * from bookings where booked_status=1 && booking_deleted=0";
                $res=mysqli_query($conn,$q);
                if($res){
                    while($row=mysqli_fetch_array($res)){
                        if($row['booked_status']==='1') $status='Booked';
                        else $status='Pending';
                        echo"
             <div class='flex flex-col md:flex-row bg-white shadow-md rounded-lg p-4'>
                <div class='md:ml-4 mt-4 md:mt-0 flex-1'>
                    <h3 class='text-xl font-semibold'>Hostel 1</h3>
                    <p>Booked Id:'".$row['booking_id']."'</p>
                    <p>Booked Hostel:'".$row['booked_hostel']."'</p>
                    <p>Booked User:'".$row['booked_user']."'</p>
                    <p>Booked Status:'".$status."'</p>
                    <form action='booking-remove.php' method='get'>
                    <div class='flex space-x-4 mt-4'>
                    <input type='hidden' name='booked_hostel' value='".$row['booked_hostel']."' />
                        <button class='bg-green-500 text-white px-4 py-2 rounded-md' onclick='viewBooking('12345')'>View</button>
                        <button name='cancel' value='1' class='bg-red-500 text-white px-4 py-2 rounded-md' onclick='cancelBooking('12345')'>Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
                        ";
                    }
                }
            ?>
            <!-- Add more booking items as needed -->
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-blue-600 text-white py-4 sm:py-8">
        <div class="container mx-auto text-center px-4 sm:px-6 lg:px-8">
            <p>Contact us: lokeshbusiness@abc.com</p>
            <div class="social-media flex justify-center space-x-4 mt-4">
                <a href="#" class="hover:underline">Facebook</a>
                <a href="#" class="hover:underline">Twitter</a>
                <a href="#" class="hover:underline">Instagram</a>
            </div>
        </div>
    </footer>
    <script src="script.js"></script>
    <script>
        // Function to filter bookings based on search input
function searchBookings() {
    const input = document.getElementById('search-input').value.toLowerCase();
    const bookingItems = document.getElementsByClassName('booking-item');

    for (let i = 0; i < bookingItems.length; i++) {
        const name = bookingItems[i].getAttribute('data-name').toLowerCase();
        if (name.includes(input)) {
            bookingItems[i].style.display = 'block';
        } else {
            bookingItems[i].style.display = 'none';
        }
    }
}

// Function to view booking details
function viewBooking(bookingId) {
    alert(`Viewing details for booking ID: ${bookingId}`);
    // Here you can add code to fetch and display detailed booking information
}

// Function to cancel a booking
function cancelBooking(bookingId) {
    const confirmation = confirm(`Are you sure you want to cancel booking ID: ${bookingId}?`);
    if (confirmation) {
        const bookingList = document.getElementById('booking-list');
        const bookingItems = bookingList.getElementsByClassName('booking-item');
        
        for (let i = 0; i < bookingItems.length; i++) {
            if (bookingItems[i].querySelector('.booking-details p:nth-of-type(1)').textContent === `Booking ID: ${bookingId}`) {
                bookingList.removeChild(bookingItems[i]);
                break;
            }
        }
    }
}</script>
</body>

</html>
