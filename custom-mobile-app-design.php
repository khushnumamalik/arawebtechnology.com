<?php
require_once 'admin/include/db-config.php';
$title = "Mobile UI/UX Design Agency | User-Centric App Design Services";
$meta_desc = "Ara Web Technologies, the best mobile UI/UX Design Agency offers User-Centric App Design Services in Delhi, India";
$canonical = "https://arawebtechnologies.com/custom-mobile-app-design.php";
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
            <h1>Custom Mobile App Design Services</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="ui-ux-design.php" class="first-home">UI/UX Design</a> /
                <a href="custom-mobile-app-design.php" class="about-tag-a">Custom Mobile App Design Services</a>
            </div>
           
        </div>
    </header>


    <!-- Service detail Container -->
    <section class="detail-container">

        <div class="row ">
            <!-- Image -->
            <div class="col-lg-8 col-12 mb-3">
                <div class="detail-img">
                    <img src="assets/images/Ara Web Services/ustom Mobile App Design Services.webp" style="border-radius: 10px" alt="img"class="img-fluid w-100">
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
            <h2>Custom Mobile App Design Services</h2>
            <h5>Innovative Designs for Exceptional User Experiences</h5>
            <p>At <b> Ara Web Technologies</b>, we specialize in creating custom mobile app designs that provide engaging and intuitive user experiences. Our team of expert designers is dedicated to transforming your ideas into visually appealing and functional mobile applications tailored to meet your specific business needs.
</p>
            <h3>Why Choose Ara Web Technologies for Mobile App Design?</h3>
            <p>
            <ol>
                <li>Expertise in designing user-friendly mobile applications that prioritize user experience.</li>
                <li>Collaborative approach that keeps you involved in the design process for optimal outcomes.</li>
                <li>Commitment to delivering high-quality, visually appealing designs that reflect your brand identity.</li>
                <li>Experience in designing for both iOS and Android platforms to reach a broader audience.</li>
                <li>Ongoing support and maintenance to keep your app updated and relevant in a fast-paced market.</li>
       
               
            </ol>
            </p>
            <h3>Our Mobile App Design Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>User-Centric Design:</b> 
                  Focus on user experience (UX) to create apps that are easy to navigate, ensuring a seamless interaction for users.
</li>
                    <li>
                        <b>UI Design: </b>
                         Develop visually stunning user interfaces (UI) that align with your brand identity and enhance usability.
                    </li>
                    <li>
                        <b>Prototyping: </b>
                       Create interactive prototypes to visualize the app’s functionality and flow, allowing for early feedback and adjustments.
                    </li>
                    <li>
                        <b>Cross-Platform Design: </b>
                     Design apps that perform consistently across multiple platforms, including iOS and Android, to reach a wider audience.
                    </li>
                    <li>
                        <b>Brand Integration: </b>
                         Ensure your app reflects your brand identity through cohesive design elements, colors, and typography.
                    </li>
                    <li>
                        <b>Usability Testing: </b>
                     Conduct usability testing to gather feedback and refine the design for optimal user experience before launch.

                    </li>
                    <li>
                        <b>Ongoing Support: </b>
                        Provide updates and enhancements to keep your app aligned with user needs and industry trends.
                    </li>
                    
                </ol>
            </p>

            </div>

            <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
                <h3>Related Service</h3>
                <ul class="service-links">
                       <li><a href="custom-web-design.php">
                        <img src="assets/images/right-arow.svg" alt="5">Web Design</a></li>
                <!-- <li><a href="custome-mobile-app-design.php"><img src="assets/images/right-arow.svg" alt="">Mobile App design</a></li> -->

                </ul>
            </div>
        </div>

    </section>

  
    <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Work Process</h2>
            <p>We believe that effective Mobile App Design is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <img src=" assets/images/AraWeb Services Innr Images/95.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/96.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/97.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/98.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/99.webp" alt="e">
                <img src="assets/images/AraWeb Services Innr Images/100.webp" alt="f">
            </div>
        </div>
        <div class="middle-indicator">
            <div class="dots-detail">
                <span class="dot-detail active"></span>
                <span class="dot-detail"></span>
                <span class="dot-detail"></span>
                <span class="dot-detail"></span>
                <span class="dot-detail"></span>
                <span class="dot-detail"></span>
                <span class="dot-detail"></span>
           
            </div>
        </div>
        <div class="right-scroll-process">
            <div class="scroll-container">
                <div class="process-box">
                    <h4>1. Discovery</h4>
                    <p> Understand your business goals, target audience, and app functionality to guide the design process.

                </div>
                <div class="process-box">
                    <h4>2. Research</h4>
                    <p>Analyze competitors and market trends to inform design choices and ensure a competitive edge.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Wireframing</h4>
                    <p> Create wireframes to outline the app’s structure and navigation, ensuring a logical flow for users.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Visual Design</h4>
                    <p>Develop high-fidelity designs that incorporate your branding and design principles, creating a visually appealing app.

                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Prototyping</h4>
                    <p> Build interactive prototypes to simulate user interactions and gather feedback for improvements.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Final Design Handoff</h4>
                    <p> Prepare design specifications and assets for developers to ensure accurate implementation.
                    </p>
                </div>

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
                            <p>  What is mobile app design?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Mobile app design involves creating the visual and functional aspects of a
                        mobile application, focusing on user experience and interface design.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Why is user experience (UX) important in mobile app design?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">A great UX ensures that users can easily navigate and interact with the app, leading to higher satisfaction and retention rates.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Can you design apps for both iOS and Android?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we specialize in designing mobile apps for both iOS and Android platforms, ensuring a consistent experience across devices.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How long does it take to design a mobile app?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">The timeline for mobile app design varies depending on the project complexity, but we provide an estimated timeline during the initial consultation.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Will you provide ongoing support for my mobile app?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Absolutely! We offer ongoing support and maintenance to keep your app updated and aligned with user needs and technological advancements.</p>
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
    const images = document.querySelectorAll('.pslider img');
    const boxHeight = 170;
    let currentIndex = 0;

    function updateDots() {
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex % dots.length);
        });
    }

    function updateImages() {
        images.forEach((img, index) => {
            img.classList.toggle('active', index === currentIndex % images.length);
        });
    }

    function scrollBox() {
        if (currentIndex === content.children.length) {
            // reset back to first
            container.style.scrollBehavior = "auto";
            container.scrollTop = 0;
            currentIndex = 0; // reset cleanly to 0
            container.style.scrollBehavior = "smooth";
        } else {
            // scroll right-side box
            container.scrollTo({
                top: currentIndex * boxHeight,
                behavior: 'smooth',
            });
        }

        // update indicators
        updateDots();
        updateImages();

        // move next
        currentIndex++;

        setTimeout(scrollBox, 2000);
    }

    // start autoplay
    scrollBox();
    </script>

</html>