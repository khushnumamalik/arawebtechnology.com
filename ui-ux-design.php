<?php
require_once 'admin/include/db-config.php';
$title = "Transform Your Brand with Our UI/UX Design Services | Ara Web Technologies";
$meta_desc = "Ara Web Technologies offers top UI/UX design services, delivering modern, user-friendly website designs in Faridabad and high-performing mobile app interfaces";
$canonical = "https://arawebtechnologies.com/ui-ux-design.php";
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
            <h1>UI/UX Design</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                <a href="ui-ux-design.php" class="about-tag-a"> UI/UX Design</a>
            </div>
            
        </div>
    </header>

    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/ui1.webp" alt="img" style="border-radius: 10px" class="img-fluid w-100">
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
  <h2>UI/UX Design</h2>
            <h5>Crafting Exceptional User Experiences</h5>
            <p>At <b>Ara Web Technologies</b>, we believe that great design goes beyond aesthetics—it’s about creating seamless, intuitive,
            and engaging experiences that leave a lasting impression on your audience. 
            Our UI/UX design services are focused on understanding your users, aligning with your business goals, and 
            delivering interfaces that drive engagement and satisfaction.
            </p>
             <h3>Why Choose Ara Web Technologies for UI/UX Design?</h3>
            <p>
            <ol>
                <li>User-centric approach ensuring designs meet audience expectations.</li>
                <li>Expertise in modern design tools like Figma, Adobe XD, Sketch, and InVision.</li>
                <li>Focus on creating responsive and accessible designs for a wider reach.</li>
                <li>Seamless collaboration with development teams for efficient implementation.</li>
                
            </ol>
            </p>
            <h3>Our UI/UX Design Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>User Research and Analysis: </b> Gain insights into user behavior and preferences to shape effective designs.</li>
                    <li><b>Wireframing and Prototyping:</b> Develop interactive wireframes and prototypes to visualize the design before development.</li>
                    <li><b>UI Design: </b>   Create visually stunning interfaces that align with your brand identit</li>
                    <li><b>UX Strategy:</b>  Design user journeys that are intuitive, efficient, and enjoyable.</li>
                    <li><b>Usability Testing: </b>Ensure the design meets user expectations and provides an optimal experience.</li>
                    <li><b>Responsive Design: </b> Craft designs that perform beautifully across all devices and screen sizes.</li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
           <h3>All Services</h3>
            <ul class="service-links">
                <li><a href="custom-web-design.php">
                        <img src="assets/images/right-arow.svg" alt="5">Web Design</a></li>
                <li><a href="custom-mobile-app-design.php"><img src="assets/images/right-arow.svg" alt="">Mobile App design</a></li>

            </ul>
        </div>
        </div>
       
    </section>
    <!-- process scroll section -->
  <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Process for UI/UX Design</h2>
            <p>We believe that effective UI/UX design is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
              <div class="pslider">
                <img src="assets/images/AraWeb Services Innr Images/11.webp" alt="c">
                 <img src="assets/images/AraWeb Services Innr Images/12.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/13.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/14.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/15.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/16.webp" alt="d">
            </div>
        </div>
        <div class="middle-indicator">
            <div class="dots-detail">
                <span class="dot-detail active"></span>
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
                    <p>Collaborate with you to understand your business, audience, and design objectives.
                    </p>
                </div>
                <div class="process-box">
                    <h4>2. Research</h4>
                    <p> Conduct in-depth user research and competitor analysis.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Wireframing and Prototyping</h4>
                    <p>Build and test prototypes to refine user flows and interactions.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Visual Design</h4>
                    <p>Design visually appealing interfaces that resonate with your brand.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Testing and Refinement</h4>
                    <p> Validate designs with real users to ensure functionality and usability..
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Delivery and Support</h4>
                    <p>Provide the final design assets and collaborate with the development team for smooth implementation.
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