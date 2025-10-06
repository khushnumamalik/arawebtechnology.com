// burger toggle
document.addEventListener('DOMContentLoaded', function () {
    const burgerMenu = document.querySelector('.burger-menu');
    const burgerIcons = document.querySelectorAll('.burger-icon');

    burgerMenu.addEventListener('click', function () {
        document.getElementById("mySidenav").style.width = "300px";
        // burgerIcons.forEach(function (icon) {
        //     icon.style.backgroundColor = "#FFA800";
        // });
    });
    document.querySelector('.closebtn').addEventListener('click', () => {
        document.getElementById("mySidenav").style.width = "0";
        // burgerIcons.forEach(function (icon) {
        //     icon.style.backgroundColor = "#FFF";
        // });
    });
    document.querySelector('.get-cta-btn').addEventListener('click', () => {
        console.log("99");
        document.getElementById("mySidenav").style.width = "0";
        // burgerIcons.forEach(function (icon) {
        //     icon.style.backgroundColor = "#f2eeee";
        // });
    });
});

// document.addEventListener('DOMContentLoaded', function () {
//     const faqQuest = document.querySelectorAll('.faq-quest');
//     faqQuest[0].style.backgroundColor = "#E7C8FF";
//     faqQuest[0].nextElementSibling.style.display = "block";

//     faqQuest.forEach(function (element) {
//         element.addEventListener('click', () => {
//             // Get the next sibling element (the body of the accordion)
//             const body = element.nextElementSibling;

//             // / Close all other bodies
//             faqQuest.forEach(function (otherElement) {
//                 const otherBody = otherElement.nextElementSibling;
//                 if (otherBody !== body) {
//                     otherBody.style.display = "none"; // Hide the body
//                     otherElement.style.backgroundColor = "";
//                     otherElement.querySelector('img').src = "assets/images/down-arow.svg"; // Change arrow to up
//                 }
//             });

//             // Toggle the display property of the clicked body
//             if (body.style.display === "none" || body.style.display === "") {
//                 body.style.display = "block"; // Show the body
//                 element.style.backgroundColor = "#E7C8FF";
//                 element.querySelector('img').src = "assets/images/up-arow.svg"; // Change arrow to down
//             } else {
//                 body.style.display = "none"; // Hide the body
//                 element.style.backgroundColor = "";
//                 element.querySelector('img').src = "assets/images/down-arow.svg"; // Change arrow to up
//             }
//         });
//     });
// });

document.addEventListener('DOMContentLoaded', function () {
    const faqQuest = document.querySelectorAll('.faq-quest');
    faqQuest[0].style.backgroundColor = "#E7C8FF";
    faqQuest[0].style.borderTopLeftRadius = "8px";
    faqQuest[0].style.borderTopRightRadius = "8px";
    faqQuest[0].nextElementSibling.style.display = "block";
    faqQuest[0].nextElementSibling.style.borderBottomLeftRadius = "8px";
    faqQuest[0].nextElementSibling.style.borderBottomRightRadius = "8px";

    faqQuest.forEach(function (element) {
        element.addEventListener('click', () => {
            const body = element.nextElementSibling;

            // Close all other bodies
            faqQuest.forEach(function (otherElement) {
                const otherBody = otherElement.nextElementSibling;
                if (otherBody !== body) {
                    otherBody.style.display = "none"; // Hide the body
                    otherElement.style.backgroundColor = "";
                    otherElement.style.borderTopLeftRadius = "8px";
                    otherElement.style.borderTopRightRadius = "8px";
                    otherBody.style.borderBottomLeftRadius = "0";
                    otherBody.style.borderBottomRightRadius = "0";
                    otherElement.querySelector('img').src = "assets/images/down-arow.svg"; // Change arrow to down
                }
            });

            // Toggle the display property of the clicked body
            if (body.style.display === "none" || body.style.display === "") {
                body.style.display = "block"; // Show the body
                element.style.backgroundColor = "#E7C8FF";
                element.style.borderTopLeftRadius = "8px";
                element.style.borderTopRightRadius = "8px";
                body.style.borderBottomLeftRadius = "8px";
                body.style.borderBottomRightRadius = "8px";
                element.querySelector('img').src = "assets/images/up-arow.svg"; // Change arrow to up
            } else {
                body.style.display = "none"; // Hide the body
                element.style.backgroundColor = "";
                element.style.borderTopLeftRadius = "8px";
                element.style.borderTopRightRadius = "8px";
                body.style.borderBottomLeftRadius = "0";
                body.style.borderBottomRightRadius = "0";
                element.querySelector('img').src = "assets/images/down-arow.svg"; // Change arrow to down
            }
        });
    });
});


document.addEventListener('DOMContentLoaded', function () {
    // Service dropdown in mobile view 
    const caretIcon = document.querySelector('.caret-icon'); // Select the caret icon
    const dropdown = document.querySelector('.service-dropdown');
    let rotated = false;
    caretIcon.addEventListener('click', function (event) {
        dropdown.classList.toggle('show');
        if (dropdown.classList.contains('show')) {
            caretIcon.style.transform = "rotate(90deg)";
            rotated = true;

        } else {
            caretIcon.style.transform = "rotate(0deg)";
            rotated = false;
        }
    });



});
// Select all sub-caret icons
document.addEventListener('DOMContentLoaded', function () {
    const caretIcons = document.querySelectorAll('.sub-caret-icon');

    // Loop through all caret icons and attach event listeners
    caretIcons.forEach((icon) => {
        icon.addEventListener('click', function () {
            // Find the adjacent dropdown (next sibling)
            const dropdown = icon.nextElementSibling;

            // Close all other dropdowns
            document.querySelectorAll('.sub-service-dropdown').forEach((otherDropdown) => {
                if (otherDropdown !== dropdown) {
                    otherDropdown.classList.remove('show');
                    otherDropdown.previousElementSibling.style.transform = "rotate(0deg)";
                }
            });

            // Toggle the 'show' class for the clicked dropdown
            if (dropdown && dropdown.classList.contains('sub-service-dropdown')) {
                dropdown.classList.toggle('show');

                // Rotate the caret icon based on the dropdown visibility
                const isDropdownVisible = dropdown.classList.contains('show');
                icon.style.transform = isDropdownVisible ? "rotate(90deg)" : "rotate(0deg)";
            }
        });
    });
});



//desktop sub dropdwon hover function code
const dropdowns = document.querySelectorAll('.service-dropdown .sub-service-dropdown');
const links = document.querySelectorAll('.service-dropdown > a');
const serviceDropdown = document.querySelector('.service-dropdown');

const hideAllDropdowns = () => {
    dropdowns.forEach(dropdown => (dropdown.style.display = 'none'));
};

// Add hover event to all links
links.forEach(link => {
    link.addEventListener('mouseenter', (e) => {
        // Hide all dropdowns
        hideAllDropdowns();

        // Get the corresponding dropdown for the hovered link
        const targetId = e.target.getAttribute('id').replace('-a', '-dropdown');
        const targetDropdown = document.querySelector(`#${targetId}`);

        // Show the corresponding dropdown
        if (targetDropdown) {
            targetDropdown.style.display = 'block';
        }
    });
});
serviceDropdown.addEventListener('mouseleave', () => {
    hideAllDropdowns();
});



// make nav active links
const navLinks = document.querySelectorAll('.nav-border > a');

const currentUrl = window.location.href;

navLinks.forEach(link => {
  if (link.href === currentUrl) {
    link.parentElement.classList.add('active');
    link.classList.add('active');             
  }
});
