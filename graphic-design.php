<?php
require_once 'admin/include/db-config.php';
$title = "Top Graphic Design Agency in Delhi | Elevate Your Brand Identity";
$meta_desc = "From logos to marketing creatives, our graphic design company delivers high-quality visuals that set your business apart";
$canonical = "https://arawebtechnologies.com/graphic-design.php";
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
            <h1>Graphic Designing Services</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="branding.php" class="first-home">Branding</a> /
                <a href="graphic-design.php" class="about-tag-a">Graphic Designing Services</a>
            </div>
           
        </div>
    </header>



    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Graphic Designing Services.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
           <h2>Graphic Designing Services</h2>
            <h5>Transforming Ideas into Visual Masterpieces</h5>
            <p>At <b> Ara Web Technologies</b>, we understand the power of visual communication. Our graphic designing services are tailored to help businesses effectively convey their message and enhance their brand identity. With a focus on creativity, innovation, and attention to detail, we create stunning designs that resonate with your target audience.
</p>
            <h3>Why Choose Ara Web Technologies for Graphic Designing?</h3>
            <p>
            <ol>
                <li>Creative Expertise: Our team of talented graphic designers brings creativity and innovation to every project, ensuring unique and impactful designs.</li>
                <li>Client-Centric Approach: We prioritize your vision and requirements, working closely with you to achieve the desired outcome.
</li>
                <li>Versatile Services: We offer a wide range of graphic design services to cater to various industries and business needs.
</li>
                <li>Timely Delivery: We are committed to delivering high-quality designs on time without compromising quality.
</li>
                <li>Focus on Quality: We ensure that all designs meet industry standards and effectively communicate your brand message.
</li>
       
               
            </ol>
            </p>
            <h3>Our Graphic Designing Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Brand Identity Design: </b> 
                   Develop a strong and memorable brand identity, including logo design, color palettes, typography, and brand guidelines that reflect your company's values and vision.
</li>
                    <li>
                        <b>Marketing Collaterals: </b>
                       Create eye-catching marketing materials such as brochures, flyers, posters, and business cards that effectively promote your products and services.
                    </li>
                    <li>
                        <b>Social Media Graphics: </b>
                      Design engaging graphics for social media platforms that boost your online presence and enhance audience engagement.

                    </li>
                    <li>
                        <b>Web and App Design: </b>
                    Develop visually appealing user interfaces for websites and mobile applications that ensure a seamless user experience.

                    </li>
                    <li>
                        <b>Infographics: </b>
                        Create informative and visually appealing infographics that simplify complex data and enhance understanding for your audience.


                    </li>
                    <li>
                        <b>Print Design:  </b>
                      Provide high-quality designs for printed materials, including magazines, books, banners, and packaging, ensuring they stand out in any medium.


                    </li>
                    <li>
                        <b>Illustration Services:</b>
                      Craft custom illustrations that complement your brand and add a unique touch to your marketing materials.


                    </li>
                    
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
           <h3>Related Services</h3>
             <ul class="service-links">
                <!-- <li><a href="graphic-design.php">
                        <img src="assets/images/right-arow.svg" alt="5">Graphic Designing</a></li> -->
                <li><a href="logo-design.php"><img src="assets/images/right-arow.svg" alt="">Logo Designing</a></li>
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
                  <img src="assets/images/AraWeb Services Innr Images/115.webp" alt="h">
               <img src=" assets/images/AraWeb Services Innr Images/116.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/117.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/118.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/119.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/120.webp" alt="b">
              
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
                    <p>Collaborate with you to understand your design requirements, brand identity, and target audience.

                    </p>
                </div>
                <div class="process-box">
                    <h4>2. Research and Ideation</h4>
                    <p>Conduct research and brainstorm ideas to create unique design concepts that align with your goals.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Design Development</h4>
                    <p>Create initial design drafts and present them for your review and feedback.

                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Revisions</h4>
                    <p>Incorporate your feedback and make necessary adjustments to ensure the design meets your expectations.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Finalization</h4>
                    <p>Deliver the final design files in the required formats, ready for print or digital use.


                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Ongoing Support</h4>
                    <p>Provide support for any additional design needs or modifications you may require in the future.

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
                            <p> What is graphic design?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Graphic design is the art of creating visual content to communicate messages and ideas effectively. It combines typography, imagery, colors, and layout to produce visually appealing designs.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How long does it take to complete a graphic design project?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">The timeline for a project varies based on its complexity and requirements. We provide estimated timelines during the initial consultation.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Can you help with branding and logo design?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we specialize in creating comprehensive brand identities, including logo design and brand guidelines, to ensure consistency across all platforms.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>  What file formats will I receive for my designs?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We provide final designs in various formats, including JPEG, PNG, PDF, and others as per your requirements.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Do you offer revisions for your designs?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we offer revisions based on your feedback to ensure the final design meets your expectations.</p>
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