<?php
require_once 'admin/include/db-config.php';
$title = "High-Quality Video Editing Services in India | Ara Web Technologies";
$meta_desc = "From social media clips to corporate videos, Ara Web Technologies delivers top-tier video editing services that make your content shine";
$canonical = "https://arawebtechnologies.com/video-editing.php";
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
            <h1>Video Editing Services</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="branding.php" class="first-home">Branding</a> /
                <a href="video-editing.php" class="about-tag-a">Video Editing Services</a>
            </div>
           
        </div>
    </header>



    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Video Editing Services.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
          <h2>Video Editing Services</h2>
            <h5>Transforming Raw Footage into Stunning Visual Stories</h5>
            <p>At <b> Ara Web Technologies</b>,  we understand the power of video in capturing attention and conveying messages effectively. Our video editing services are designed to help you create engaging, professional-quality videos that resonate with your audience. Whether it’s for promotional content, social media, or corporate presentations, we ensure your videos stand out.
</p>
            <h3>Why Choose Ara Web Technologies for Video Editing ?</h3>
            <p>
            <ol>
                <li><b>Creative Storytelling:</b> Our team excels at transforming raw footage into compelling stories that engage and captivate your audience.</li>
               <li><b>Professional Quality:</b> We use state-of-the-art editing software and techniques to ensure your videos look and sound professional.</li>
               <li><b>Tailored Solutions:</b> We customize our editing services to meet your specific needs, whether it’s for promotional videos, testimonials, or event recaps.
</li>
               <li><b>Timely Delivery:</b> We are committed to delivering high-quality edited videos on time, helping you meet your project deadlines.</li>
               <li><b>Collaborative Approach: </b>We value your input and involve you throughout the editing process, ensuring the final product reflects your vision.</li>
            </ol>
            </p>
    
            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
           <h3>Related Services</h3>
             <ul class="service-links">
                <li><a href="graphic-design.php">
                        <img src="assets/images/right-arow.svg" alt="5">Graphic Designing</a></li>
                <li><a href="logo-design.php"><img src="assets/images/right-arow.svg" alt="">Logo Designing</a></li>
                <!-- <li><a href="video-editing.php"><img src="assets/images/right-arow.svg" alt="">Video Editing</a></li> -->
            </ul>
        </div>
        </div>
       
    </section>

    <!-- process scroll section -->
  <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Work Process</h2>
            <p>We believe that effective video editing is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
                <img src="assets/images/AraWeb Services Innr Images/128.webp" alt="g">
                <img src="assets/images/AraWeb Services Innr Images/129.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/130.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/131.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/132.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/133.webp" alt="b">
          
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
                    <h4>1. Initial Consultation</h4>
                    <p>We begin by discussing your vision, goals, and specific requirements for the video project to ensure we understand your expectations.
</p>
                </div>
                <div class="process-box">
                    <h4>2. Footage Review</h4>
                    <p> You provide us with your raw footage, and we review it to identify the best clips that align with your vision.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Editing</h4>
                    <p>Our skilled editors use advanced software to cut, arrange, and enhance the footage, adding effects, transitions, and graphics to create a cohesive and engaging narrative.

                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Audio Enhancement</h4>
                    <p> We ensure the audio quality is top-notch by adjusting levels, adding background music, and incorporating sound effects where necessary.


                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Feedback and Revisions</h4>
                    <p>We share the initial edit with you for review, welcoming your feedback and making any necessary revisions to align the final product with your expectations.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Finalization</h4>
                    <p> Once approved, we deliver the final edited video in your desired format, optimized for various platforms such as social media, websites, or presentations.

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
                            <p> What types of videos do you edit?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We edit a variety of videos, including promotional content, social media videos, corporate presentations, event recaps, and more.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How long does the video editing process take?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">The timeline depends on the complexity of the project and the amount of footage. Typically, initial edits are delivered within a week.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Can you help with video production as well?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we offer video production services, including filming and scripting, in addition to our editing services.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> What file formats can I expect for the final video?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We deliver the final edited video in multiple formats, including MP4, MOV, and others, depending on your needs.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>  Do you offer revisions during the editing process?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we provide revisions based on your feedback to ensure the final video meets your expectations and vision.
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