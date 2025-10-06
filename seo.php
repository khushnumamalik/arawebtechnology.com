<?php
require_once 'admin/include/db-config.php';
$title = "Best SEO Services in Delhi & Faridabad | Expert SEO Agency";
$meta_desc = "Looking for expert SEO services in Delhi NCR & Faridabad? Ara Web Technologies helps businesses rank higher, get more traffic, and grow online. Contact us today !";
$canonical = "https://arawebtechnologies.com/seo.php";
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
            <h1>Search Engine Optimization (SEO)</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="digital-marketing.php" class="first-home">Digital Marketing</a> /
                <a href="seo.php" class="about-tag-a">SEO</a>
            </div>
           
        </div>
    </header>

    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/SEO.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
            <h2>Search Engine Optimization (SEO)</h2>
            <h5>Maximizing Your Online Visibility and Traffic</h5>
            <p>At <b> Ara Web Technologies</b>, we specialize in helping businesses achieve top rankings on search engines through innovative and result-driven SEO strategies. From keyword research to on-page and off-page optimization, our services are designed to increase your online visibility, drive organic traffic, and boost conversions.
</p>
            <h3>Why Choose Ara Web Technologies for SEO?</h3>
            <p>
            <ol>
                <li>Proven track record of delivering measurable results.</li>
                <li>A team of experienced SEO professionals and content strategists.</li>
                <li>Use of ethical, white-hat SEO practices.</li>
                <li>Customized strategies tailored to your business goals.</li>
                <li>Comprehensive services covering all aspects of SEO.</li>
            </ol>
            </p>
            <h3>Our SEO Services</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Keyword Research and Strategy: </b> Identify high-performing keywords that align with your business goals and target audience.</li>
                    <li><b>On-Page SEO: </b> Optimize your website's content, meta tags, headings, and internal linking for search engine performance.</li>
                    <li><b>Off-Page SEO: </b>Build high-quality backlinks, manage your online reputation, and boost domain authority.</li>
                    <li><b>Technical SEO: </b> Ensure your website is fast, secure, and mobile-friendly, with proper indexing and site structure.</li>
                    <li><b>Local SEO: </b> Enhance your visibility in local searches with Google My Business optimization and local citations.</li>
                    <li><b>Content Marketing: </b> Create engaging, keyword-rich content that attracts and retains your target audience.</li>
                    <li><b>Analytics and Reporting: </b>Track your website’s performance with detailed analytics and monthly reports.</li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3>Related Services</h3>
            <ul class="service-links">
                <!-- <li><a href="seo.php">
                        <img src="assets/images/right-arow.svg" alt="5">Search Engine Optimization</a></li> -->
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
            <h2>Our Process for SEO</h2>
            <p>We believe that effective SEO is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
            <div class="pslider">
               <img src="assets/images/AraWeb Services Innr Images/35.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/36.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/37.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/38.webp" alt="g">
                <img src="assets/images/AraWeb Services Innr Images/39.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/40.webp" alt="e">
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
                <!-- <span class="dot-detail"></span> -->
            </div>
        </div>
        <div class="right-scroll-process">
            <div class="scroll-container">
                <div class="process-box active">
                    <h4>1. Initial Analysis</h4>
                    <p>Conduct a thorough website audit and competitor analysis.</p>
                </div>
                <div class="process-box">
                    <h4>2. Strategy Development</h4>
                    <p>Build a tailored SEO strategy based on your business needs and market insights.
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Implementation</h4>
                    <p> Execute on-page and off-page optimization techniques with precision.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Content Optimization</h4>
                    <p> Develop and optimize content that aligns with user intent and SEO best practices.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Monitoring and Adjustment</h4>
                    <p> Continuously monitor performance metrics and tweak strategies for optimal results.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Monthly Reporting</h4>
                    <p> Provide transparent and detailed reports showcasing progress and ROI.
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
       
        <div class="faq-list-box">
                        <div class="faq-quest">
                            <p> How long does it take to see SEO results?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">SEO is a long-term strategy, and results typically take 3-6 months to become noticeable, depending on competition and market conditions.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Can you help with local SEO?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we specialize in local SEO to help businesses improve visibility in local searches and attract customers from their geographical area.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>Do you provide detailed reports?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Absolutely! We provide comprehensive monthly reports detailing performance metrics, rankings, and next steps.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> What industries do you specialize in for SEO?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We work with businesses across all industries, tailoring strategies to meet specific market needs.</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Do you guarantee #1 rankings on Google?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">While we cannot guarantee specific rankings (as no one can), we promise consistent efforts and strategies to significantly improve your visibility and search engine performance.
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