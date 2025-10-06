// Get all links inside the <ul>
const navLinks = document.querySelectorAll('.side-link');

// Function to set the active link based on the current URL
function setActiveLink() {
    const currentUrl = window.location.pathname; // Get the current path
    navLinks.forEach(link => {
        const linkHref = link.querySelector('a').getAttribute('href'); // Get the href of the link
        if (currentUrl.includes(linkHref)) {
            link.classList.add('active'); // Add 'active' class if the link matches the URL
        } else {
            link.classList.remove('active'); // Remove 'active' class otherwise
        }
    });
}

// Call the function on page load
setActiveLink();

// Add a click event listener to each link for immediate visual feedback
navLinks.forEach(link => {
    link.addEventListener('click', function () {
        navLinks.forEach(nav => nav.classList.remove('active')); // Remove 'active' from all links
        this.classList.add('active'); // Add 'active' class to the clicked link
    });
});

// toggle for read more messge
// Select all p elements with the class 'read-user-msg'
const readUserMsgs = document.querySelectorAll('.read-user-msg');

readUserMsgs.forEach(readUserMsg => {
    const message = readUserMsg.querySelector('.msg-content');
    const toggle = readUserMsg.querySelector('.toggle-read');

    // Show message and hide toggle-read on click
    toggle.addEventListener('click', function () {
        message.style.display = 'inline'; // Show the message
        toggle.classList.add('hidden'); // Hide toggle-read
    });

    // Hide message and show toggle-read on click
    message.addEventListener('click', function () {
        message.style.display = 'none'; // Hide the message
        toggle.classList.remove('hidden'); // Show toggle-read
    });
});

// blog drop-down
// document.addEventListener("DOMContentLoaded", function () {
//     const blogToggle = document.querySelector(".blog-toggle");
//     const blogDropdown = document.querySelector(".dropdown");

//     // Toggle Blog dropdown on click
//     blogToggle.addEventListener("click", function (e) {
//         e.preventDefault(); // Prevent default link behavior

//         // Toggle 'open' class to show/hide the dropdown
//         blogDropdown.classList.toggle("open");
//     });

// });
