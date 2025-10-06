<?php
require_once 'admin/include/db-config.php';
$title = "Best Android App Development Company in Delhi NCR | Ara Web Technologies";
$meta_desc = "Transform your business with cutting-edge Android app development! Our team specializes in custom app solutions for all industries.";
$canonical = "https://arawebtechnologies.com/android-app-dev.php";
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
            <h1>Android App Development Services</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="app-development.php" class="first-home">App Development</a> /
                <a href="android-app-dev.php" class="about-tag-a">Android App Development Services</a>
            </div>
           
        </div>
    </header>



    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Android App Development Services.webp" style="border-radius: 10px" alt="img"class="img-fluid w-100">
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
           <h2>Android App Development Services</h2>
            <h5>Building Powerful Android Applications for Your Business</h5>
            <p>At <b> Ara Web Technologies</b>, we specialize in delivering high-quality Android app development services that cater to your business needs. Our experienced team of developers is dedicated to creating robust, scalable, and user-friendly Android applications that enhance your brand's presence in the mobile space.
</p>
            <h3>Why Choose Ara Web Technologies for Android App Development?</h3>
            <p>
            <ol>
                <li>Expertise: Our team of skilled developers has extensive experience in building high-quality Android applications across various industries.</li>
                <li>User-Centric Approach: We prioritize user experience and design, ensuring your app is intuitive and engaging.</li>
                <li>End-to-End Solutions: We provide a complete range of services from concept to deployment and ongoing support.</li>
                <li>Agile Development Methodology: Our agile approach ensures flexibility and adaptability throughout the development process.</li>
                <li>Focus on Quality: We are committed to delivering high-performance apps that meet industry standards and user expectations.</li>
       
               
            </ol>
            </p>
            <h3>Our Android App Development Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Custom Android App Development: </b> 
                 Tailored solutions that align with your business objectives, whether it's a simple utility app or a complex enterprise solution.
</li>
                    <li>
                        <b>UI/UX Design: </b>
                        Focus on creating intuitive user interfaces and seamless user experiences that engage users and enhance usability.
                    </li>
                    <li>
                        <b>Cross-Platform Development: </b>
                      Use frameworks like Flutter and React Native to develop apps that work seamlessly across multiple platforms while maintaining a native look and feel.
                    </li>
                    <li>
                        <b>API Integration: </b>
                    Integrate third-party APIs and services to enhance app functionality and provide users with a comprehensive experience.
                    </li>
                    <li>
                        <b>Quality Assurance and Testing: </b>
                         Conduct thorough testing and quality assurance to ensure your app functions smoothly and is free of bugs before launch.
                    </li>
                    <li>
                        <b>Maintenance and Support: </b>
                     Provide ongoing maintenance and support to keep your app updated with the latest features and improvements.

                    </li>
                    <li>
                        <b>App Store Optimization (ASO):</b>
                        Optimize your app’s listing to improve visibility and increase downloads on the Google Play Store.
                    </li>
                    
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
           <h3>Related Service</h3>
            <ul class="service-links">
                <!-- <li><a href="android-app-dev.php">
                        <img src="assets/images/right-arow.svg" alt="5">Android App </a></li> -->
                <li><a href="ios-app-dev.php"><img src="assets/images/right-arow.svg" alt="">IOS App</a></li>

            </ul>
        </div>
        </div>
       
    </section>

    <!-- process scroll section -->
     <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Work Process</h2>
            <p>We believe that effective Android App is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <img src=" assets/images/AraWeb Services Innr Images/101.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/102.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/103.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/104.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/105.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/106.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/107.webp" alt="b">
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
           
            </div>
        </div>
        <div class="right-scroll-process">
            <div class="scroll-container">
                <div class="process-box">
                    <h4>1. Requirement Gathering</h4>
                    <p>  Collaborate with you to understand your goals, target audience, and app functionality.

                </div>
                <div class="process-box">
                    <h4>2. Planning and Strategy</h4>
                    <p>Create a detailed project plan, including timelines and milestones for development.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. UI/UX Design</h4>
                    <p> Develop wireframes and prototypes to visualize the app's design and user flow.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Development</h4>
                    <p>Build the Android app using the latest technologies and best practices to ensure a high-quality product.

                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Testing</h4>
                    <p>Conduct rigorous testing to identify and fix any issues, ensuring a smooth user experience.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6.Deployment</h4>
                    <p>Launch your app on the Google Play Store and ensure a successful rollout.
                    </p>
                </div>
                <div class="process-box">
                    <h4>7. Post-Launch Support</h4>
                    <p>Provide ongoing support and maintenance to keep your app running smoothly and to address any user feedback.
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
                            <p> What is Android app development?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Android app development is the process of creating software applications
                        specifically designed to run on Android devices, utilizing languages like Java and Kotlin.

</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How long does it take to develop an Android app?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">The development timeline depends on the app's complexity and features, but we provide an estimated timeline during the initial consultation.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Can you develop apps for other platforms as well?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we offer cross-platform development services, allowing us to create apps for both Android and iOS using frameworks like Flutter and React Native.

</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Will my app be tested before launch?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Absolutely! We conduct thorough testing to ensure your app is free of bugs and provides a seamless user experience.

</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> What kind of support do you offer after the app is launched?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We provide ongoing maintenance and support, including updates, bug fixes, and feature enhancements based on user feedback.</p>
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