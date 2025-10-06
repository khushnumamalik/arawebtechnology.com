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


<section class="ceo-section">
        <div class="content">
            <h2>Meet the Founder</h2>
            <div class="info-box">
    <p>
        I am truly honored to share our journey with you. When I founded this company in 2017 with a small yet determined setup, I had a vision—to create something meaningful, impactful, and built on strong values. The road was not always easy, but with passion, perseverance, and the right team by my side, we turned challenges into opportunities and dreams into reality.
    </p>
    <p>
        Today, as we proudly mark our presence in the UAE and Australia, I look back with immense gratitude at how far we have come. This journey has been fueled by unwavering dedication, continuous innovation, and, most importantly, the trust of our clients, partners, and stakeholders. Every milestone we celebrate is a reflection of the hard work, resilience, and commitment of our incredible team.
    </p>
    <p>
        Our success is not just measured by the markets we expand into or the projects we complete, but by the relationships we build, the communities we support, and the lives we positively impact. We remain committed to fostering a culture of excellence, collaboration, and ethical business practices that drive sustainable growth for all.
    </p>
    <p>
        As we move forward, our focus remains on embracing emerging technologies, enhancing customer experiences, and continuously evolving to meet the ever-changing demands of our industry. The future holds endless possibilities, and I am excited for what lies ahead as we continue to push boundaries, challenge norms, and set new benchmarks.
    </p>
</div>

            <div class="values">
                <div class="value">
                    <i class="fa-solid fa-users"></i>
                    <p>Leadership</p>
                </div>
                <div class="value">
                    <i class="fa-solid fa-handshake"></i>
                    <p>Responsibility</p>
                </div>
                <div class="value">
                    <i class="fa-solid fa-chart-line"></i>
                    <p>Traction</p>
                </div>
                <div class="value">
                    <i class="fa-solid fa-star"></i>
                    <p>Expertise</p>
                </div>
            </div>
        </div>
        
        <div class="ceo-image">
            <img src="assets/images/director.jpg" alt="CEO">
            <div class="name-strip">
                <h3>Saifullah Khan (Founder)</h3>
            </div>
        </div>
    </section>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const startYear = 2016; 
            const currentYear = new Date().getFullYear();
            document.getElementById("years").textContent = currentYear - startYear;
        });
    </script>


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