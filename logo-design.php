<?php
require_once 'admin/include/db-config.php';
$title = "Top Logo Design Company in Delhi NCR | Custom Logo Designer Near You";
$meta_desc = "Looking for a creative logo designer near you? Our expert team offers professional logo design services in Delhi NCR & across India. Get a unique brand identity today!";
$canonical = "https://arawebtechnologies.com/logo-design.php";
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
            <h1>Logo Designing Services</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="branding.php" class="first-home">Branding</a> /
                <a href="logo-design.php" class="about-tag-a">Logo  Designing Services</a>
            </div>
           
        </div>
    </header>




    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Logo Designing Services.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
            <h2>Logo Designing Services</h2>
            <h5>Crafting Unique Identities for Your Brand</h5>
            <p>At <b> Ara Web Technologies</b>, we believe that a logo is the cornerstone of your brand identity. Our logo designing services are dedicated to creating distinctive and memorable logos that effectively represent your business and resonate with your target audience. With a focus on creativity, originality, and professionalism, we ensure your logo stands out in a crowded market.
</p>
            <h3>Why Choose Ara Web Technologies for Logo Designing?</h3>
            <p>
            <ol>
                <li>Tailored Designs: We create custom logos that reflect your brand's personality and values, ensuring a unique identity.</li>
               <li>Experienced Designers: Our team of talented designers has extensive experience in logo design, enabling us to deliver high-quality results.</li>
               <li>Creative Approach: We prioritize creativity and originality, ensuring your logo captures attention and leaves a lasting impression.</li>
               <li>Client Collaboration: We involve you throughout the design process, ensuring the final logo aligns with your vision and preferences.</li>
               <li>Timely Delivery: We are committed to delivering your logo on time without compromising on quality, helping you launch your brand effectively.</li>
               
            </ol>
            </p>
    
            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
           <h3>Related Services</h3>
             <ul class="service-links">
                <li><a href="graphic-design.php">
                        <img src="assets/images/right-arow.svg" alt="5">Graphic Designing</a></li>
                <!-- <li><a href="logo-design.php"><img src="assets/images/right-arow.svg" alt="">Logo Designing</a></li> -->
                <li><a href="video-editing.php"><img src="assets/images/right-arow.svg" alt="">Video Editing</a></li>
            </ul>
        </div>
        </div>
       
    </section>

    <!-- process scroll section -->
    <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Work Process</h2>
            <p>We believe that effective Graphic Design is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
                  <img src="assets/images/AraWeb Services Innr Images/121.webp" alt="b">
               <img  src="assets/images/AraWeb Services Innr Images/122.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/123.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/124.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/125.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/126.webp" alt="e">
                <img src="assets/images/AraWeb Services Innr Images/127.webp" alt="f">
              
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
                <span class="dot-detail"></span>
                <span class="dot-detail"></span>
               
            </div>
        </div>
        <div class="right-scroll-process">
            <div class="scroll-container">
              
                <div class="process-box">
                    <h4>1. Client Consultation</h4>
                    <p>We start by understanding your business, target audience, and design preferences. This helps us create a logo that aligns with your brand vision.
                    </p>
                </div>
                <div class="process-box">
                    <h4>2. Research and Inspiration</h4>
                    <p>We conduct thorough research on your industry and competitors to gather inspiration and identify design trends that can enhance your logo.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Concept Development</h4>
                    <p>Our designers brainstorm and develop multiple logo concepts based on the information gathered. We focus on originality and creativity to craft unique designs.

                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Design Presentation</h4>
                    <p>We present the initial logo concepts for your review, highlighting the thought process behind each design.

                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Feedback and Revisions</h4>
                    <p>We welcome your feedback and make necessary revisions to refine the logo until it meets your expectations.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Finalization</h4>
                    <p>Once approved, we finalize the logo design and deliver it in various formats suitable for both digital and print use, ensuring versatility across all platforms.
                    </p>
                </div>
                <div class="process-box">
                    <h4>7. Brand Guideline</h4>
                    <p>We can also provide brand guidelines that outline how to use your logo, including color variations, sizing, and placement for consistent branding.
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
                            <p> What is logo design?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Logo design is the process of creating a visual symbol that represents a brand, business, or organization. It typically includes elements like typography, imagery, and colors.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How long does it take to design a logo?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">The timeline for logo design varies based on complexity and feedback, but we typically provide initial concepts within a week.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>  Can you create logos for various industries?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, our team is experienced in designing logos for diverse industries, ensuring each design is tailored to the specific needs and characteristics of your business.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> What file formats will I receive for my logo?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">You will receive your logo in multiple formats, including vector files (AI, EPS) and raster files (JPEG, PNG) suitable for both print and digital use.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Do you offer revisions for your designs?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we offer revisions based on your feedback to ensure the final logo design aligns with your vision and meets your expectations.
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