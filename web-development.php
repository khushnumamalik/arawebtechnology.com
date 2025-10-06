<?php
require_once 'admin/include/db-config.php';
$title = "Best Web Development & Designing Company in Faridabad & delhi NCR | Ara Web Technologies";
$meta_desc = "Websites that attract, engage, and convert! Work with the best website designing company in Faridabad for top-quality web development services.";
$canonical = "https://arawebtechnologies.com/web-development.php";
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
            <h1>Web Development</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                <a href="web-development.php" class="about-tag-a">Web Development</a>
            </div>
          
        </div>
    </header>

    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Web Development.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
<h2>Web Development</h2>
            <h5>Building Your Digital Presence with Precision</h5>
            <p>At <b>Ara Web Technologies</b>, we specialize in creating dynamic, user-friendly websites that reflect your brand’s identity and cater to your business needs.
            Whether it’s a small business site, a complex web application, or a cutting-edge e-commerce platform, our expertise ensures your online presence is both impactful and efficient.
           
            </p>
            
            <h3>Our Web Development Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Custom Website Development:</b> Tailored solutions that align with your unique business goals.</li>
                    <li><b>E-commerce Platforms:</b> Secure and scalable solutions for seamless online shopping experiences.</li>
                    <li><b>Content Management Systems (CMS): </b>  Flexible and user-friendly platforms like WordPress and Drupal.</li>
                    <li><b>Web Application Development:</b> Dynamic, interactive applications to streamline your business processes.</li>
                    <li><b>Website Maintenance:</b>Regular updates, security checks, and performance optimization.</li>
                    <li><b>Responsive Design:</b> Ensuring your website is optimized for all devices and screen sizes.</li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3>Our Services</h3>
            <ul class="service-links">
                <li><a href="wordpress-website.php">
                        <img src="assets/images/right-arow.svg" alt="5">Customise Wordpress Website</a></li>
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
            <h2>Our Process for Web Development</h2>
            <p>We believe that effective Web Development is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
              <div class="pslider">
               <img src="assets/images/AraWeb Services Innr Images/6.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/7.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/8.webp" alt="b">
               <img src="assets/images/AraWeb Services Innr Images/9.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/10.webp" alt="d">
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
            </div>
        </div>
        <div class="right-scroll-process">
            <div class="scroll-container">
                <div class="process-box">
                    <h4>1. Requirement Analysis</h4>
                    <p>Understand your business needs, goals, and target audience.
                    </p>
                </div>
                <div class="process-box">
                    <h4>2. Strategic Planning</h4>
                    <p> Design a roadmap with wireframes and prototypes.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Development</h4>
                    <p>Build the site with modern technologies and ensure SEO optimization.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Testing</h4>
                    <p> Conduct rigorous quality assurance to deliver a bug-free experience.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Launch and Support</h4>
                    <p> Deploy your website with ongoing maintenance and updates
                    </p>
                </div>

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