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
<!-- <body class="bg-gray-100 text-gray-900">

    <header class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto flex items-center justify-between py-4 px-6">
            <h1 class="text-3xl font-bold">HostelFinder</h1>
            <nav class="hidden md:flex space-x-6">
                <a href="home.html" class="hover:text-blue-200">Home</a>
                <a href="hostels.html" class="hover:text-blue-200">Hostels</a>
                <a href="bookings.html" class="hover:text-blue-200">Bookings</a>
                <a href="reviews.html" class="hover:text-blue-200">Reviews</a>
                <a href="profile.php" class="hover:text-blue-200">Profile</a>
                <a href="login.html" class="bg-white text-blue-600 px-4 py-1 rounded hover:text-red-400">Logout</a>
            </nav>
            <!-- Mobile Menu Button 
            <div class="md:hidden">
                <button id="menu-btn" class="text-white focus:outline-none">
                    <i class="fas fa-bars fa-2x"></i>
                </button>
            </div>
        </div>
        <!-- Mobile Menu 
        <div id="menu" class="hidden md:hidden bg-blue-600 text-white">
            <nav class="flex flex-col items-center space-y-4 py-4">
                <a href="home.html" class="hover:text-blue-200">Home</a>
                <a href="hostels.html" class="hover:text-blue-200">Hostels</a>
                <a href="bookings.html" class="hover:text-blue-200">Bookings</a>
                <a href="reviews.html" class="hover:text-blue-200">Reviews</a>
                <a href="profile.php" class="hover:text-blue-200">Profile</a>
                <a href="login.html" class="bg-white text-blue-600 px-4 py-1 rounded hover:text-red-400">Logout</a>
            </nav>
        </div>
    </header> -->

    <!-- Hostels Section -->
    <section class="hostels-container py-12 px-4 md:px-8 lg:px-16">
        <h2 class="text-3xl font-bold text-center mb-8">Available Hostels in Jalgaon</h2>

        <!-- Search Bar -->
        <div id="search-bar" class="mb-8 text-center flex justify-center items-center">
            <input type="text" id="search-input" placeholder="Search hostels..." class="w-full md:w-1/2 lg:w-1/3 px-4 py-2 border rounded-l focus:outline-none">
            <button id="search-btn" class="px-4 py-2 bg-blue-600 text-white rounded-r hover:bg-blue-700 focus:outline-none">
                Search
            </button>
        </div>

        <div class="hostel-listing grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
             <!-- Hostel 1 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Rajmahal Hostel" data-description="Located in Shastri Nagar, affordable rates, excellent facilities.">
            <img src="hostels images/h (1)/F.jpg" alt="Hostel 1" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Rajmahal Hostel</h3>
                <p>Located in Shastri Nagar,<br/><b>affordable rates, excellent facilities.</b></p>
                <a href="rajmahal.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 2 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Meera Hostel" data-description="Situated on MG Road, comfortable stay with modern amenities.">
            <img src="hostels images/h (2)/F.jpg" alt="Hostel 2" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Meera Hostel</h3>
                <p>Situated on MG Road,<br/><b>comfortable stay with modern amenities.</b></p>
                <a href="meera.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 3 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Shri Ram Hostel" data-description="Near Ring Road, vibrant environment, excellent services.">
            <img src="hostels images/h (3)/F.jpg" alt="Hostel 3" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Shri Ram Hostel</h3>
                <p>Near Ring Road,<br/><b>vibrant environment, excellent services.</b></p>
                <a href="shriram.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 4 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Maax Hostel" data-description="In Gandhinagar, secure and student-friendly environment.">
            <img src="hostels images/h (4)/F.jpg" alt="Hostel 4" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Maax Hostel</h3>
                <p>In Gandhinagar,<br/><b>secure and student-friendly environment.</b></p>
                <a href="maax.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 5 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Shri Hostel" data-description="Close to railway station, well-maintained and convenient.">
            <img src="hostels images/h (5)/F.jpg" alt="Hostel 5" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Shri Hostel</h3>
                <p>Close to railway station,<br/><b>well-maintained and convenient.</b></p>
                <a href="shri.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 6 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Maratha Hostel" data-description="Near Bus Stand, affordable and modern facilities.">
            <img src="hostels images/h (6)/F.jpg" alt="Hostel 6" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Maratha Hostel</h3>
                <p>Near Bus Stand,<br/><b>affordable and modern facilities.</b></p>
                <a href="maratha.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 7 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Raj Hostel" data-description="Located in Shivaji Nagar, friendly atmosphere, great facilities.">
            <img src="hostels images/h (7)/F.jpg" alt="Hostel 7" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Raj Hostel</h3>
                <p>Located in Shivaji Nagar,<br/><b>friendly atmosphere, great facilities.</b></p>
                <a href="raj.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 8 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Royal Hostel" data-description="Near College Road, clean and comfortable.">
            <img src="hostels images/h (8)/F.jpg" alt="Hostel 8" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Royal Hostel</h3>
                <p>Near College Road,<br/><b>clean and comfortable.</b></p>
                <a href="royal.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 9 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Elite Hostel" data-description="Located in Ameerpet, modern amenities and secure environment.">
            <img src="hostels images/h (9)/F.jpg" alt="Hostel 9" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Elite Hostel</h3>
                <p>Located in Ameerpet,<br/><b>modern amenities and secure environment.</b></p>
                <a href="elite.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
        <!-- Hostel 10 -->
        <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Premier Hostel" data-description="In New Colony, convenient location, well-furnished.">
            <img src="hostels images/h (10)/F.jpg" alt="Hostel 10" class="w-full h-48 object-cover rounded">
            <div class="hostel-info mt-4 text-center">
                <h3 class="text-xl font-bold">Premier Hostel</h3>
                <p>In New Colony,<br/><b>convenient location, well-furnished.</b></p>
                <a href="premier.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
            </div>
        </div>
            <!-- Hostel 11 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Sunrise Hostel" data-description="Located in East Jalgaon, affordable and clean.">
                <img src="hostels images/h (11)/F.jpg" alt="Hostel 11" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Sunrise Hostel</h3>
                    <p>Located in East Jalgaon,<br/><b>affordable and clean.</b></p>
                    <a href="sunrise.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 12 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Nexa Hostel" data-description="In Central Jalgaon, excellent services, and facilities.">
                <img src="hostels images/h (12)/F.jpg" alt="Hostel 12" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Nexa Hostel</h3>
                    <p>In Central Jalgaon,<br/><b>excellent services, and facilities.</b></p>
                    <a href="nexa.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 13 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Hare krishna Hostel" data-description="Located in West Jalgaon, student-friendly and secure.">
                <img src="hostels images/h (13)/F.jpg" alt="Hostel 13" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Hare Krishna Hostel</h3>
                    <p>Located in West Jalgaon,<br/><b>student-friendly and secure.</b></p>
                    <a href="hare.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 14 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Sumit Hostel" data-description="In North Jalgaon, comfortable and affordable.">
                <img src="hostels images/h (14)/F.jpg" alt="Hostel 14" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Sumit Hostel</h3>
                    <p>In North Jalgaon,<br/><b>comfortable and affordable.</b></p>
                    <a href="sumit.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 15 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Vista Hostel" data-description="Located in South Jalgaon, modern facilities and friendly staff.">
                <img src="hostels images/h (15)/F.jpg" alt="Hostel 15" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Vista Hostel</h3>
                    <p>Located in South Jalgaon,<br/><b>modern facilities and friendly staff.</b></p>
                    <a href="vista.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 16 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="Veer Hostel" data-description="Near City Center, well-furnished and secure.">
                <img src="hostels images/h (16)/F.jpg" alt="Hostel 16" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Veer Hostel</h3>
                    <p>Near City Center,<br/><b>well-furnished and secure.</b></p>
                    <a href="veer.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 17 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="koli Hostel" data-description="In Market Area, affordable and clean.">
                <img src="hostels images/h (17)/F.jpg" alt="Hostel 17" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Koli Hostel</h3>
                    <p>In Market Area,<br/><b>affordable and clean.</b></p>
                    <a href="koli.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 18 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="jadhav Hostel" data-description="Located near University, secure and modern.">
                <img src="hostels images/h (18)/F.jpg" alt="Hostel 18" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Jadhav Hostel</h3>
                    <p>Located near University,<br/><b>secure and modern.</b></p>
                    <a href="jadhav.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 19 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="stree Hostel" data-description="In Downtown, excellent amenities and services.">
                <img src="hostels images/h (19)/F.jpg" alt="Hostel 19" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Stree Hostel</h3>
                    <p>In Downtown,<br/><b>excellent amenities and services.</b></p>
                    <a href="stree.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
            <!-- Hostel 20 -->
            <div class="hostel-item bg-white p-4 rounded-lg shadow-lg" data-name="maharaj Hostel" data-description="Located in Old Town, affordable and friendly environment.">
                <img src="hostels images/h (20)/F.jpg" alt="Hostel 20" class="w-full h-48 object-cover rounded">
                <div class="hostel-info mt-4 text-center">
                    <h3 class="text-xl font-bold">Maharaj Hostel</h3>
                    <p>Located in Old Town,<br/><b>affordable and friendly environment.</b></p>
                    <a href="maharaj.php" class="btn-secondary mt-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">View More</a>
                </div>
            </div>
        </div>
    </section>
    <footer class="bg-blue-600 p-4 text-center text-white">
        <p>&copy; 2024 Hostel Finder. All rights reserved.</p>
        <p>Developed by Lokesh.D.Sapkale</p>
    </footer>

    <script src='script.js'></script>
    <script>
        // Search Functionality
        const searchInput = document.getElementById('search-input');
        const searchButton = document.getElementById('search-btn');
        const hostelItems = document.querySelectorAll('.hostel-item');

        function searchHostels() {
            const query = searchInput.value.toLowerCase();
            hostelItems.forEach(item => {
                const name = item.getAttribute('data-name').toLowerCase();
                const description = item.getAttribute('data-description').toLowerCase();
                if (name.includes(query) || description.includes(query)) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        }

        searchInput.addEventListener('input', searchHostels);
        searchButton.addEventListener('click', searchHostels);
    </script>

</body>

</html>
