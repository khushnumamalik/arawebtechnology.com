<?php
require_once 'admin/include/db-config.php';
$title = "Google Workspace Solutions | Custom Plans & Secure Cloud Storage";
$meta_desc = "Boost productivity with Google Workspace! Explore tailored plans and storage solutions designed to keep your business running smoothly";
$canonical = "https://arawebtechnologies.com/google-workspace.php";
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
            <h1>Google Workspace Services</h1>
             <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="service.php" class="first-home">Services</a> /
                 <a href="cloud-service.php" class="first-home">Cloud Service</a> /
                <a href="google-workspace.php" class="about-tag-a">Google Workspace Services</a>
            </div>
           
        </div>
    </header>



    <!-- Service detail Container -->
    <section class="detail-container">
      
         <div class="row ">
  <!-- Image -->
  <div class="col-lg-8 col-12 mb-3">
    <div class="detail-img">
      <img src="assets/images/Ara Web Services/Google Workspace Services.webp" style="border-radius: 10px" alt="img" class="img-fluid w-100">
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
               <h2>Google Workspace Services</h2>
            <h5>Empower Your Team with Collaborative Tools</h5>
            <p>At <b> Ara Web Technologies</b>,  we offer comprehensive Google Workspace services to help businesses enhance productivity and collaboration. Google Workspace (formerly G Suite) provides a suite of cloud-based productivity tools designed to streamline communication, collaboration, and organization within your team. From Gmail to Google Drive, we help you leverage these tools to improve your workflow and achieve your business goals.
</p>
            <h3>Why Choose Ara Web Technologies for Google Workspace?</h3>
            <p>
            <ol>
                <li><b>Expertise:</b> Our team has extensive experience in deploying and managing Google Workspace for businesses of all sizes.</li>
                <li>
                    <b>Tailored Solutions:</b>
                    We understand that every business is unique, and we provide solutions that are tailored to meet your specific needs and objectives.

                </li>
                <li>
                    <b>Enhanced Collaboration: </b>
                    We help you implement tools that promote collaboration and communication within your team, boosting overall productivity.
                </li>
                <li>
                    <b>Security and Compliance:</b>
                    We prioritize security and compliance, ensuring that your data is protected and your organization meets industry standards.
                </li>
                <li>
                    <b>User-Friendly Approach: </b>
                    Our goal is to make Google Workspace easy to use for your team, allowing them to focus on what they do best.

                </li>
               
            </ol>
            </p>
             <h3>Our Google Workspace Service</h3>
            <p>
                <ol class="service-type-li">
                    <li><b>Setup and Configuration: </b> We assist with the initial setup and configuration of Google Workspace, ensuring all tools are properly integrated and tailored to your business needs.
</li>
                    <li><b>Migration Services: </b>Our team helps you seamlessly migrate your existing data, including emails, calendars, and files, to Google Workspace without any disruption.</li>
                    <li><b>Training and Support: </b>We provide training sessions for your team to maximize the use of Google Workspace tools, ensuring everyone is proficient in using them. Our support team is also available to assist with any technical issues that may arise.</li>
                    <li><b>Customization: </b>We customize Google Workspace settings to fit your organization’s workflow, including user management, security settings, and collaboration tools.</li>
                    <li><b>Ongoing Maintenance: </b>We offer ongoing support and maintenance to ensure your Google Workspace environment remains secure, updated, and optimized for performance.</li>
                </ol>
            </p>
            </div>
                            
                    <div class="right-service-link col-lg-4 col-12 " style="    width: 28%; text-align:center;    height: fit-content;    margin-top: 48px;
">
           <h3>Related Service</h3>
            <ul class="service-links">
                <!-- <li><a href="google-workspace.php">
                        <img src="assets/images/right-arow.svg" alt="5">Google Workspace</a></li> -->
                <li><a href="web-hosting.php"><img src="assets/images/right-arow.svg" alt="">Hosting</a></li>

            </ul>
        </div>
        </div>
       
    </section>

  
    
    <!-- Testimmonial section -->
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
                            <p> What is Google Workspace?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Google Workspace is a suite of cloud-based productivity tools that includes Gmail, Google Drive, Google Docs, Google Sheets, Google Calendar, and more, designed to enhance collaboration and productivity.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>How can Google Workspace benefit my business?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Google Workspace improves communication, facilitates collaboration, and provides cloud storage, making it easier for teams to work together from anywhere.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> Can you help with migrating from other platforms to Google Workspace?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, we offer migration services to help you transfer your data from other platforms to Google Workspace smoothly and efficiently.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p> What file formats can I expect for the final video?
</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">We provide ongoing support, training, and maintenance to ensure your team can effectively use Google Workspace and resolve any issues that may arise.
</p>
                    </div><div class="faq-list-box">
                        <div class="faq-quest">
                            <p>  Is Google Workspace secure?</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">Yes, Google Workspace includes robust security features, such as two-factor authentication, encryption, and compliance with industry standards to protect your data.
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