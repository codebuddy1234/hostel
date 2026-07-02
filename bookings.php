<?php session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Finder - Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Loader animation */
        .loader {
            border: 4px solid #f3f3f3;
            border-radius: 50%;
            border-top: 4px solid #3498db;
            width: 30px;
            height: 30px;
            animation: spin 2s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-900">
        <?php
            include('Header.html');
            include('connect.php');
        ?>
    <!-- Payment Section -->
    <section class="container max-w-lg mx-auto p-6 bg-white shadow-lg rounded-lg mt-10">
        <h2 class="text-3xl font-bold text-center mb-8">Complete Your Payment</h2>
        <p class="text-center text-gray-600 mb-6">Please scan the QR code below with your UPI app to proceed.</p>

        <!-- QR Code -->
        <div id="qr-section" class="flex justify-center mb-6">
            <img src="hostels images/hostelfinderqr.jpg" alt="UPI QR Code" class="w-56 h-58 rounded-lg shadow-md">
        </div>

        <!-- Timer -->
        <div class="text-center text-red-600 font-bold mb-4">
            <p>Time remaining to complete payment: <span id="timer" class="text-lg"></span></p>
        </div>

        <!-- Payment Screenshot Upload -->
        <div class="text-center">
            <label for="screenshot-upload" class="bg-blue-600 text-white px-4 py-2 rounded-lg cursor-pointer hover:bg-blue-700">Upload Payment Screenshot</label>
            <input type="file" id="screenshot-upload" class="hidden" accept="image/*" onchange="handleScreenshotUpload(event)">
        </div>

        <div class="flex justify-center mt-4">
            <img id="screenshot-preview" class="hidden w-48 h-48 rounded-lg shadow-md">
        </div>

        <!-- Loader Animation -->
        <div id="loader" class="loader hidden mx-auto mt-4"></div>
    </section>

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
    <script src='script.js'></script>
    <script>
        // Timer functionality
        let countdownTime = 10 * 60; // 10 minutes in seconds
        const timerElement = document.getElementById('timer');

        function startTimer() {
            const interval = setInterval(() => {
                const minutes = Math.floor(countdownTime / 60);
                const seconds = countdownTime % 60;
                timerElement.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
                countdownTime--;

                if (countdownTime < 0) {
                    clearInterval(interval);
                    // Redirect to bookings page on timeout
                    Swal.fire({
                        icon: 'error',
                        title: 'Payment Timeout!',
                        text: 'Time has run out. Please try the payment again.',
                        showConfirmButton: false,
                        timer: 3000
                    }).then(() => {
                        window.location.href = 'bookings.html';
                    });
                }
            }, 1000);
        }
        startTimer();

        // Handle screenshot upload
        function handleScreenshotUpload(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('screenshot-preview');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    
                    // Show success popup
                    Swal.fire({
                        icon: 'success',
                        title: 'Screenshot Uploaded!',
                        text: 'Your payment will be verified shortly.',
                        showConfirmButton: false,
                        timer: 3000
                    }).then(() => {
                        // Redirect to booking confirmation page after success
                        window.location.href = 'booking.php';
                    });
                };
                reader.readAsDataURL(file);
            }
        }

        // Mobile menu toggle
        document.getElementById('menu-btn').addEventListener('click', () => {
            const menu = document.getElementById('menu');
            menu.classList.toggle('hidden');
        });
    </script>

</body>

</html>
