<?php
require_once 'admin/include/db-config.php';
$title = "Web Design Services | Website Designing company in delhi, India";
$meta_desc = "Website Designing Company, Ara Web Technologies provides the best web designing service in Delhi, India, and offers custom-built website Designs. ";
$canonical = "https://arawebtechnologies.com/custom-web-design.php";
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
            <h1>Custom Web Design Services</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="ui-ux-design.php" class="first-home">UI/UX Design</a> /
                <a href="custome-web-design.php" class="about-tag-a">Custom Web Design Services</a>
            </div>
           
        </div>
    </header>


    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Custom Web Design Services.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
            <h2>Custom Web Design Services</h2>
            <h5>Transforming Ideas into Visually Stunning Websites</h5>
            <p>At <b> Ara Web Technologies</b>, we specialize in creating custom web design solutions that not only look great but also
            enhance user experience and drive engagement. Our team of skilled designers is dedicated to crafting visually appealing and 
            functional websites tailored to meet your unique business needs.</p>
            <h3>Why Choose Ara Web Technologies for Web Design?</h3>
            <p>
            <ol>
                <li>Expertise in creating visually stunning and user-friendly websites tailored to your business needs.</li>
                <li>Collaborative approach that involves you in the design process for the best outcomes.</li>
                <li>Focus on responsive design to ensure your website performs well on all devices.</li>
                <li>Commitment to delivering high-quality design solutions that enhance brand identity and user experience.</li>
                <li>Ongoing support and maintenance to keep your website updated and aligned with your business goals.</li>
       
               
            </ol>
            </p>
            <h3>Our Web Design Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Responsive Web Design: </b> 
                   Ensure your website looks great on all devices, providing a seamless experience for users on desktops, tablets, and smartphones.</li>
                    <li>
                        <b>UI/UX Design: </b>
                        Focus on user experience and interface design to create intuitive and engaging websites that keep users coming back.
                    </li>
                    <li>
                        <b>E-Commerce Design: </b>
                       Develop visually appealing and user-friendly online stores that encourage conversions and enhance the shopping experience.
                    </li>
                    <li>
                        <b>Landing Page Design: </b>
                      Create high-converting landing pages that effectively communicate your message and drive leads.
                    </li>
                    <li>
                        <b>Branding and Identity: </b>
                        Design cohesive branding elements, including logos, color schemes, and typography, to establish a strong brand identity.
                    </li>
                    <li>
                        <b>Website Redesign:  </b>
                       Refresh your existing website with modern design elements and improved functionality to enhance user experience.

                    </li>
                    <li>
                        <b>Custom Graphics and Illustrations: </b>
                        Develop unique graphics and illustrations to enhance your website's visual appeal and storytelling.
                    </li>
                    
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3>Related Service</h3>
            <ul class="service-links">
                                        <!-- <li><a href="custome-web-design.php">
                        <img src="assets/images/right-arow.svg" alt="5">Web Design</a></li> -->
                <li><a href="custom-mobile-app-design.php"><img src="assets/images/right-arow.svg" alt="">Mobile App design</a></li>
        </div>
        </div>
       
    </section>

    <!-- process scroll section -->
 <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Work Process</h2>
            <p>We believe that effective Mobile Design is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <img src=" assets/images/AraWeb Services Innr Images/89.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/90.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/91.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/92.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/93.webp" alt="e">
                <img src="assets/images/AraWeb Services Innr Images/94.webp" alt="f">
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
                    <h4>1. Discovery</h4>
                    <p> Understand your business goals, target audience, and competitors to inform the design strategy.

                </div>
                <div class="process-box">
                    <h4>2. Planning</h4>
                    <p>Create wireframes and site maps to outline the website structure and design flow.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Design</h4>
                    <p>Develop visually stunning design concepts that align with your brand and objectives.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Feedback and Revisions</h4>
                    <p> Present the designs for your feedback and make necessary revisions to ensure your satisfaction.

                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Development Collaboration</h4>
                    <p> Work closely with developers to ensure the design is implemented accurately and functions seamlessly.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Final Review</h4>
                    <p>Conduct a thorough review of the website design and make final adjustments before launch.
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
                            <p>  What is web design?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Web design refers to the process of creating the visual and functional aspects of a website, including layout, color schemes, graphics, and user experience.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Why is responsive design important?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Responsive design ensures that your website provides an optimal viewing experience across a wide range of devices, improving user engagement and accessibility.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How long does it take to design a website?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">The timeline for web design can vary depending on the complexity of the project, but we typically provide a timeline during the initial consultation.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Can you redesign my existing website?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we offer website redesign services to refresh your site with modern design elements and improved functionality.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Will my website be SEO-friendly?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Absolutely! Our web design process includes optimizing your website for search engines to enhance its visibility and drive organic traffic.</p>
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