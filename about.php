<?php
require_once 'admin/include/db-config.php';
$title = "About Ara Web Technologies - Best Digital Marketing Agency";
$meta_desc = "Ara Web Technologies is recognized as one of the best digital marketing agencies. Elevate your brand, boost visibility, and achieve online success.";
$canonical = "https://arawebtechnologies.com/about.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head.php");?>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/about.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <style>
       
    </style>
</head>
<body>
    <header class="hero-container hero-container-about">
        <img src="assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        <?php include_once('include/nav_header.php'); ?>

        <div class="about-heading">
            <h1>About us</h1>
            <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="about.php" class="about-tag-a">About Us</a>
            </div>
        </div>
    </header>


    <!-- About Us container -->
    <section class="about-us-container">
        <div class="about-left">
            <img src="assets/images/aboutus.webp" alt="" loading="lazy">
            <div class="about-expert-box">
                <h4>Our Expertise</h4>
                <ul>
                    <li>Search Engine Optimization</li>
                    <li>PPC Advertising</li>
                    <li>Social Media Marketing</li>
                    <li>Content Marketing</li>
                    <li>Email Marketing</li>
                    <li>UI/UX Designing</li>
                    <li>Android & IOS Development</li>
                </ul>
            </div>
        </div>
        <div class="about-right">
            <span>About Us</span>
            <h2>Redefining What’s Possible in Digital</h2>
            <p>Leading from the front means knowing when to take charge and when to step back. It’s about setting an example and inspiring your team to excel.</p>
            <div class="about-right-inner">
                <div class="increase-heading-div">
                    <h3>Increase</h3>
                    <h2>83%</h2>
                    <h3>Website Views</h3>
                </div>
                <p>We’ve achieved an outstanding 83% increase in website views, reflecting significant growth!</p>
            </div>
        </div>
    </section>

    <!-- Our mission section -->
    <section class="mission-container">
        <div class="row-mission">
            <div class="mission-box">
                <img src="assets/images/vision-icon.svg" alt="">
                <div class="mission-headings">
                    <h3>Our Vision</h3>
                    <span></span>
                </div>
                <p>To be a leader in our field, driving innovation and creating impactful solutions that empower individuals and businesses to achieve their fullest potential.</p>
            </div>
            <div class="mission-box">
                <img src="assets/images/mission-icon.svg" alt="">
                <div class="mission-headings">
                    <h3>Our Mission</h3>
                    <span></span>
                </div>
                <p>To deliver exceptional value through quality services, fostering growth, and building lasting relationships with our clients. We aim to inspire, 
                educate, and enable our community to thrive in a dynamic environment.</p>
            </div>
            
        </div>
        <div class="row-philospy">
            <div class="mission-box philosophy-box">
                <img src="assets/images/vision-icon.svg" alt="">
                <div class="mission-headings">
                    <h3>Our Philosophy</h3>
                    <span></span>
                </div>
                <p>We believe in integrity, collaboration, and excellence. Our approach is rooted in understanding the unique needs of every stakeholder,
                ensuring sustainable growth and positive change through innovative and ethical practices.
</p>
            </div>
            <!-- <div class="yt-video"></div> -->
        </div>
    </section>


    <!-- Experience Fuel -->
    <section class="stats-container" aria-label="Company Statistics">
        <div class="content-wrapper-about">
            <h2 class="main-heading">
                <span class="heading-text-black">Experiences Fueled by</span>
                <br>
                <span class="heading-text-pink">Passion</span>
                <span class="heading-text-black">and</span>
                <span class="heading-text-pink">Expertise</span>
            </h2>

            <p class="subheading">
                At our core, we're more than just a creative agency – we're a dynamic team of
                <br>
                storytellers, strategists, and tech enthusiasts.
            </p>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-number" aria-label="25 Years of Experience" id="year-count">0</span>
                        <span class="stat-label">Years of Experience</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-number" aria-label="250 Plus Projects Completed" id="project-count">0</span>
                        <span class="stat-label">Projects Completed</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-number" aria-label="100 Happy Clients" id="client-count">0</span>
                        <span class="stat-label">Happy Clients</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-content">
                        <span class="stat-number" aria-label="35 Awards Won" id="award-count">0</span>
                        <span class="stat-label">Country Served</span>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- Our services -->
    <?php include_once('component/our-service.php') ?>

    <!-- how it work-section -->
    <?php include_once('component/how-work.php') ?>

    <!-- Why choose us -->
    <?php include_once('component/why-choose.php') ?>

    <!-- Feature portfolio -->
    <?php 
    // include_once('component/portfolio.php')
    ?>

    <!-- Testimonial secton -->
    <?php 
    include_once('component/testimonial.php') 
    ?>

    <!-- Our team -->
    <?php
    // include_once('component/our_team.php') 
    ?>

    <!-- FAQ section -->
    <?php include_once('component/faq.php') ?>

    <!-- Latest blog -->
    <?php include_once('component/blog_sect.php') ?>

    <!-- Footer -->
    <?php include_once('include/footer.php') ?>




</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/common.js"></script>
<script>
//     document.addEventListener("DOMContentLoaded", function () {
//   const counters = [
//     { id: "year-count", target: 8, increment: 1, duration: 3000 },
//     { id: "project-count", target: 258, increment: 1, duration: 3000 },
//     { id: "client-count", target: 200, increment: 1, duration: 3000 },
//     { id: "award-count", target: 5, increment: 1, duration: 3000 },
//   ];

//   counters.forEach(counter => {
//     let currentValue = 0;
//     const { id, target, increment, duration } = counter;
//     const intervalTime = Math.round(duration / (target / increment));

//     const interval = setInterval(() => {
//       currentValue += increment;
//       if (currentValue >= target) {
//         currentValue = target;
//         clearInterval(interval);
//       }
//       document.getElementById(id).textContent = currentValue.toLocaleString();
//     }, intervalTime);
     
//   });
// });
document.addEventListener("DOMContentLoaded", function () {
  const counters = [
    { id: "year-count", target: 8, increment: 1, duration: 3000 },
    { id: "project-count", target: 258, increment: 1, duration: 3000 },
    { id: "client-count", target: 200, increment: 1, duration: 3000 },
    { id: "award-count", target: 5, increment: 1, duration: 3000 },
  ];

  const animateCounter = (counter) => {
    let currentValue = 0;
    const { id, target, increment, duration } = counter;
    const intervalTime = Math.round(duration / (target / increment));

    const interval = setInterval(() => {
      currentValue += increment;
      if (currentValue >= target) {
        currentValue = target;
        clearInterval(interval);
      }
      document.getElementById(id).textContent = currentValue.toLocaleString();
    }, intervalTime);
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const counter = counters.find(c => c.id === entry.target.id);
        if (counter) {
          animateCounter(counter);
          observer.unobserve(entry.target); // Stop observing once animation is done
        }
      }
    });
  }, { threshold: 0.5 }); // Trigger when 50% of the element is visible

  counters.forEach(counter => {
    const element = document.getElementById(counter.id);
    if (element) {
      observer.observe(element);
    }
  });
});


</script>
</html>