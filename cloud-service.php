<?php
require_once 'admin/include/db-config.php';
$title = "Hybrid Cloud Computing & Security Solutions | Future-Proof Your Business | Ara web";
$meta_desc = "Ensure your business stays ahead with our expert cloud solutions! From robust security and hybrid cloud computing to smooth cloud migrations, we’ve got you covered";
$canonical = "https://arawebtechnologies.com/cloud-service.php";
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
            <h1>Cloud Service</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                <a href="cloud-service.php" class="about-tag-a">Cloud Service</a>
            </div>
           
        </div>
    </header>


    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Cloud Service.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
             <h2>Cloud Service</h2>
               <h5>Transforming Your Business with Scalable Cloud Solutions</h5>
            <p>At <b>Ara Web Technologies</b>, we empower businesses with reliable and scalable cloud solutions designed to enhance productivity, 
                ensure data security, and drive innovation. From migrating existing systems to the cloud to managing complex cloud infrastructures, 
                we provide end-to-end services tailored to meet your unique business needs. </p>
            <h3>Why Choose Ara Web Technologies for Cloud Services?</h3>
            <p>
            <ol>
                <li>Expertise in leading cloud platforms like AWS, Azure, and Google Cloud.</li>
                <li>Customized cloud solutions tailored to your business requirements.</li>
                <li>Proven methodologies to ensure secure and efficient migrations.</li>
                <li>Round-the-clock support and maintenance for uninterrupted operations.</li>
                <li>Commitment to scalability, security, and cost optimization.</li>
            </ol>
            </p>
            <h3>Our Cloud Services</h3>
            <p>
                <ol class="service-type-li">
                   <li><b>Cloud Migration: </b> Seamlessly transfer your existing systems, data, and applications to the cloud with minimal downtime.</li>
                   <li><b>Cloud Infrastructure Management: </b> Optimize and monitor your cloud environment for peak performance.</li>
                   <li><b>Data Storage and Backup: </b>Secure and scalable cloud storage solutions with automated backups for data safety.</li>
                   <li><b>Application Hosting: </b>  Host web and mobile applications on secure cloud platforms for better scalability and reliability.</li>
                   <li><b>Disaster Recovery Solutions: </b>Ensure business continuity with robust disaster recovery planning and solutions.</li>
                   <li><b>Hybrid Cloud Solutions: </b>Combine the benefits of public and private clouds for a custom solution that fits your needs.</li>
                </ol>
            </p>

            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
            <h3>All Services</h3>
            <ul class="service-links">
                <li><a href="google-workspace.php">
                        <img src="assets/images/right-arow.svg" alt="5">Google Workspace</a></li>
                <li><a href="web-hosting.php"><img src="assets/images/right-arow.svg" alt="">Hosting</a></li>

            </ul>
        </div>
        </div>
       
    </section>

    <!-- process scroll section -->
    <section class="process-scroll-container">
        <div class="left-process">
            <h2>Our Process for Cloud Service</h2>
            <p>We believe that effective Cloud Service is a combination of art and science. Our approach is centered
                around understanding your users, your business goals, and your brand identity to create designs that
                resonate with your target audience and achieve your objectives.</p>
              <div class="pslider">
                 <img src="assets/images/AraWeb Services Innr Images/29.webp" alt="a">
                <img src="assets/images/AraWeb Services Innr Images/30.webp" alt="c">
                <img src="assets/images/AraWeb Services Innr Images/31.webp" alt="b">
                <img src="assets/images/AraWeb Services Innr Images/32.webp" alt="d">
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
                    <h4>1. Requirement Analysis</h4>
                    <p> Understand your business goals, workloads, and existing IT infrastructure.
                    </p>
                </div>
                <div class="process-box">
                    <h4>2. Cloud Strategy Development</h4>
                    <p> Choose the right cloud model (public, private, or hybrid) and platform (AWS, Azure, Google Cloud, etc.).
                    </p>
                </div>
                <div class="process-box">
                    <h4>3. Migration Planning</h4>
                    <p>  Create a detailed roadmap for a smooth transition to the cloud.
                    </p>
                </div>
                <div class="process-box">
                    <h4>4. Implementation</h4>
                    <p>Execute the migration or deployment while ensuring minimal disruption.
                    </p>
                </div>
                <div class="process-box">
                    <h4>5. Optimization</h4>
                    <p> Fine-tune your cloud environment for performance and cost-efficiency.
                    </p>
                </div>
                <div class="process-box">
                    <h4>6. Support and Maintenance</h4>
                    <p>Provide continuous monitoring, support, and updates to ensure seamless cloud operations.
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