<?php
require_once 'admin/include/db-config.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Araweb | Services</title>
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon"> <!-- Favicon link -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/service.css">
    <link rel="stylesheet" href="assets/css/footer.css">
</head>


<body>
    <header class="hero-container hero-container-about">
        <img src="assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        <?php include_once('include/nav_header.php'); ?>

        <div class="about-heading">
            <h2>Services</h2>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="about-tag-a">Services</a>
            </div>
            
        </div>
    </header>


    <!-- Services container -->
    <section class="service-container">
        <div class="headings-service">
            <h1>Exceptional Services<span>Tailored </span>for Your Success</h1>
            <p>Dive into a realm of innovation and expertise, where creativity meets strategy and technology. From stunning designs to effective marketing strategies, we provide the tools you need to thrive in a competitive landscape.
</p>
        </div>
        <div class="our-services-type">
            <div class="seo-card" aria-labelledby="seo-title">
                <a href="./digital-marketing.php">
                <header class="seo-header">
                    <h2 id="seo-title">Digital Marketing</h2>
                    <img loading="lazy" src="assets/images/services/digital.png" alt="SEO service icon" class="seo-icon" />
                </header>
                <p class="seo-description">
                    We leverage innovative strategies to enhance your online presence and drive targeted traffic to your brand.
                </p>
                <a href="./digital-marketing.php" class="seo-link" role="button"
                    aria-label="Learn more about our SEO services" class="learn-more">
                    Learn More <i class="fa-solid fa-arrow-right"></i>
                </a>
                </a>
            </div>
            <div class="seo-card" aria-labelledby="seo-title">
                 <a href="./web-development.php">
                <header class="seo-header">
                    <h2 id="seo-title">Web Development</h2>
                    <img loading="lazy" src="assets/images/services/web.png" alt="SEO service icon" class="seo-icon" />
                </header>
                <p class="seo-description">
                  Our web development services focus on creating responsive, user-friendly websites tailored to your business needs.
                </p>
                <a href="./web-development.php" class="seo-link" role="button"
                    aria-label="Learn more about our SEO services" class="learn-more">
                    Learn More <i class="fa-solid fa-arrow-right"></i>
                </a>
                </a>
            </div>
            <div class="seo-card custom-width-12" aria-labelledby="seo-title">
                 <a href="./ui-ux-design.php">
                    <header class="seo-header">
                        <h2 id="seo-title">UI/UX Design</h2>
                        <img loading="lazy" src="assets/images/services/uiux (2).png" alt="SEO service icon" class="seo-icon" />
                    </header>
                    <p class="seo-description">
                        We prioritize user experience by designing intuitive interfaces that enhance interaction and satisfaction. 
              

                    </p>
                    <a href="./ui-ux-design.php" class="seo-link" role="button"
                        aria-label="Learn more about our SEO services" class="learn-more">
                        Learn More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </a>
            </div>
            <div class="seo-card custom-width-12" aria-labelledby="seo-title">
                 <a href="./app-development.php">
                <header class="seo-header">
                    <h2 id="seo-title">App Development</h2>
                    <img loading="lazy" src="assets/images/services/AppDev (2).png" alt="SEO service icon" class="seo-icon" />
                </header>
                <p class="seo-description">
                     Our app development services deliver high-quality, scalable applications for both iOS and Android platforms.
                </p>
                <a href="./app-development.php" class="seo-link" role="button"
                    aria-label="Learn more about our SEO services" class="learn-more">
                    Learn More <i class="fa-solid fa-arrow-right"></i>
                </a>
                </a>
            </div>
            <div class="seo-card custom-width-12" aria-labelledby="seo-title">
                   <a href="./branding.php">
                <header class="seo-header">
                    <h2 id="seo-title">Branding</h2>
                    <img loading="lazy" src="assets/images/services/branding (2).png" alt="SEO service icon" class="seo-icon" />
                </header>
                <p class="seo-description">
                 Create a unique identity with logos, strategies, and visuals that build trust and attract customers.
                </p>
                <a href="./branding.php" class="seo-link" role="button" aria-label="Learn more about our SEO services">
                    Learn More <i class="fa-solid fa-arrow-right" class="learn-more"></i>
                </a>
                </a>
            </div>
            <div class="seo-card custom-width-12" aria-labelledby="seo-title">
                 <a href="./cloud-service.php">
                <header class="seo-header">
                    <h2 id="seo-title">Cloud Service</h2>
                    <img loading="lazy" src="assets/images/services/cloud.png" alt="SEO service icon" class="seo-icon" />
                </header>
                <p class="seo-description">
                   Secure, scalable cloud solutions for storage, hosting, and collaboration to boost efficiency and accessibility.
                </p>
                <a href="./cloud-service.php" class="seo-link" role="button"
                    aria-label="Learn more about our SEO services" class="learn-more">
                    Learn More <i class="fa-solid fa-arrow-right"></i>
                </a>
                </a>
            </div>
        </div>
    </section>

    <!-- Creative ShowCase -->
    <section class="our-team-container">
        <div class="heading-teams">
            <h2>Let’s Dive into Our <span>Creative</span> Showcase</h2>
            <a class="member-btn-desk custom-btn" aria-label="Read more about our services">See More</a>
        </div>
        <p>A showcase of our most inspiring projects. Each one is a journey of innovation, passion, and bold creativity.
        </p>
        <!--<div class="d-flex justify-content-center">-->
        <!--    <a class="member-btn-mob custom-btn" aria-label="Read more about our services">See More</a>-->
        <!--</div>-->
        <!--<hr style="color:#707070;opacity:0.6;">-->
        <div class="creative-container">
            <div class="creative-box">
                <div class="creative-img"><img src="assets/images/creative1.webp" alt=""></div>
                <h2 class="creative-heading">Web Design For Your Business</h2>
                <div class="creative-body">Unveil a world of creativity, strategy, and technology as we offer a spectrum
                    of services tailored to elevate your brand's presence.</div>
            </div>
            <div class="creative-box">
                <div class="creative-img"><img src="assets/images/creative2.webp" alt=""></div>
                <h2 class="creative-heading">Build Your Product With Laravel</h2>
                <div class="creative-body">Unveil a world of creativity, strategy, and technology as we offer a spectrum
                    of services tailored to elevate your brand's presence.</div>
            </div>

        </div>

    </section>


    <!-- FAQ section -->
    <?php include_once('component/testimonial.php') ?>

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

</html>