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
    <title>Hostel Finder</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800">
    <?php
        include('Header.html');
        include('connect.php');
    ?>

    <!-- Welcome Section -->
    <section class="bg-blue-100 text-center py-12 sm:py-16 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl sm:text-4xl font-bold mb-4">Welcome to Hostel Finder</h1>
        <p class="text-base sm:text-lg mb-6">Discover the best hostels in Jalgaon city for students.</p>
        <a href="hostels.php" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">Find Your Hostel</a>
    </section>

    <!-- Discover Facilities Section -->
    <section class="container mx-auto py-8 sm:py-12 px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6 sm:mb-8">Discover Our Facilities</h2>
        <ul class="inline-block text-left">
            <li class="space-y-3 sm:space-y-4 text-base sm:text-lg">Easy search and filter options for hostels.</li>
            <li class="space-y-3 sm:space-y-4 text-base sm:text-lg">Detailed hostel information and images.</li>
            <li class="space-y-3 sm:space-y-4 text-base sm:text-lg">Owner information and contact details.</li>
            <li class="space-y-3 sm:space-y-4 text-base sm:text-lg">Price comparison and booking options.</li>
            <li class="space-y-3 sm:space-y-4 text-base sm:text-lg">User reviews and ratings.</li>
        </ul>
    </section>

    <!-- Featured Hostels Section -->
    <section class="bg-gray-100 py-8 sm:py-12">
        <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6 sm:mb-8">Featured Hostels</h2>
        <div class="container mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 px-4 sm:px-6 lg:px-8">
            <div class="hostel-item bg-white shadow-lg rounded-lg overflow-hidden">
                <img src="hostels images/h (1)/F.jpg" alt="Featured Rajmahal hostel" class="w-full h-40 sm:h-48 object-cover">
                <div class="p-4 sm:p-6">
                    <h3 class="text-xl sm:text-2xl font-bold mb-2">Rajmahal hostel</h3>
                    <p class="text-gray-600 text-sm sm:text-base mb-4">Located in Shastri Nagar, affordable rates, excellent facilities.</p>
                    <a href="rajmahal.php" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <div class="hostel-item bg-white shadow-lg rounded-lg overflow-hidden">
                <img src="hostels images/h (2)/F.jpg" alt="Featured Meera Hostel" class="w-full h-40 sm:h-48 object-cover">
                <div class="p-4 sm:p-6">
                    <h3 class="text-xl sm:text-2xl font-bold mb-2">Meera Hostel</h3>
                    <p class="text-gray-600 text-sm sm:text-base mb-4">Situated on MG Road, comfortable stay with modern amenities.</p>
                    <a href="meera.php" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <div class="hostel-item bg-white shadow-lg rounded-lg overflow-hidden">
                <img src="hostels images/h (3)/F.jpg" alt="Featured Shri Ram Hostel" class="w-full h-40 sm:h-48 object-cover">
                <div class="p-4 sm:p-6">
                    <h3 class="text-xl sm:text-2xl font-bold mb-2">Shri Ram Hostel</h3>
                    <p class="text-gray-600 text-sm sm:text-base mb-4">Near Ring Road, vibrant environment, excellent services.</p>
                    <a href="shriram.php" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- User Reviews Section -->
    <section class="container mx-auto py-8 sm:py-12 px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6 sm:mb-8">What Our Users Say</h2>
        <div class="space-y-4 sm:space-y-6">
            <div class="bg-white shadow-lg rounded-lg p-4 sm:p-6">
                <p class="text-gray-600 text-sm sm:text-base">"Great experience! The hostel was clean, affordable, and close to my college." - Ananya S.</p>
            </div>
            <div class="bg-white shadow-lg rounded-lg p-4 sm:p-6">
                <p class="text-gray-600 text-sm sm:text-base">"The search functionality made it easy to find a place that fits my needs. Highly recommend!" - Rajesh K.</p>
            </div>
            <div class="bg-white shadow-lg rounded-lg p-4 sm:p-6">
                <p class="text-gray-600 text-sm sm:text-base">"Wonderful hostels with all the necessary amenities. Booking was a breeze!" - Priya M.</p>
            </div>
        </div>
        <div class="text-center mt-6 sm:mt-8">
            <a href="reviews.html" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">Read More Reviews</a>
        </div>
    </section>

    <!-- PPT Presentation Section -->
    <section class="bg-gray-100 py-8 sm:py-12">
        <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6 sm:mb-8">Our Presentation</h2>
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="slideshow-container relative overflow-hidden">
                <!-- Slides -->
                <div class="mySlides fade hidden w-full">
                    <img src="slide/Slide1.PNG" class="w-full">
                </div>
                <div class="mySlides fade hidden w-full">
                    <img src="slide/Slide2.PNG" class="w-full">
                </div>
                <div class="mySlides fade hidden w-full">
                    <img src="slide/Slide3.PNG" class="w-full">
                </div>
                <div class="mySlides fade hidden w-full">
                    <img src="slide/Slide4.PNG" class="w-full">
                </div>
                <div class="mySlides fade hidden w-full">
                    <img src="slide/Slide5.PNG" class="w-full">
                </div>
                <div class="mySlides fade hidden w-full">
                    <img src="slide/Slide6.PNG" class="w-full">
                </div>
                <div class="mySlides fade hidden w-full">
                    <img src="slide/Slide7.PNG" class="w-full">
                </div>
                <div class="mySlides fade hidden w-full">
                    <img src="slide/Slide8.PNG" class="w-full">
                </div>
                <!-- Previous and Next buttons -->
                <a class="prev absolute top-1/2 transform -translate-y-1/2 left-0 text-white text-2xl font-bold p-2 cursor-pointer bg-blue-600 hover:bg-blue-700" onclick="plusSlides(-1)">&#10094;</a>
                <a class="next absolute top-1/2 transform -translate-y-1/2 right-0 text-white text-2xl font-bold p-2 cursor-pointer bg-blue-600 hover:bg-blue-700" onclick="plusSlides(1)">&#10095;</a>
            </div>
            
            <!-- Dots -->
            <div class="dot-container flex justify-center mt-4">
                <span class="dot bg-blue-600 w-3 sm:w-4 h-3 sm:h-4 rounded-full mx-1 sm:mx-2 cursor-pointer" onclick="currentSlide(1)"></span>
                <span class="dot bg-blue-600 w-3 sm:w-4 h-3 sm:h-4 rounded-full mx-1 sm:mx-2 cursor-pointer" onclick="currentSlide(2)"></span>
                <span class="dot bg-blue-600 w-3 sm:w-4 h-3 sm:h-4 rounded-full mx-1 sm:mx-2 cursor-pointer" onclick="currentSlide(3)"></span>
                <span class="dot bg-blue-600 w-3 sm:w-4 h-3 sm:h-4 rounded-full mx-1 sm:mx-2 cursor-pointer" onclick="currentSlide(4)"></span>
                <span class="dot bg-blue-600 w-3 sm:w-4 h-3 sm:h-4 rounded-full mx-1 sm:mx-2 cursor-pointer" onclick="currentSlide(5)"></span>
                <span class="dot bg-blue-600 w-3 sm:w-4 h-3 sm:h-4 rounded-full mx-1 sm:mx-2 cursor-pointer" onclick="currentSlide(6)"></span>
                <span class="dot bg-blue-600 w-3 sm:w-4 h-3 sm:h-4 rounded-full mx-1 sm:mx-2 cursor-pointer" onclick="currentSlide(7)"></span>
                <span class="dot bg-blue-600 w-3 sm:w-4 h-3 sm:h-4 rounded-full mx-1 sm:mx-2 cursor-pointer" onclick="currentSlide(8)"></span>
            </div>
            <div class="text-center mt-6 sm:mt-8">
                <a href="presentation.pptx" target="_blank" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">More Details</a>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="bg-blue-600 text-white py-4 sm:py-6">
        <div class="container mx-auto text-center px-4 sm:px-6 lg:px-8">
            <p>Contact us: lokeshbusiness@abc.com</p>
            <div class="social-media flex justify-center space-x-4 mt-4">
                <a href="#" class="hover:underline">Facebook</a>
                <a href="#" class="hover:underline">Twitter</a>
                <a href="#" class="hover:underline">Instagram</a>
            </div>
        </div>
    </footer>

    <script src='script.js'></script>
    <script>
    let slideIndex = 1;
    showSlides(slideIndex);

    // Next/previous controls
    function plusSlides(n) {
        showSlides(slideIndex += n);
    }

    // Thumbnail image controls
    function currentSlide(n) {
        showSlides(slideIndex = n);
    }

    function showSlides(n) {
        let i;
        let slides = document.getElementsByClassName("mySlides");
        let dots = document.getElementsByClassName("dot");
        if (n > slides.length) {slideIndex = 1}    
        if (n < 1) {slideIndex = slides.length}
        
        // Hide all slides
        for (i = 0; i < slides.length; i++) {
            slides[i].classList.add("hidden");
            slides[i].style.transform = "translateX(100%)";  // Move slides to the right
        }
        
        // Remove active class from all dots
        for (i = 0; i < dots.length; i++) {
            dots[i].className = dots[i].className.replace(" bg-blue-800", "");
        }
        
        // Show the current slide with sliding effect
        slides[slideIndex-1].classList.remove("hidden");
        slides[slideIndex-1].style.transform = "translateX(0)";  // Slide into view from the right
        
        // Activate the current dot
        dots[slideIndex-1].className += " bg-blue-800";
    }

    // Automatic slide changing
    setInterval(() => {
        plusSlides(1);
    }, 3000); // Change slide every 5 seconds
</script>
</body>
</html>
<?php
}
?>