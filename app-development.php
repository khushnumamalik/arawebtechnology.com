<?php
require_once 'admin/include/db-config.php';
$title = "Custom Mobile App Development | Leading App Development Company in Delhi NCR";
$meta_desc = "Looking for a reliable mobile app development company in Noida or Delhi NCR? Ara Web Technologies creates scalable, secure, and high-performing apps for all industries.";
$canonical = "https://arawebtechnologies.com/app-development.php";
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
            <h1>App Development</h1>
            <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                <a href="app-development.php" class="about-tag-a">App Development</a>
            </div>
           
        </div>
    </header>


    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/App Development.webp" alt="img" style="border-radius: 10px" class="img-fluid w-100">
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
          <h2>App Development</h2>
           <h5>Empowering Your Business with Custom Mobile Solutions</h5>
            <p>At <b> Ara Web Technologies</b>, we create feature-rich, user-friendly mobile and web applications tailored to your business needs.
            Whether you're looking to streamline operations, reach a broader audience, or deliver exceptional user experiences, our app development services ensure your vision becomes a reality.</p>
            <h3>Why Choose Ara Web Technologies for App Development?</h3>
            <p>
            <ol>
                <li>Expertise in popular technologies like Flutter, React Native, Swift, Kotlin, and more.</li>
                <li>Focus on creating secure, scalable, and high-performance applications.</li>
                <li>Proven track record of delivering apps that drive user engagement and business success.</li>
                <li>Comprehensive post-launch support to ensure long-term app performance.</li>
                
            </ol>
            </p>
            <h3>Our App Development Services</h3>
            <p>
                <ol class="service-type-li">
                   <li><b>Custom Mobile App Development: </b>Native and cross-platform apps for iOS and Android.</li>
                   <li><b>Web Application Development: </b> Scalable and responsive web apps for all industries.</li>
                   <li><b>E-commerce Apps: </b>Intuitive and secure platforms for seamless shopping experiences.</li>
                   <li><b>Enterprise Apps: </b>Robust solutions to enhance productivity and streamline business processes.</li>
                   <li><b>App Maintenance and Support: </b>Continuous monitoring, updates, and enhancements to keep your app performing at its best.</li>
                   <li><b>UI/UX Design for Apps: </b>Beautiful, intuitive designs that ensure user satisfaction and engagement.</li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
           <h3>All Services</h3>
            <ul class="service-links">
                <li><a href="android-app-dev.php">
                        <img src="assets/images/right-arow.svg" alt="5">Android App </a></li>
                <li><a href="ios-app-dev.php"><img src="assets/images/right-arow.svg" alt="">IOS App</a></li>

            </ul>
        </div>
        </div>
       
    </section>

    <!-- process scroll section -->
     <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Process for App Development</h2>
            <p>We believe that effective App Development is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
              <div class="pslider">
             <img src="assets/images/AraWeb Services Innr Images/17.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/18.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/19.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/20.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/21.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/22.webp" alt="b">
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
                    <p>Understand your business objectives, target audience, and app features.
                </div>
                <div class="process-box">
                    <h4>2. Planning and Design</h4>
                    <p> Develop wireframes, user flows, and prototypes to visualize the app’s functionality and layout.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Development</h4>
                    <p> Code and build the app using modern technologies and industry best practices.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Testing</h4>
                    <p>Rigorous testing for performance, security, and compatibility across devices.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Deployment</h4>
                    <p>Publish the app on relevant platforms, ensuring a smooth launch.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Ongoing Support</h4>
                    <p>Provide regular updates, bug fixes, and enhancements as needed.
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