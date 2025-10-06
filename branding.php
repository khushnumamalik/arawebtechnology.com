<?php
require_once 'admin/include/db-config.php';
$title = "Creative Branding Agency in Delhi NCR | Build a Powerful Brand Identity";
$meta_desc = "From logo design to full brand strategy, we help businesses craft unique identities that attract and retain customers. Let’s build your brand together!";
$canonical = "https://arawebtechnologies.com/branding.php";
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
            <h1>Branding</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                <a href="branding.php" class="about-tag-a">Branding</a>
            </div>
        </div>
    </header>


    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Branding.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
            <h2>Branding</h2>
            <h5>Building Memorable Identities for Your Business</h5>
            <p>At <b>Ara Web Technologies</b>, we understand that a strong brand is more than just a logo or tagline—it’s the essence of your business, a reflection of your values, and the foundation of your connection with your audience. Our branding services help you craft a unique and compelling identity that resonates with your customers and sets you apart from the competition.
</p>
            <h3>Why Choose Ara Web Technologies for Branding?</h3>
            <p>
            <ol>
               <li>Expert designers and strategists with a passion for creativity.</li>
               <li>Tailored solutions to reflect your brand’s unique identity.</li>
               <li>Focus on delivering branding that drives customer loyalty and recognition.</li>
               <li>Proven track record of helping businesses across industries stand out.</li>
            </ol>
            </p>
            <h3>Our Branding Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Brand Strategy: </b> Develop a comprehensive strategy that aligns with your business goals and target audience.</li>
                    <li><b>Logo Design:</b>Create a unique and memorable logo that represents your brand’s identity.</li>
                    <li><b>Visual Identity Design:</b>Establish a consistent color palette, typography, and design elements.</li>
                    <li><b>Brand Messaging:</b>Craft compelling taglines, mission statements, and key messages</li>
                    <li><b>Marketing Collateral:</b>Design business cards, brochures, and promotional materials.</li>
                    <li><b>Rebranding</b> Refresh your existing brand to stay relevant in a competitive market.</li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3>All Services</h3>
            <ul class="service-links">
                <li><a href="graphic-design.php">
                        <img src="assets/images/right-arow.svg" alt="5">Graphic Designing</a></li>
                <li><a href="logo-design.php"><img src="assets/images/right-arow.svg" alt="">Logo Designing</a></li>
                <li><a href="video-editing.php"><img src="assets/images/right-arow.svg" alt="">Video Editing</a></li>
            </ul>
        </div>
        </div>
       
    </section>

    <!-- process scroll section -->
    <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Process for Branding</h2>
            <p>We believe that effective Branding is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
             <div class="pslider">
                 <img src="assets/images/AraWeb Services Innr Images/23.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/24.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/25.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/26.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/27.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/28.webp" alt="b">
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
                    <h4>1. Discovery</h4>
                    <p> Learn about your business, goals, and audience through in-depth discussions.
                    </p>
                </div>
                <div class="process-box">
                    <h4>2. Research</h4>
                    <p> Conduct market and competitor analysis to identify your unique position.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Concept Development</h4>
                    <p> Brainstorm and create initial design concepts and messaging ideas.

                </div>
                <div class="process-box">
                    <h4>4. Refinement</h4>
                    <p> Work closely with you to refine the designs and messaging until they align with your vision.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Implementation</h4>
                    <p> Deliver final branding assets and guide you on their effective application.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Support</h4>
                    <p> Offer ongoing support to ensure your brand remains strong and consistent.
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