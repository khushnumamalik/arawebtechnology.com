<?php
require_once 'admin/include/db-config.php';
$title = "Top Web Hosting Solutions in India | Choose the Right Provider | Ara Web Technologies";
$meta_desc = "Struggling to choose the right hosting? We help businesses find secure, high-performance web hosting providers in India.";
$canonical = "https://arawebtechnologies.com/web-hosting.php";
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head.php"); ?>
    <link rel="stylesheet" href="assets/css/contact.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/service.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <style>
        ol li {
            list-style-type: disc;
            line-height: 26px;
        }

        @media (max-width: 568px) {
            .left-detail {
                order: -1;
                /* ya koi float/position */
            }
        }

        @media (max-width: 768px) {
            .right-service-link {
                width: 100% !important;
            }
        }
    </style>
</head>


<body>
    <header class="hero-container hero-container-about">
        <img src="assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        <?php include_once('include/nav_header.php'); ?>

        <div class="about-heading">
            <h1>Web Hosting Services</h1>
            <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                <a href="cloud-service.php" class="first-home">Cloud Service</a> /
                <a href="web-hosting.php" class="about-tag-a">Web Hosting Services</a>
            </div>

        </div>
    </header>



    <!-- Service detail Container -->
    <section class="detail-container">

        <div class="row ">
            <!-- Image -->
            <div class="col-lg-8 col-12 mb-3">
                <div class="detail-img">
                    <img src="assets/images/Ara Web Services/Web Hosting Services.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
                </div>
            </div>

            <!-- Form -->
            <div class="col-lg-4 col-12">
                <div class="contct-form-box" style="background: rgb(47,47,47); 
              padding: 20px; 
              border-radius: 10px;">

                    <form action="" id="formContact" method="POST">
                        <h2 style="color:white; margin-bottom:15px; text-align:center;">Contact Us</h2>

                        <div class="row">
                            <div class="col-sm-6 col-12 mb-3">
                                <input type="text" placeholder="Name*" name="name" class="form-control" required>
                            </div>
                            <div class="col-sm-6 col-12 mb-3">
                                <input type="text" placeholder="Email*" name="email" class="form-control" required>
                            </div>
                            <div class="col-sm-6 col-12 mb-3">
                                <input type="tel" placeholder="Phone or Whatsapp*" name="phone" class="form-control"
                                    pattern="[0-9]{10}" title="Enter 10 digit mobile number" required>
                            </div>
                            <div class="col-sm-6 col-12 mb-3">
                                <select class="form-select" name="service" required>
                                    <option selected disabled value="">Select Service Type</option>
                                    <option value="Digital marketing">Digital marketing</option>
                                    <option value="Web Development">Web Development</option>
                                    <option value="UI/UX Design">UI/UX Design</option>
                                    <option value="App Development">App Development</option>
                                    <option value="Branding">Branding</option>
                                    <option value="Cloud Service">Cloud Service</option>
                                </select>
                            </div>
                            <div class="col-sm-6 col-12 mb-3">
                                <select class="form-select" name="about" required>
                                    <option selected disabled value="">How did you hear about us</option>
                                    <option value="Instagram">Instagram</option>
                                    <option value="Facebook">Facebook</option>
                                    <option value="Friends">Friends</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                            <div class="col-sm-6 col-12 mb-3">
                                <input type="text" placeholder="Your Location*" name="location" class="form-control"
                                    required>
                            </div>
                            <div class="col-12 mb-3">
                                <textarea name="message" placeholder="Message*" rows="4" class="form-control"
                                    required></textarea>
                            </div>
                        </div>

                        <button type="submit" id="submit-contact-btn" name="formContact"
                            class="btn btn-primary w-100">Get Connected</button>
                    </form>
                </div>
            </div>

        </div>

        <div class="left-detail row" style="">
            <div class="col-lg-8 col-12">
                <h2>Web Hosting Services</h2>
            <h5>Reliable Hosting Solutions for Your Online Presence</h5>
            <p>At <b> Ara Web Technologies</b>,  , we offer robust web hosting services designed to provide your website with the speed, security, and reliability it needs to thrive online. Whether you’re launching a new website or looking to upgrade your current hosting solution, our hosting services cater to businesses of all sizes, ensuring your online presence is fast, secure, and scalable.
</p>
            <h3>Why Choose Ara Web Technologies for Web Hosting?</h3>
            <p>
            <ol>
                <li><b>Reliable Performance:</b> Our hosting solutions are built on high-performance servers to ensure your website loads quickly and runs smoothly.
