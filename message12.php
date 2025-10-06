<?php
require_once 'admin/include/db-config.php';
$title = "Founder at  Ara Web Technologies - A Digital Brand";
$meta_desc = "Ara Web Technologies is recognized as one of the best digital marketing agencies. Elevate your brand, boost visibility, and achieve online success.";
$canonical = "https://arawebtechnologies.com/message.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head.php"); ?>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/about.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/director.css">
    <style>

    </style>
</head>

<body>
    <header class="hero-container hero-container-about">
        <img src="assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        <?php include_once('include/nav_header.php'); ?>

        <div class="about-heading">
            <h1>Founder's Message</h1>
            <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="about.php" class="about-tag-a">Saifullah Khan</a>
            </div>
        </div>
    </header>

    <section class="founder-section">
        <div class="container">
            <div class="image-container">
                <img src="assets/images/ceo.jpg" alt="Founder Image">
            </div>
            <div class="content">
                <h2>Meet the Founder</h2>
                <p>It is with great joy and gratitude that I welcome you to ARA Web Technologies. When I embarked on this journey in 2017, my vision was clear—to build a company that not only delivers cutting-edge digital solutions but also creates lasting value for businesses worldwide. What started as a small yet determined endeavor has now evolved into a dynamic force, empowering brands across the UAE, Australia, and beyond.
                </p>
                <p>
                    At ARA Web Technologies, we believe in the power of innovation, creativity, and collaboration. Every website we design, every line of code we write, and every strategy we develop is driven by our passion to help businesses thrive in the ever-evolving digital landscape. Our commitment to excellence, integrity, and client success has been the foundation of our growth.
                </p>
            </div>
        </div>
        <p><b>
         As we continue to grow and embrace new challenges, our mission remains the same—to transform ideas into reality and to build digital experiences that inspire and elevate businesses. <br>Thank you for being a part of our story. The best is yet to come!</b>
        </p>
    </section>


    <!-- Footer -->
    <?php include_once('include/footer.php') ?>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/common.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const counters = [{
                id: "year-count",
                target: 8,
                increment: 1,
                duration: 3000
            },
            {
                id: "project-count",
                target: 258,
                increment: 1,
                duration: 3000
            },
            {
                id: "client-count",
                target: 200,
                increment: 1,
                duration: 3000
            },
            {
                id: "award-count",
                target: 5,
                increment: 1,
                duration: 3000
            },
        ];

        const animateCounter = (counter) => {
            let currentValue = 0;
            const {
                id,
                target,
                increment,
                duration
            } = counter;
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
        }, {
            threshold: 0.5
        }); // Trigger when 50% of the element is visible

        counters.forEach(counter => {
            const element = document.getElementById(counter.id);
            if (element) {
                observer.observe(element);
            }
        });
    });
</script>

</html>