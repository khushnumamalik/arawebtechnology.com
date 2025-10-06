<?php
require_once 'admin/include/db-config.php';
$title="Expert Email Marketing Agency | High-ROI Campaigns";
$meta_desc="Grow your business with expert email marketing services in India. We create targeted campaigns that boost engagement & conversions. Contact us today !";
?>

<!DOCTYPE html>
<html lang="en">

<head>
 <?php include("include/head.php");?>
     <link rel="stylesheet" href="assets/css/contact.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/service.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <style>
        ol li{
            list-style-type:disc;
            line-height:26px;
        }
     @media (max-width: 568px) {
           .left-detail {
   order: -1;  /* ya koi float/position */
}  
    }
@media (max-width: 768px) {
       .right-service-link  {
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
            <h1>Email Marketing</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="digital-marketing.php" class="first-home">Digital Marketing</a> /
                <a href="email-marketing.php" class="about-tag-a">Email Marketing</a>
            </div>
           
        </div>
    </header>

    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Email Marketing.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
    </div>
  </div>

  <!-- Form -->
 <div class="col-lg-4 col-12">
  <div class="contct-form-box" 
       style="background: rgb(47,47,47); 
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
          <input type="tel" placeholder="Phone or Whatsapp*" name="phone" class="form-control" pattern="[0-9]{10}" title="Enter 10 digit mobile number" required>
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
          <input type="text" placeholder="Your Location*" name="location" class="form-control" required>
        </div>
        <div class="col-12 mb-3">
          <textarea name="message" placeholder="Message*" rows="4" class="form-control" required></textarea>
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
  <h2>Email Marketing</h2>
            <h5>Engage Your Audience and Drive Conversions</h5>
            <p>At <b> Ara Web Technologies</b>, we understand that email marketing is a powerful tool for building relationships with your audience and driving sales. Our targeted email marketing strategies are designed to create personalized experiences, increase engagement, and boost conversion rates.</p>
            <h3>Why Choose Ara Web Technologies for Email Marketing?</h3>
            <p>
            <ol>
                <li>Expertise in creating personalized and effective email campaigns.</li>
                <li>Proven track record of increasing engagement and conversion rates.</li>
                <li>Customized strategies tailored to your specific business needs.</li>
                <li>Comprehensive analytics to measure success and optimize future campaigns.</li>
                <li>Transparent communication and collaboration throughout the process.</li>
            </ol>
            </p>
            <h3>Our PPC Services</h3>
            <p>
                <ol class="service-type-li">
                <li><b>Strategy Development:  </b> Create a tailored email marketing strategy that aligns with your business goals and audience preferences.</li>
                  <li><b>List Building: </b>: Help you grow and segment your email list to ensure your messages reach the right audience.</li>
                  <li><b>Email Design: </b>Craft visually appealing and mobile-responsive email templates that reflect your brand identity.</li>
                  <li><b>Content Creation: </b>Develop engaging content that resonates with your audience and encourages action.</li>
                  <li><b>Automated Campaigns: </b>Set up automated email sequences for welcome emails, follow-ups, and drip campaigns to nurture leads.</li>
                  <li><b>A/B Testing: </b>Test different subject lines, content, and designs to optimize open and click-through rates.</li>
                  <li><b>Analytics and Reporting: </b> Monitor campaign performance and provide detailed reports on key metrics such as open rates, click rates, and conversions.</li>
                </ol>
            </p>


            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3>Related Services</h3>
            <ul class="service-links">
                <li><a href="seo.php">
                        <img src="assets/images/right-arow.svg" alt="5">Search Engine Optimization</a></li>
                <li><a href="social-media-optimization.php"><img src="assets/images/right-arow.svg" alt="">Social Media Optimization</a></li>
                <li><a href="ppc-advertising.php"><img src="assets/images/right-arow.svg" alt="">Pay-Per-Click (PPC) Advertising</a></li>
                <!-- <li><a href="email-marketing.php"><img src="assets/images/right-arow.svg" alt="">Email Marketing</a></li> -->
                <li><a href="local-business-marketing.php"><img src="assets/images/right-arow.svg" alt="">Local Bussiness Marketing</a></li>
            </ul>
        </div>
        </div>
       
    </section>
    <!-- process scroll section -->
    <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Process for  Email Marketing</h2>
            <p>We believe that effective Email Marketing is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <!-- <img src=" assets/images/AraWeb Services Innr Images/51.webp " alt="a">
                <img src="assets/images/AraWeb Services Innr Images/52.webp" alt="c"> -->
                <img src="assets/images/AraWeb Services Innr Images/53.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/54.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/55.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/56.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/57.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/58.webp" alt="b">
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
                    <h4>1. Initial Consultation</h4>
                    <p>Understand your business objectives and target audience.
                </div>
                <div class="process-box">
                    <h4>2. Audience Segmentation</h4>
                    <p>Segment your email list based on demographics, behavior, and preferences for targeted messaging.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Campaign Design</h4>
                    <p>   Create visually appealing email designs and compelling content tailored to your audience.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Implementation</h4>
                    <p>Schedule and send emails using the best practices for deliverability and engagement.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Monitoring and Optimization</h4>
                    <p>Continuously track campaign performance and adjust strategies based on analytics.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6.Reporting and Insights</h4>
                    <p>Provide regular reports with insights and recommendations for future campaigns.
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
                            <p> What is email marketing?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Email marketing is a digital marketing strategy that involves sending targeted emails to a group of subscribers to promote products, services, or engage with the audience.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How can email marketing benefit my business?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Email marketing can help you build relationships with customers, drive traffic to your website, increase brand awareness, and boost sales through targeted campaigns.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How often should I send emails?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">The frequency depends on your audience and goals. We help establish a schedule that keeps your audience engaged without overwhelming them.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Can you help with email list building?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Absolutely! We provide strategies and tools to help you grow and segment your email list effectively.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> How do you measure the success of email marketing campaigns?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We track key metrics such as open rates, click-through rates, conversion rates, and overall ROI to measure the success of campaigns.</p>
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