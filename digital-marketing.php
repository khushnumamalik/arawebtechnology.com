<?php
require_once 'admin/include/db-config.php';

$title = "Digital Marketing Services in Faridabad & delhi NCR | Ara Web Technologies";
$meta_desc = "Looking for expert digital marketing services near you? Ara Web Technologies is a top agency in Faridabad & Delhi NCR, helping businesses grow online. Contact us!";
$canonical = "https://arawebtechnologies.com/digital-marketing.php";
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
            <h1>Digital Marketing</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                <a href="digital-marketing.php" class="about-tag-a">Digital Marketing</a>
            </div>
           
        </div>
    </header>

    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Digital Marketing.webp" alt="img" style="border-radius: 10px" class="img-fluid w-100">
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
             <h2>Digital Marketing</h2>
            <h5>Empowering Your Brand's Online Presence</h5>
            <p>At Ara Web Technologies, we specialize in crafting digital marketing strategies that drive measurable results.
            Our team of experts is dedicated to helping your business grow by increasing your online visibility, engaging your target audience, and converting leads into loyal customers.
            <br>
                With an ever-evolving digital landscape, we stay ahead of the curve, leveraging the latest tools and trends to maximize your return on investment.
            </p>
            <h3>Why Choose Ara Web Technologies for Digital Marketing?</h3>
            <p>
            <ol>
                <li>Proven expertise across diverse industries.</li>
                <li>Innovative strategies tailored to your business.</li>
                <li>Dedicated support and seamless communication.</li>
                <li>Dedicated support and seamless communication.</li>
            </ol>
            </p>
            <h3>Our Digital Marketing Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Search Engine Optimization (SEO):</b> Boost your website’s ranking on search engines with data-driven SEO strategies.</li>
                    <li><b>Pay-Per-Click Advertising (PPC):</b> Drive instant traffic to your website with targeted ad campaigns on platforms like Google Ads.</li>
                    <li><b>Social Media Marketing:</b> Build your brand and connect with your audience on platforms like Facebook, Instagram, LinkedIn, and more.</li>
                    <li><b>Content Marketing:</b> Engage and inform your audience with high-quality, relevant content tailored to their needs.</li>
                    <li><b>Email Marketing:</b> Nurture leads and maintain customer relationships with personalized email campaigns.</li>
                    <li><b>Analytics and Reporting:</b> Measure the success of your campaigns with in-depth analytics and actionable insights.</li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3>Our Services</h3>
            <ul class="service-links">
                <li><a href="seo.php"><img src="assets/images/right-arow.svg" alt="5">Search Engine Optimization</a></li>
                <li><a href="social-media-optimization.php"><img src="assets/images/right-arow.svg" alt="">Social Media Optimization</a></li>
                <li><a href="ppc-advertising.php"><img src="assets/images/right-arow.svg" alt="">Pay-Per-Click (PPC) Advertising</a></li>
                <li><a href="email-marketing.php"><img src="assets/images/right-arow.svg" alt="">Email Marketing</a></li>
                <li><a href="local-business-marketing.php"><img src="assets/images/right-arow.svg" alt="">Local Bussiness Marketing</a></li>
            </ul>
        </div>
        </div>
       
    </section>

    <!-- process scroll section -->
  <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Process for Digital Marketing</h2>
            <p>We believe that effective Digital Marketing is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <img class="active" src="assets/images/AraWeb Services Innr Images/1.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/2.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/3.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/4.webp" alt="d">
                <img src="assets/images/AraWeb Services Innr Images/5.webp" alt="b">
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
                <div class="process-box active">
                    <h4>1. Understanding Your Business Goals</h4>
                    <p>We start by learning about your business, audience, and objectives. This ensures that our strategies align with your vision and drive meaningful results.
                    </p>
                </div>
                <div class="process-box">
                    <h4>2. Strategy Development</h4>
                    <p> Based on our insights, we develop a customized digital marketing strategy. 
                    This includes identifying target audiences, selecting the best platforms, and crafting tailored content.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Execution</h4>
                    <p>Our team implements the strategy across multiple channels, ensuring consistent messaging and branding. 
                    From launching ad campaigns to posting engaging social media content, we handle it all.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Monitoring and Optimization</h4>
                    <p> We continuously monitor your campaigns to ensure peak performance. By analyzing metrics and user behavior, we refine our strategies to maximize your ROI.

                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Reporting and Feedback</h4>
                    <p> Transparent and comprehensive reports keep you informed about campaign performance. We value your input and adapt strategies to meet evolving needs.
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


//     const images = document.querySelectorAll('.pslider img');
// const texts = document.querySelectorAll('.process-box');
// const dots = document.querySelectorAll('.dot-detail');

// let index = 0;

// function showSlide(i) {
//   images.forEach((img, idx) => img.classList.toggle('active', idx === i));
//   texts.forEach((box, idx) => box.classList.toggle('active', idx === i));
//   dots.forEach((dot, idx) => dot.classList.toggle('active', idx === i));
//   index = i;
// }

// dots.forEach((dot, i) => {
//   dot.addEventListener('click', () => showSlide(i));
// });


// setInterval(() => {
//   index = (index + 1) % images.length;
//   showSlide(index);
// }, 2000);
</script>

</html>