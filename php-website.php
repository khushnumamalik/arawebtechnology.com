<?php
require_once 'admin/include/db-config.php';
$title = "Top PHP Website Development Company | Ara Web Technologies";
$meta_desc = "Looking for a reliable PHP website development company? Ara Web Technologies offers secure, scalable, and high-performing PHP web solutions tailored for your business";
$canonical = "https://arawebtechnologies.com/php-website.php";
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
            <h1>Custom Website Development Using Core PHP</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="web-development.php" class="first-home">Web Development</a> /
                <a href="php-website.php" class="about-tag-a">Custom Website Development Using Core PHP</a>
            </div>
           
        </div>
    </header>

    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Custom Website Development Using Core PHP.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
             <h2>Custom Website Development Using Core PHP</h2>
            <h5>Tailored Solutions for Your Unique Business Needs</h5>
            <p>At <b> Ara Web Technologies</b>, we specialize in developing custom websites using Core PHP, offering a flexible and powerful foundation for building dynamic and robust web applications. Our team is dedicated to delivering high-quality, secure, and scalable websites that cater to your specific business requirements</p>
            <h3>Why Choose Ara Web Technologies for Core PHP Development?</h3>
            <p>
            <ol>
                <li>Expertise in building high-quality, scalable web applications tailored to your business needs.</li>
                <li>Proven track record of delivering robust and secure websites using Core PHP.</li>
                <li>Customized solutions that align with your brand and enhance user experience.</li>
                <li>Transparent communication and collaboration throughout the development process.
                </li>
                <li>Comprehensive support and maintenance services to ensure the longevity of your website.</li>
               
            </ol>
            </p>
            <h3>Our Core PHP Development Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Custom Web Applications: </b> 
                     Develop tailored web applications that meet your unique business needs, providing a seamless user experience.</li>
                    <li>
                        <b>Dynamic Websites: </b>
                         Create dynamic websites with interactive features and real-time data processing, enhancing user engagement.
                    </li>
                    <li>
                        <b>E-Commerce Solutions: </b>
                         Build customized e-commerce platforms to help you sell your products or services online effectively.
                    </li>
                    <li>
                        <b>Content Management Systems (CMS): </b>
                       Develop CMS solutions that enable you to easily manage and update your website content.
                    </li>
                    <li>
                        <b>API Development and Integration: </b>
                         Create and integrate APIs to enhance the functionality of your website and connect with third-party services.
                    </li>
                    <li>
                        <b>Database Management: </b>
                       Implement secure and efficient database solutions to manage your data effectively.

                    </li>
                    <li>
                        <b>Website Maintenance and Support: </b>
                        Provide ongoing support and maintenance services to ensure your website remains up to date and secure.
                    </li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3> Related Services</h3>
            <ul class="service-links">
                <li><a href="wordpress-website.php">
                        <img src="assets/images/right-arow.svg" alt="5">Customise Wordpress Website</a></li>
                <li><a href="react-website.php"><img src="assets/images/right-arow.svg" alt="">Website using React</a></li>
                <!-- <li><a href="php-website.php"><img src="assets/images/right-arow.svg" alt="">Website using PHP</a></li> -->
                <li><a href="laravel-website.php"><img src="assets/images/right-arow.svg" alt="">Website using Laravel</a></li>
            </ul>
        </div>
        </div>
       
    </section>
    <!-- process scroll section -->
        <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Work Process</h2>
            <p>We believe that effective PHP website is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <img src=" assets/images/AraWeb Services Innr Images/77.webp " alt="a">
                <img src="assets/images/AraWeb Services Innr Images/78.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/79.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/80.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/81.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/82.webp" alt="b">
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
                    <p>Understand your business goals, requirements, and target audience to tailor the Core PHP application accordingly.
                </div>
                <div class="process-box">
                    <h4>2. Planning and Design</h4>
                    <p> Create wireframes and design prototypes to visualize the layout and functionality of your website.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Development</h4>
                    <p> Build your Core PHP website using best practices and coding standards to ensure high performance and security.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Testing</h4>
                    <p>  Conduct thorough testing to identify and resolve any issues, ensuring a reliable and user-friendly website.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Deployment</h4>
                    <p>Launch your Core PHP website, ensuring all features are functioning correctly and efficiently.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Ongoing Support</h4>
                    <p>  Provide continuous support and maintenance services to keep your website updated and running smoothly.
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
                            <p>  What is Core PHP?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Core PHP refers to the basic use of PHP to develop web applications without relying on frameworks, allowing for greater flexibility and control over the code.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Why should I choose Core PHP for my website?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Core PHP provides a lightweight and flexible foundation, making it ideal for custom web applications that require specific functionalities and performance optimization.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Can you develop e-commerce websites using Core PHP?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we specialize in creating customized e-commerce solutions using Core PHP to help you sell your products or services effectively online.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Is Core PHP suitable for large-scale applications?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, Core PHP can be used for large-scale applications; however, it requires careful planning and architecture to ensure scalability and performance.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Do you offer ongoing support for Core PHP websites?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we provide comprehensive maintenance and support services to ensure your Core PHP website remains secure and up to date.</p>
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