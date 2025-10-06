
const reviews = [
  {
    reviewhead:`"Outstanding service and expertise!"`,
    text: "Ara Web Technologies delivered a stunning, user-friendly website that perfectly met our needs. Highly recommended!",
    name: "-Danial D",
    image: "assets/images/u1.png",
    stars: 4.5
  },
  {
    reviewhead:`"Seamless and reliable!"`,
    text: "The team created an innovative website and provided excellent support throughout the project. Great experience!",
    name: "-Smith T",
    image: "assets/images/u2.png",
    stars: 4
  },
  {
    reviewhead:`"Highly professional and efficient!"`,
    text: "Ara Web Technologies transformed our vision into a functional and beautiful website. Thank you for your dedication!",
    name: "-Priya M",
    image: "assets/images/u3.png",
    stars: 5
  }
];

let currentReview = 0;

// Load a review into the HTML
function loadReview(reviewIndex) {
  const review = reviews[reviewIndex];
  document.getElementById("reviewhead").textContent = review.reviewhead;
  document.getElementById("reviewText").textContent = review.text;
  document.getElementById("customerName").textContent = review.name;
  document.getElementById("customerImage").src = review.image;
  updateDots(reviewIndex);
}

// Show next review
function nextReview() {
  currentReview = (currentReview + 1) % reviews.length;
  loadReview(currentReview);
  // animateImage();
}

// Show previous review
function prevReview() {
  // console.log("testing");
  currentReview = (currentReview - 1 + reviews.length) % reviews.length;
  loadReview(currentReview);
  // animateImage();
}

// Animate the image change
function animateImage() {
  const image = document.getElementById("customerImage");
  image.style.transform = "translateY(-20px)";
  setTimeout(() => {
    image.style.transform = "translateY(0)";
  }, 300);
}

// Initialize dots for indicators
// function initDots() {
//   const dotContainer = document.getElementById("dotContainer");
//   dotContainer.innerHTML = ""; // Clear existing dots

//   reviews.forEach((_, index) => {
//     const dot = document.createElement("div");
//     dot.classList.add("dot");
//     if (index === currentReview) dot.classList.add("active"); // Set the initial active dot
//     dotContainer.appendChild(dot);
//   });
// }
function initDots() {
  const dotContainer = document.getElementById("dotContainer");
  dotContainer.innerHTML = ""; // Clear existing dots

  reviews.forEach((_, index) => {
    const dot = document.createElement("div");
    dot.classList.add("dot");
    if (index === currentReview) dot.classList.add("active"); // Set the initial active dot

    // Add click event listener to each dot
    dot.addEventListener("click", () => {
      currentReview = index; // Update currentReview to the clicked dot's index
      loadReview(currentReview); // Load the corresponding review
    });

    dotContainer.appendChild(dot);
  });
}

// Update active dot based on current review
function updateDots(index) {
  const dots = document.querySelectorAll(".dot");
  dots.forEach((dot, i) => {
    dot.classList.toggle("active", i === index);
  });
}

// Initialize the first review and dots
initDots();
loadReview(currentReview);

//--- auto scroll in mobile view3
function checkWindowSize() {
  if (window.innerWidth < 767 && !autoReviewInterval) {
    // Run nextReview function every 3 seconds
    autoReviewInterval = setInterval(nextReview, 3000);
  } else if (window.innerWidth >= 767 && autoReviewInterval) {
    // Clear the interval if window width is greater than or equal to 767px
    clearInterval(autoReviewInterval);
    autoReviewInterval = null;
  }
}

// Initialize the interval variable
let autoReviewInterval;

// Run checkWindowSize function on window resize
window.addEventListener('resize', checkWindowSize);

// Run checkWindowSize function on page load
checkWindowSize();

// Variables to track touch events
let touchStartX = 0;
let touchMoveX = 0;
let touchEndX = 0;

// Add event listeners for touch events
document.addEventListener('touchstart', (e) => {
  touchStartX = e.touches[0].clientX;
});

document.addEventListener('touchmove', (e) => {
  touchMoveX = e.touches[0].clientX;
});

document.addEventListener('touchend', (e) => {
  touchEndX = e.changedTouches[0].clientX;
  const swipeDistance = touchEndX - touchStartX;

  if (swipeDistance > 50) {
    // Swipe right
    prevReview();
  } else if (swipeDistance < -50) {
    // Swipe left
    nextReview();
  }
});

