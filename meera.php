<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostel Finder</title>
    <!-- Import Tailwind CSS from CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/js/splide.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.12/dist/css/splide.min.css">
    <!-- Import Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body class="bg-gray-100 text-gray-900">


    <?php
    include('Header.html');
    include('connect.php');
?>


    <section class="hostel-details py-12 px-4 md:px-8 lg:px-16">
        <h2 class="text-3xl font-bold text-center mb-8">Meera Hostel</h2>

        <!-- Carousel for Hostel Images -->
        <div id="image-carousel" class="splide mb-8 max-w-4xl mx-auto">
            <div class="splide__track">
                <ul class="splide__list">
                    <li class="splide__slide">
                        <img src="hostels images/h (2)/F.jpg" alt="Rajmahal Hostel Image 1"
                            class="w-full h-96 object-cover rounded-md">
                    </li>
                    <li class="splide__slide">
                        <img src="hostels images/H (2)/BED.jpg" Rajmahal Hostel Image 2"
                            class="w-full h-96 object-cover rounded-md">
                    </li>
                    <li class="splide__slide">
                        <img src="hostels images/H (2)/K.jpg" alt="Rajmahal Hostel Image 3"
                            class="w-full h-96 object-cover rounded-md">
                    </li>
                </ul>
            </div>
        </div>

        <!-- Location Section -->
        <div class="location mb-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Location</h3>
            <p>MG Road, Near Bus Stand, Jalgaon, Maharashtra</p>
            <div class="w-full h-64">
                <iframe class="w-full h-full rounded-md"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d12091.279248987166!2d75.5614!3d20.9964!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zTUcgUm9hZA!5e0!3m2!1sen!2sin!4v1620844883336!5m2!1sen!2sin"
                    allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
        
        <div class="owner-info mb-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Owner Details</h3>
            <p><strong>Name:</strong> Ms. Sunita Deshmukh</p>
            <p><strong>Contact No:</strong> +91-9876543222</p>
            <p><strong>Email:</strong> sunita.desmukh@example.com</p>
        </div>
        
        <div class="address mb-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Address</h3>
            <p>Meera Hostel, 45 MG Road, Jalgaon, Maharashtra - 425002</p>
        </div>
    <form action="bookingform.php" method="get">
            <div class="actions text-center">
                <input type="hidden" name="hostel_name" value="Meera Hostel">
                <input type="hidden" name="user" value="Lokesh Sapkale">
                <input type="hidden" name="owner" value="Sunil Patil">
                <button type="submit" name="book_now" value="true" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Book Now</button>
            </div>
    </form>
    </section>
    <footer class="bg-blue-600 p-4 text-center text-white">
        <p>&copy; 2024 Hostel Finder. All rights reserved.</p>
        <p>Developed by Lokesh.D.Sapkale</p>
    </footer>

    <!-- JavaScript to handle menu toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new Splide('#image-carousel', {
                type: 'loop',
                autoplay: true,
                perPage: 1,
                heightRatio: 0.75, // Ensures images maintain 4:3 aspect ratio
                cover: true,
            }).mount();
        });
        </script>
<script src="script.js"></script>
</body>

</html>