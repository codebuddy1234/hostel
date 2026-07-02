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
    <!-- Booking Section -->
    <section class='container max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-lg mt-10'>
        <h2 class="text-3xl font-bold text-center mb-8">Book Your Hostel</h2>
        <form id="booking-form" class='space-y-4'>
            <div class="form-group">
                <label for="hostel" class="block text-lg font-semibold mb-2">Select Hostel:</label>
                <select id="hostel" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-600" required>
                    <option value="" disabled selected>Select a hostel</option>
                    <option value="Rajmahal Hostel">Rajmahal Hostel, Located in Shastri Nagar</option>
                    <option value="Meera Hostel">Meera Hostel, Situated on MG Road</option>
                    <option value="Shri Ram Hostel">Shri Ram Hostel, Near Ring Road</option>
                    <option value="Maax Hostel">Maax Hostel, In Gandhinagar</option>
                    <option value="Shri Hostel">Shri Hostel, Close to railway station</option>
                    <option value="Maratha Hostel">Maratha Hostel, Near Bus Stand</option>
                    <option value="Raj Hostel">Raj Hostel, Located in Shivaji Nagar</option>
                    <option value="Royal Hostel">Royal Hostel, Near College Road</option>
                    <option value="Elite Hostel">Elite Hostel, Located in Ameerpet</option>
                    <option value="Premier Hostel">Premier Hostel, In New Colony</option>
                    <option value="Sunrise Hostel">Sunrise Hostel, Located in East Jalgaon</option>
                    <option value="Nexa Hostel">Nexa Hostel, In Central Jalgaon</option>
                    <option value="Hare Krishna Hostel">Hare Krishna Hostel, Located in West Jalgaon</option>
                    <option value="Sumit Hostel">Sumit Hostel, In North Jalgaon</option>
                    <option value="Vista Hostel">Vista Hostel, Located in South Jalgaon</option>
                    <option value="Veer Hostel">Veer Hostel, Near City Center</option>
                    <option value="Koli Hostel">Koli Hostel, In Market Area</option>
                    <option value="Jadhav Hostel">Jadhav Hostel, Located near University</option>
                    <option value="Stree Hostel">Stree Hostel, In Downtown</option>
                    <option value="Maharaj Hostel">Maharaj Hostel, Located in Old Town</option>
                </select>
            </div>

            <div class="form-group">
                <label for="check-in" class="block text-lg font-semibold mb-2">Check-in Date:</label>
                <input type="date" id="check-in" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-600" required>
            </div>

            <div class="form-group">
                <label for="check-out" class="block text-lg font-semibold mb-2">Check-out Date:</label>
                <input type="date" id="check-out" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-600" required>
            </div>

            <div class="form-group">
                <label for="guests" class="block text-lg font-semibold mb-2">Number of Guests:</label>
                <input type="number" id="guests" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-600" min="1" required>
            </div>

            <div class="form-group">
                <label for="payment-method" class="block text-lg font-semibold mb-2">Payment Method:</label>
                <select id="payment-method" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-600" required>
                    <option value="" disabled selected>Select a payment method</option>
                    <option value="upi">UPI (PhonePe, Paytm, Google Pay)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="amount" class="block text-lg font-semibold mb-2">Booking Amount:</label>
                <input type="text" id="amount" class="w-full border border-gray-300 rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-600 bg-gray-100" value="₹1000" readonly>
            </div>

            <button type="button" onclick="submitBooking()" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">Submit Booking</button>
        </form>

        <!-- Booking Confirmation Section -->
        <div id="booking-confirmation" class="mt-8 p-6 bg-green-100 border border-green-300 rounded-lg hidden">
            <h3 class="text-2xl font-semibold mb-4">Booking Confirmation</h3>
            <p id="confirmation-details" class="text-lg"></p>
            <p class="mt-4"><strong>Note:</strong> Your booking is 100% refundable if you do not like the hostel.</p>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-blue-600 text-white py-4 mt-12">
        <div class="container mx-auto flex flex-col sm:flex-row justify-between items-center">
            <div class="contact-info text-sm mb-4 sm:mb-0">
                <p>Contact us: <a href="mailto:webmail@example.com" class="underline hover:text-blue-200">webmail@example.com</a></p>
            </div>
            <div class="social-media flex space-x-4">
                <a href="#" class="hover:text-blue-200">Facebook</a>
                <a href="#" class="hover:text-blue-200">Twitter</a>
                <a href="#" class="hover:text-blue-200">Instagram</a>
            </div>
        </div>
    </footer>

    <script>
        function submitBooking() {
            const hostel = document.getElementById('hostel').value;
            const checkIn = document.getElementById('check-in').value;
            const checkOut = document.getElementById('check-out').value;
            const guests = document.getElementById('guests').value;
            const paymentMethod = document.getElementById('payment-method').value;
            const amount = document.getElementById('amount').value;
        
            // Perform validation
            if (!hostel || !checkIn || !checkOut || !guests || !paymentMethod) {
                alert('Please fill out all fields.');
                return;
            }
        
            // Store booking data in localStorage
            const bookingData = {
                hostel,
                checkIn,
                checkOut,
                guests,
                paymentMethod,
                amount
            };
            localStorage.setItem('latestBooking', JSON.stringify(bookingData));
        
            // Redirect to bookings page
            window.location.href = 'bookings.php';
        }

        // Mobile menu toggle
        document.getElementById('menu-btn').addEventListener('click', () => {
            const menu = document.getElementById('menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>

</html>