// End-----------------
document.addEventListener("DOMContentLoaded", function () {
  const firstAccordionButton = document.querySelector('.accordion-button');
  const firstAccordionContent = document.querySelector('.accordion-collapse');

  if (firstAccordionButton && firstAccordionContent) {
    firstAccordionButton.classList.remove('collapsed');
    firstAccordionButton.setAttribute('aria-expanded', 'true');
    firstAccordionContent.classList.add('show');
  }
});
document.addEventListener('DOMContentLoaded', function () {
  // Get all accordion button elements
  const accordionButtons = document.querySelectorAll('.accordion-button');

  // Loop through all accordion buttons
  accordionButtons.forEach(button => {
    button.addEventListener('click', function () {
      const targetCollapse = document.querySelector(this.getAttribute('data-bs-target'));

      // Toggle the collapse state
      // if (targetCollapse.classList.contains('show')) {
      //     targetCollapse.classList.remove('show');
      // } else {
      //     targetCollapse.classList.add('show');
      // }

      // Toggle the collapsed class on button
      // this.classList.toggle('collapsed');
    });
  });
});


// ----- -----Team member scrolling-----------------------------//
// const teamContainer = document.getElementById('team-scroll-container');
// let boxes = Array.from(document.querySelectorAll('.member-box'));
// let activeIndex = 0;

// // Clone the boxes to create an infinite loop effect
// function initializeInfiniteLoop() {
//   const totalClones = boxes.length; // Clone all boxes once
//   for (let i = 0; i < totalClones; i++) {
//     const clonedBox = boxes[i].cloneNode(true);
//     teamContainer.appendChild(clonedBox);
//   }
//   // Refresh the boxes array after cloning
//   boxes = Array.from(teamContainer.querySelectorAll('.member-box'));
// }

// function updateActiveBox() {
//   const boxWidth = teamContainer.clientWidth / 4;
//   boxes.forEach((box, index) => {
//     box.classList.toggle('active', index === activeIndex % (boxes.length / 2));
//   });
//   teamContainer.scrollTo({
//     left: activeIndex * boxWidth,
//     behavior: 'smooth'
//   });
// }

// function autoScroll() {
//   const boxWidth = teamContainer.clientWidth / 4;
//   activeIndex++;

//   // Reset scroll position when the active box exceeds the original set
//   if (activeIndex >= boxes.length / 2) {
//     activeIndex = activeIndex % (boxes.length / 2);
//     teamContainer.scrollTo({ left: 0, behavior: 'auto' });
//   }

//   updateActiveBox();
// }

// initializeInfiniteLoop();
// setInterval(autoScroll, 3500);

// updateActiveBox();

const teamContainer = document.getElementById('team-scroll-container');
let boxes = Array.from(document.querySelectorAll('.member-box'));
let activeIndex = 0;

// Clone the boxes to create an infinite loop effect
function initializeInfiniteLoop() {
  const totalClones = boxes.length; // Clone all boxes once
  for (let i = 0; i < totalClones; i++) {
    const clonedBox = boxes[i].cloneNode(true);
    teamContainer.appendChild(clonedBox);
  }
  // Refresh the boxes array after cloning
  boxes = Array.from(teamContainer.querySelectorAll('.member-box'));
}

// Determine the number of visible boxes based on screen width
function getVisibleBoxesCount() {
  if (window.innerWidth <= 480) return 1;
  if (window.innerWidth <= 768) return 2;
  if (window.innerWidth <= 1192) return 3;
  return 4;
}

function updateActiveBox() {
  const visibleBoxes = getVisibleBoxesCount();
  const boxWidth = teamContainer.clientWidth / visibleBoxes;

  boxes.forEach((box, index) => {
    box.classList.toggle('active', index === activeIndex % (boxes.length / 2));
  });

  teamContainer.scrollTo({
    left: activeIndex * boxWidth,
    behavior: 'smooth',
  });
}

function autoScroll() {
  const visibleBoxes = getVisibleBoxesCount();
  const boxWidth = teamContainer.clientWidth / visibleBoxes;
  activeIndex++;

  // Reset scroll position when the active box exceeds the original set
  if (activeIndex >= boxes.length / 2) {
    activeIndex = activeIndex % (boxes.length / 2);
    teamContainer.scrollTo({ left: 0, behavior: 'auto' });
  }

  updateActiveBox();
}

// Recalculate on resize
window.addEventListener('resize', () => {
  updateActiveBox();
});

initializeInfiniteLoop();
setInterval(autoScroll, 3500);
updateActiveBox();
