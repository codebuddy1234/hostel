// document.addEventListener('DOMContentLoaded', function() {
//     document.querySelector('.search-bar button').addEventListener('click', function() {
//         let searchQuery = document.querySelector('.search-bar input').value.toLowerCase();
//         let hostels = document.querySelectorAll('.hostel-item');

//         hostels.forEach(hostel => {
//             let hostelLocation = hostel.querySelector('p').textContent.toLowerCase();
//             if (hostelLocation.includes(searchQuery)) {
//                 hostel.style.display = 'block';
//             } else {
//                 hostel.style.display = 'none';
//             }
//         });
//     });
// });

// let slideIndex = 0;
// showSlides();

// function showSlides() {
//     let i;
//     let slides = document.getElementsByClassName("mySlides");
//     let dots = document.getElementsByClassName("dot");
//     for (i = 0; i < slides.length; i++) {
//         slides[i].style.display = "none";  
//     }
//     slideIndex++;
//     if (slideIndex > slides.length) {slideIndex = 1}    
//     for (i = 0; i < dots.length; i++) {
//         dots[i].className = dots[i].className.replace(" active", "");
//     }
//     slides[slideIndex-1].style.display = "block";  
//     dots[slideIndex-1].className += " active";
//     setTimeout(showSlides, 4000); // Change image every 4 seconds
// }

// /* Function to filter hostels based on search input
// function searchHostels() {
//     const input = document.getElementById('search-input').value.toLowerCase();
//     console.log('Search input:', input); // Debugging line
//     const hostelItems = document.getElementsByClassName('hostel-item');
//     console.log('Total hostels:', hostelItems.length); // Debugging line

//     for (let i = 0; i < hostelItems.length; i++) {
//         const hostelInfo = hostelItems[i].getElementsByClassName('hostel-info')[0];
//         const hostelName = hostelInfo.getElementsByTagName('h3')[0].innerText.toLowerCase();
//         const hostelDesc = hostelInfo.getElementsByTagName('p')[0].innerText.toLowerCase();

//         console.log(`Hostel ${i + 1}: ${hostelName} - ${hostelDesc}`); // Debugging line

//         if (hostelName.includes(input) || hostelDesc.includes(input)) {
//             hostelItems[i].style.display = 'block';
//         } else {
//             hostelItems[i].style.display = 'none';
//         }
//     }
// }*/






// //for profile.html file

// document.addEventListener('DOMContentLoaded', () => {
//     loadBookingHistory();
// });

// function updateUserInfo() {
//     // Get updated user information
//     const email = document.getElementById('email').value;
//     const phone = document.getElementById('phone').value;

//     // Perform validation if necessary
//     if (!email || !phone) {
//         alert('Please fill out all fields.');
//         return;
//     }

//     // Update user information (this is a placeholder, replace with actual update logic)
//     alert('Your information has been updated successfully.');
// }

// function changePassword() {
//     // Get password fields
//     const currentPassword = document.getElementById('current-password').value;
//     const newPassword = document.getElementById('new-password').value;
//     const confirmPassword = document.getElementById('confirm-password').value;

//     // Perform validation
//     if (!currentPassword || !newPassword || !confirmPassword) {
//         alert('Please fill out all fields.');
//         return;
//     }

//     if (newPassword !== confirmPassword) {
//         alert('New password and confirmation do not match.');
//         return;
//     }

//     // Change password (this is a placeholder, replace with actual change logic)
//     alert('Your password has been changed successfully.');
// }

// function loadBookingHistory() {
//     // Simulate fetching booking data from the bookings page (replace with actual data fetching logic)
//     const bookingHistory = [
//         { hostel: 'Hostel 1', date: '2024-07-01', status: 'Confirmed' },
//         { hostel: 'Hostel 2', date: '2024-06-15', status: 'Cancelled' },
//         { hostel: 'Hostel 3', date: '2024-05-20', status: 'Completed' },
//         { hostel: 'Hostel 4', date: '2024-04-22', status: 'Confirmed' },
//         { hostel: 'Hostel 5', date: '2024-03-18', status: 'Completed' },
//         { hostel: 'Hostel 6', date: '2024-02-14', status: 'Confirmed' },
//         { hostel: 'Hostel 7', date: '2024-01-10', status: 'Completed' },
//         { hostel: 'Hostel 8', date: '2023-12-01', status: 'Cancelled' },
//         { hostel: 'Hostel 9', date: '2023-11-11', status: 'Completed' },
//         { hostel: 'Hostel 10', date: '2023-10-20', status: 'Confirmed' }
//     ];

//     const bookingHistoryList = document.getElementById('booking-history-list');

//     bookingHistory.forEach(booking => {
//         const listItem = document.createElement('li');
//         listItem.textContent = `${booking.hostel} - ${booking.date} - ${booking.status}`;
//         bookingHistoryList.appendChild(listItem);
//     });
// }

// //for bookingform.php 


// /*document.addEventListener('DOMContentLoaded', () => {
//     const bookingDetails = document.getElementById('booking-details');
//     const latestBooking = JSON.parse(localStorage.getItem('latestBooking'));

//     if (latestBooking) {
//         const { hostel, checkIn, checkOut, guests, paymentMethod, amount } = latestBooking;
//         bookingDetails.innerHTML = `
//             <p><strong>Hostel:</strong> ${hostel}</p>
//             <p><strong>Check-in Date:</strong> ${checkIn}</p>
//             <p><strong>Check-out Date:</strong> ${checkOut}</p>
//             <p><strong>Number of Guests:</strong> ${guests}</p>
//             <p><strong>Payment Method:</strong> ${paymentMethod}</p>
//             <p><strong>Amount:</strong> ${amount}</p>
//             <p><strong>Note:</strong> Your booking is 100% refundable if you do not like the hostel.</p>
//         `;
        
//         // Clear the stored booking data
//         localStorage.removeItem('latestBooking');
//     } else {
//         bookingDetails.innerHTML = '<p>No recent bookings found.</p>';
//     }
// });*/
 