</li>
                <li>
                    <b>24/7 Supports:</b>
                   Our dedicated support team is available around the clock to assist you with any hosting-related queries or technical issues.

                </li>
                <li>
                    <b>EScalability: </b>
                    As your business grows, our hosting solutions can easily scale to meet your increasing demands, ensuring your website remains accessible.

                </li>
                <li>
                    <b>Security Features: </b>
                    We implement robust security measures, including firewalls, malware scanning, and SSL certificates, to keep your website safe from threats.
                </li>
                <li>
                    <b>User-Friendly Control Panel: </b>
                   Our hosting plans come with an intuitive control panel that makes managing your website and hosting settings easy, even for beginners.

                </li>
               
            </ol>
            </p>
             <h3>Our Web Hosting Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Shared Hosting: </b>  Perfect for small to medium-sized websites, our shared hosting plans offer a cost-effective solution while ensuring reliable performance and uptime.

</li>
                    <li><b>VPS Hosting: </b>For businesses requiring more resources and control, our Virtual Private Server (VPS) hosting provides dedicated resources with enhanced performance and scalability.</li>
                    <li><b>Dedicated Hosting: </b>Get the ultimate performance and control with our dedicated hosting solutions, where you have an entire server dedicated to your website, ensuring maximum speed and security.

</li>
                    <li><b>Cloud Hosting: </b>Our cloud hosting services offer flexibility and scalability, allowing you to easily scale your resources as your business grows, while also ensuring high availability.</li>
                    <li><b>Managed WordPress Hosting:  </b>Tailored for WordPress users, our managed hosting solutions provide optimized performance, automatic updates, and enhanced security specifically for WordPress websites.
</li>
                </ol>
            </p>
            </div>

            <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
                <h3>Related Service</h3>
                <ul class="service-links">
                    <li><a href="google-workspace.php">
                            <img src="assets/images/right-arow.svg" alt="5">Google Workspace</a></li>
                    <!-- <li><a href="web-hosting.php"><img src="assets/images/right-arow.svg" alt="">Hosting</a></li> -->

                </ul>
            </div>
        </div>

    </section>

  


    <!-- Testimmonial section -->
     <?php include_once('component/testimonial.php') ?>
    
    <!-- FAQ section -->
      <section class="faq-container  background-image-bg">
    <div class="faq-left">
        <div>
            <small class="line-blog"></small>
            <span>FAQ</span>
        </div>
        <h2>Frequently Asked Questions</h2>
        <p>At Ara Web Technologies, we understand that you may have questions about our services and how we can help your business grow. Below are some of the most common questions we receive from our clients.
</p>
    </div>
    <div class="faq-right">
        <!-- Fetch FAQ from all cat with  1 Q each -->
        <div class="faq-list-box">
                        <div class="faq-quest">
                            <p> What types of hosting do you offer?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We offer shared hosting, VPS hosting, dedicated hosting, cloud hosting, and managed WordPress hosting to meet a variety of business needs.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How do I choose the right hosting plan for my website?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Consider your website's size, traffic, and specific requirements. Our team can help you assess your needs and recommend the best hosting solution.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>  Is my website secure with your hosting services?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we implement various security measures to protect your website, including firewalls, regular backups, and SSL certificates for secure connections.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> What kind of support do you provide for hosting customers?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We offer 24/7 customer support through multiple channels, including phone, email, and live chat, to assist with any hosting-related issues.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>  Can I upgrade my hosting plan later?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Absolutely! Our hosting plans are designed to be flexible, allowing you to easily upgrade or change your hosting plan as your business grows.
</p>
                    </div>    </div>
</section>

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
    const container = document.querySelector('.right-scroll-process');
    const content = document.querySelector('.scroll-container');
    const dots = document.querySelectorAll('.dot-detail');
    const boxHeight = 170; // Height of each box
    let currentIndex = 0;

    function updateDots() {
        dots.forEach((dot, index) => {
            if (index === currentIndex % dots.length) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }

    function scrollBox() {
        if (currentIndex === content.children.length) {
            // Disable smooth scrolling for reset
            container.style.scrollBehavior = "auto";
            container.scrollTop = 0; // Jump directly to the top (Box 1)
            currentIndex = 1; // Move to the next box
            container.style.scrollBehavior = "smooth"; // Re-enable smooth scrolling
        } else {
            // Smoothly scroll to the current box
            container.scrollTo({
                top: currentIndex * boxHeight,
                behavior: 'smooth',
            });
            currentIndex++;
        }
        updateDots();
        setTimeout(scrollBox, 2000);
    }
    scrollBox();
</script>

</html>