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

<body class="bg-gray-100 text-gray-900">

<?php
    include('Header.html');
    include('connect.php');
?>
    <!-- Reviews Section -->
    <section class="py-10 px-6">
        <h2 class="text-2xl font-semibold mb-6 text-center">User Reviews</h2>

        <!-- Search Bar -->
        <div class="mb-8 flex justify-center">
            <input type="text" id="search-review" placeholder="Search reviews..."
                class="px-4 py-2 border rounded-l-md focus:outline-none focus:ring focus:ring-blue-300">
            <button onclick="searchReviews()" class="bg-blue-600 text-white px-4 py-2 rounded-r-md hover:bg-blue-700">Search</button>
        </div>

        <!-- Reviews List -->
        <div class="space-y-6" id="review-list">
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Amit Sharma">
                <h3 class="font-semibold text-lg">Amit Sharma</h3>
                <p>Hostel 1 - Great stay, very comfortable and clean!</p>
                <div class="rating text-yellow-500">Rating: ★★★★☆</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Neha Gupta">
                <h3 class="font-semibold text-lg">Neha Gupta</h3>
                <p>Hostel 2 - Decent place, friendly staff but could be cleaner.</p>
                <div class="rating text-yellow-500">Rating: ★★★☆☆</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Ravi Patel">
                <h3 class="font-semibold text-lg">Ravi Patel</h3>
                <p>Hostel 3 - Excellent location and amenities. Highly recommend!</p>
                <div class="rating text-yellow-500">Rating: ★★★★★</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Priya Singh">
                <h3 class="font-semibold text-lg">Priya Singh</h3>
                <p>Hostel 4 - Affordable and decent for a short stay.</p>
                <div class="rating text-yellow-500">Rating: ★★★☆☆</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Karan Mehta">
                <h3 class="font-semibold text-lg">Karan Mehta</h3>
                <p>Hostel 5 - Not the best experience. Needs improvement.</p>
                <div class="rating text-yellow-500">Rating: ★★☆☆☆</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Sunita Rao">
                <h3 class="font-semibold text-lg">Sunita Rao</h3>
                <p>Hostel 6 - Great value for money. Friendly staff.</p>
                <div class="rating text-yellow-500">Rating: ★★★★☆</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Anjali Verma">
                <h3 class="font-semibold text-lg">Anjali Verma</h3>
                <p>Hostel 7 - Very clean and well-maintained. Will visit again.</p>
                <div class="rating text-yellow-500">Rating: ★★★★★</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Rahul Deshmukh">
                <h3 class="font-semibold text-lg">Rahul Deshmukh</h3>
                <p>Hostel 8 - Convenient location but a bit noisy.</p>
                <div class="rating text-yellow-500">Rating: ★★★☆☆</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Pooja Iyer">
                <h3 class="font-semibold text-lg">Pooja Iyer</h3>
                <p>Hostel 9 - Lovely atmosphere and great service.</p>
                <div class="rating text-yellow-500">Rating: ★★★★☆</div>
            </div>
            <div class="review-item p-4 bg-white rounded-md shadow" data-name="Vikas Nair">
                <h3 class="font-semibold text-lg">Vikas Nair</h3>
                <p>Hostel 10 - Perfect for budget travelers. Very satisfied.</p>
                <div class="rating text-yellow-500">Rating: ★★★★☆</div>
            </div>
        </div>

        <!-- Add Review Form -->
        <div class="mt-10 p-6 bg-white rounded-md shadow">
            <h3 class="text-xl font-semibold mb-4">Add Your Review</h3>
            <form id="review-form" onsubmit="handleReviewSubmit(event)" class="space-y-4">
                <input type="text" id="reviewer-name" placeholder="Your Name" required
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
                <select id="review-hostel" class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
                    <option value="Hostel 1">Hostel 1</option>
                    <option value="Hostel 2">Hostel 2</option>
                    <option value="Hostel 3">Hostel 3</option>
                    <option value="Hostel 4">Hostel 4</option>
                    <option value="Hostel 5">Hostel 5</option>
                    <option value="Hostel 6">Hostel 6</option>
                    <option value="Hostel 7">Hostel 7</option>
                    <option value="Hostel 8">Hostel 8</option>
                    <option value="Hostel 9">Hostel 9</option>
                    <option value="Hostel 10">Hostel 10</option>
                </select>
                <textarea id="review-text" placeholder="Your Review" required
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300"></textarea>
                <label for="review-rating" class="block font-medium">Rating:</label>
                <select id="review-rating"
                    class="w-full px-4 py-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
                    <option value="5">★★★★★ (5 stars)</option>
                    <option value="4">★★★★☆ (4 stars)</option>
                    <option value="3">★★★☆☆ (3 stars)</option>
                    <option value="2">★★☆☆☆ (2 stars)</option>
                    <option value="1">★☆☆☆☆ (1 star)</option>
                </select>
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit</button>
            </form>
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

    <!-- JavaScript for Mobile Menu -->
  <script src="script.js"></script>
    <!-- JavaScript for Review Search -->
    <script>
        function searchReviews() {
            const searchValue = document.getElementById('search-review').value.toLowerCase();
            const reviewItems = document.querySelectorAll('.review-item');

            reviewItems.forEach(item => {
                const name = item.getAttribute('data-name').toLowerCase();
                if (name.includes(searchValue)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }
    </script>
    <!-- JavaScript for Review Submission -->
    <script>
        function handleReviewSubmit(event) {
            event.preventDefault();
            const name = document.getElementById('reviewer-name').value;
            const hostel = document.getElementById('review-hostel').value;
            const reviewText = document.getElementById('review-text').value;
            const rating = document.getElementById('review-rating').value;

            const reviewList = document.getElementById('review-list');
            const newReview = document.createElement('div');
            newReview.classList.add('review-item', 'p-4', 'bg-white', 'rounded-md', 'shadow');
            newReview.setAttribute('data-name', name);

            newReview.innerHTML = `
                <h3 class="font-semibold text-lg">${name}</h3>
                <p>${hostel} - ${reviewText}</p>
                <div class="rating text-yellow-500">Rating: ${'★'.repeat(rating)}${'☆'.repeat(5 - rating)}</div>
            `;

            reviewList.appendChild(newReview);

            document.getElementById('review-form').reset();
        }
    </script>
</body>

</html>
<?php
}
?>
