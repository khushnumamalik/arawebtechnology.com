<?php
require_once 'admin/include/db-config.php';
$title = "Best WordPress Website Development Agency | Fast & SEO-Friendly";
$meta_desc = "Get a modern, SEO-optimized WordPress website with our professional web design services. Let’s build your online success today !";
$canonical = "https://arawebtechnologies.com/wordpress-website.php";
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
            <h1>Customized WordPress Website Development</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="web-development.php" class="first-home">Web Development</a> /
                <a href="wordpress-website.php" class="about-tag-a">Customized WordPress Website Development</a>
            </div>
           
        </div>
    </header>

    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Customized WordPress Website Development.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
              <h2>Customized WordPress Website Development</h2>
            <h5>Tailored Solutions for Your Unique Business Needs</h5>
            <p>At <b> Ara Web Technologies</b>,  we specialize in creating customized WordPress websites that reflect your brand and meet your specific requirements. Whether you need a simple blog, an e-commerce site, or a portfolio,
            our team is dedicated to delivering high-quality, user-friendly websites that engage your audience.</p>
            <h3>Why Choose Ara Web Technologies for WordPress Customization?</h3>
            <p>
            <ol>
                <li>Expertise in WordPress development and customization tailored to your specific needs.</li>
                <li>Proven track record of delivering high-quality, user-friendly websites.</li>
                <li>Customized solutions that align with your brand and business objectives.</li>
                <li>Transparent communication and collaboration throughout the development process.</li>
                <li>Ongoing support and maintenance to ensure your website remains up to date.</li>
               
            </ol>
            </p>
            <h3>Our WordPress Customization Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Theme Customization: </b> Modify existing themes to align with your brand identity, ensuring a unique look and feel that sets you apart.</li>
                    <li><b>Plugin Development and Integration: </b>
                    Implement and customize plugins to add essential features and functionality tailored to your business needs.</li>
                    <li><b>Responsive Design: </b> Ensure your website is mobile-friendly and responsive across all devices for an optimal user experience.</li>
                    <li><b>E-Commerce Solutions: </b> Set up and customize WooCommerce to create an online store that meets your sales goals.</li>
                    <li><b>Content Management: </b>Streamline your content management process, making it easy for you to update and manage your website.</li>
                    <li><b>SEO Optimization: </b>Optimize your website for search engines to increase visibility and attract more traffic.</li>
                    <li><b>Website Maintenance: </b>Provide ongoing support and maintenance to ensure your website runs smoothly and remains up to date.</li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3> Related Services</h3>
            <ul class="service-links">
                <!-- <li><a href="wordpress-website.php">
                        <img src="assets/images/right-arow.svg" alt="5">Customise Wordpress Website</a></li> -->
                <li><a href="react-website.php"><img src="assets/images/right-arow.svg" alt="">Website using React</a></li>
                <li><a href="php-website.php"><img src="assets/images/right-arow.svg" alt="">Website using PHP</a></li>
                <li><a href="laravel-website.php"><img src="assets/images/right-arow.svg" alt="">Website using Laravel</a></li>
            </ul>
        </div>
        </div>
       
    </section>
    <!-- process scroll section -->
      <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Work Process</h2>
            <p>We believe that effective wordpress website is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <img src=" assets/images/AraWeb Services Innr Images/65.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/66.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/67.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/68.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/69.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/70.webp" alt="b">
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
                    <h4>1. Consultation</h4>
                    <p>Understand your business goals, target audience, and specific requirements for your WordPress site.
                </div>
                <div class="process-box">
                    <h4>2. Design Mockups</h4>
                    <p> Create design mockups to visualize the layout and functionality of your website.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Development</h4>
                    <p>  Build and customize your WordPress site according to the agreed design and specifications.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Testing</h4>
                    <p> Conduct thorough testing to ensure all features work correctly and the site is responsive.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Launch</h4>
                    <p>Deploy your customized website and ensure everything is functioning as intended.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Ongoing Support</h4>
                    <p> Provide support and maintenance services post-launch for any updates or troubleshooting needed.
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
                            <p>What is WordPress customization?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">WordPress customization involves modifying themes, plugins, and site functionalities to create a unique website that fits your specific requirements.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Can you customize existing WordPress themes?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we can customize existing themes to match your brand and meet your business needs while maintaining the theme's integrity.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> How long does it take to customize a WordPress website?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">The timeline for customization depends on the complexity of your requirements. We provide a detailed timeline during the initial consultation.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Will my customized website be mobile-friendly?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Absolutely! We ensure all customized websites are responsive and provide an optimal user experience on all devices.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Do you provide ongoing support after the website is launched?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we offer ongoing support and maintenance services to ensure your website remains up to date and functional.</p>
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