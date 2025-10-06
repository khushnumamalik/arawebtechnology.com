<?php
require_once 'admin/include/db-config.php';
$title="Expert PPC Management Services | Google Ads Specialists";
$meta_desc="Struggling with Google Ads? Our PPC management services ensure high ROI, better targeting & optimized campaigns. Partner with the best Google Ads agency today!";
$canonical = "https://arawebtechnologies.com/ppc-advertising.php";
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
            <h1>Pay-Per-Click (PPC) Advertising</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="digital-marketing.php" class="first-home">Digital Marketing</a> /
                <a href="ppc-advertising.php" class="about-tag-a">PPC</a>
            </div>
           
        </div>
    </header>

    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/PPC.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
            <h2>Pay-Per-Click (PPC) Advertising</h2>
            <h5>Maximize Your ROI with Targeted Ad Campaigns</h5>
            <p>At <b> Ara Web Technologies</b>,  we specialize in Pay-Per-Click (PPC) advertising that drives immediate traffic and boosts your online visibility.
            Our data-driven PPC strategies are designed to deliver measurable results, ensuring you get the most out of your advertising budget.</p>
            <h3>Why Choose Ara Web Technologies for PPC?</h3>
            <p>
            <ol>
                <li>Expertise in managing PPC campaigns across various platforms.</li>
                <li>Proven track record of driving conversions and maximizing ROI.</li>
                <li>Customized strategies tailored to your specific business needs.</li>
                <li>Continuous monitoring and optimization for sustained success.</li>
                <li>Transparent communication and detailed performance analytics.</li>
            </ol>
            </p>
            <h3>Our PPC Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Campaign Strategy Development:  </b> Create a tailored PPC strategy based on your business goals, target audience, and industry trends.</li>
                  <li><b>Keyword Research: </b>Identify high-performing keywords that align with user intent and maximize ad relevance.</li>
                  <li><b>Ad Creation: </b>Craft compelling ad copy and design eye-catching visuals that capture attention and drive clicks</li>
                  <li><b>Landing Page Optimization: </b> Ensure that landing pages are optimized for conversions, providing a seamless user experience.</li>
                  <li><b>Bid Management: </b>  Monitor and adjust bids to maximize your ad visibility while keeping costs under control.</li>
                  <li><b>Performance Tracking: </b> Continuously monitor campaign performance and make data-driven adjustments for optimal results.</li>
                  <li><b>Analytics and Reporting: </b>  Provide detailed reports on campaign performance, ROI, and recommendations for future strategies.</li>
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
                <!-- <li><a href="ppc-advertising.php"><img src="assets/images/right-arow.svg" alt="">Pay-Per-Click (PPC) Advertising</a></li> -->
                <li><a href="email-marketing.php"><img src="assets/images/right-arow.svg" alt="">Email Marketing</a></li>
                <li><a href="local-business-marketing.php"><img src="assets/images/right-arow.svg" alt="">Local Bussiness Marketing</a></li>
            </ul>
        </div>
        </div>
       
    </section>
    <!-- process scroll section -->
    <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Process for  PPC</h2>
            <p>We believe that effective PPC is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <img src=" assets/images/AraWeb Services Innr Images/47.webp " alt="a">
                <img src="assets/images/AraWeb Services Innr Images/48.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/49.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/50.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/51.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/52.webp" alt="b">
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
                    <h4>2.Keyword and Competitor Analysis</h4>
                    <p>Research keywords and analyze competitors to identify opportunities.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3.Campaign Setup</h4>
                    <p>  Create and configure your PPC campaigns across platforms like Google Ads, Bing Ads, and social media.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Ad Testing</h4>
                    <p> Conduct A/B testing on ad copy and visuals to find the most effective combinations.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Monitoring and Optimization</h4>
                    <p>Continuously analyze performance data and optimize campaigns for improved results.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6.Reporting and Insights</h4>
                    <p>Reporting and Insights: Deliver regular performance reports with insights and recommendations for ongoing improvement.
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
                            <p>What is PPC advertising?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">PPC advertising is a digital marketing model where advertisers pay a fee each time their ad is clicked, allowing for immediate traffic to their website.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> How much should I budget for PPC?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Budgeting for PPC depends on your goals and industry. We help determine an effective budget based on keyword competitiveness and target audience.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How quickly can I see results from PPC?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">You can see immediate traffic as soon as your campaigns are live; however, optimizing for conversions may take some time.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Do you manage PPC campaigns across all platforms?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we manage PPC campaigns on various platforms, including Google Ads, Bing Ads, Facebook Ads, and more.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> How do you measure PPC success?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We measure success through metrics such as click-through rates (CTR), conversion rates, return on ad spend (ROAS), and overall campaign performance.</p>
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