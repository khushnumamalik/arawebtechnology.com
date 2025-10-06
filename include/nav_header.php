
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['contact-enquiry'])) {
    // Retrieve form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $service = htmlspecialchars($_POST['service']);
    $message = htmlspecialchars($_POST['message']);

    // Prepare email content
        $to = "info@arawebtechnologies.com";
        $subject = "New Enquiry from arawebtechnologies.com";
        $body = "
            <table border='1' cellpadding='5' cellspacing='0' style='border-collapse:collapse; width: 100%;'>
                <tr><th colspan='2'>Enquiry Details</th></tr>
                    <tr><td>Name</td><td>".$name."</td></tr>
                <tr><td>Email</td><td>".$email."</td></tr>
                <tr><td>Phone</td><td>".$phone."</td></tr>
                <tr><td>Service Type</td><td>".$service."</td></tr>
                <tr><td>Message</td><td>".$message."</td></tr>
            </table>
        ";

        $headers = "From: no-reply@arawebtechnologies.com\r\n";
        $headers .= "Reply-To: no-reply@arawebtechnologies.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

    // Send the email
    if (mail($to, $subject, $body, $headers)) {
        echo "<script>alert('Thank you for your inquiry. We will get back to you soon.');</script>";
    } else {
        echo "<script>alert('Sorry, there was an error sending your message. Please try again later.');</script>";
    }
}
?>


<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5QJ3H8K"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="contact-info d-none d-md-flex">
    <div class="contact-details">
        <div class="contact-item">
             <a href="tel:+91-8178076344">
                <i class="fa-solid fa-phone-volume" style="padding: 2px;"></i>
                <p class="contact-text d-inline">Phone: +91 8178076344</p>
            </a>
        </div>
        <div class="contact-item">
          
          <a href="mailto:info@arawebtechnologies.com">
                <i class=" fa-regular fa-envelope" style="padding: 2px;"></i>
                <p class="contact-text d-inline">Email: info@arawebtechnologies.com</p>
            </a>
        </div>
    </div>
    <div class="social-icons">
        <a href="https://www.facebook.com/arawebtechnologies" target="_blank">
            <i class="fa-brands fa-facebook-f" style="margin:0 10px;"></i>
        </a>
        <a href="https://www.linkedin.com/company/ara-web-technologies?originalSubdomain=in" target="_blank">
            <i class="fa-brands fa-linkedin-in" style="margin:0 10px;"></i>
        </a>
        <a href="https://www.instagram.com/arawebtechnologies/" target="_blank">
            <i class="fa-brands fa-instagram" style="margin:0 10px;"></i>
        </a>
    </div>

</div>

<hr class="divider-top d-none d-md-block " />

<nav class="nav-container " role="navigation " >
       <a href="<?= BASE_URL ?>"> <img src="assets/images/araweb-logo.png" alt="Company Logo" class="logo" /></a>
    <button class="burger-menu" aria-label="Toggle navigation">
        <span class="burger-icon"></span>
        <span class="burger-icon"></span>
        <span class="burger-icon"></span>
    </button>
    <div class="nav-menu sidenav" id="mySidenav">
        <ul class="nav-links mb-0">
            <li> <a href="javascript:void(0)" class="closebtn"><i class="fa-regular fa-circle-xmark"></i></a>
            </li>
            <li class="d-block d-md-none">
                <img src="assets/images/araweb-logo.png" alt="Company Logo" class="logo" />
            </li>
            <!--<li class="nav-border"><a href="<?= BASE_URL ?>" class="nav-active">Home</a></li>-->
            <li class="nav-border"><a href="about.php">About Us</a></li>
            <li class="nav-border service-nav">
                <a href="service.php">Services</a>
                <img src="assets/images/angle-right.svg" alt="" width="10px;" class="caret-icon">

                <div class="service-dropdown">
                    <a href="./digital-marketing.php" id="digital-a">
                        Digital Marketing
                    </a>
                    <img src="assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="digital-dropdown">
                        <a href="seo.php">Search Engine Optimization</a>
                        <a href="social-media-optimization.php">Search Media Optimization</a>
                        <a href="ppc-advertising.php">Pay Per Click(PPC)</a>
                        <a href="email-marketing.php">Email Marketing</a>
                        <a href="local-business-marketing.php">Local Bussiness</a>
                    </div>

                    <a href="./web-development.php" id="web-a">
                        Web Development
                    </a>
                    <img src="assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="web-dropdown">
                        <a href="wordpress-website.php">Customise Wordpress Website</a>
                        <a href="react-website.php">Website using React</a>
                        <a href="php-website.php">Website using PHP</a>
                        <a href="laravel-website.php">Website using Laravel</a>
                    </div>
                    
                    <a href="./ui-ux-design.php" id="uiux-a">
                        UI/UX Design
                    </a>
                    <img src="assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="uiux-dropdown">
                        <a href="custom-web-design.php">Web Design</a>
                        <a href="custom-mobile-app-design.php">Mobile App design</a>
                    </div>

                    <a href="./app-development.php" id="app-a">
                        App Development
                    </a>
                    <img src="assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="app-dropdown">
                        <a href="android-app-dev.php">Android App Development</a>
                        <a href="ios-app-dev.php">IOS App Development</a>
                    </div>

                    <a href="./branding.php" id="brand-a">
                        Branding
                    </a>
                    <img src="assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="brand-dropdown">
                        <a href="graphic-design.php">Graphic Designing</a>
                        <a href="logo-design.php">Logo Designing</a>
                        <a href="video-editing.php">Video Editing</a>
                    </div>


                    <a href="./cloud-service.php" id="cloud-a">
                        Cloud Service
                    </a>
                    <img src="assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="cloud-dropdown">
                        <a href="google-workspace.php">Google Workspace</a>
                        <a href="web-hosting.php">Hosting</a>
                    </div>

                </div>
            </li>
            <li class="nav-border"><a href="message.php"> Founder's Message</a></li>
            <!--<li class="nav-border"><a href="case-study.php">Case Study</a></li>-->
            <li class="nav-border"><a href="blog.php">Blog</a></li>
            <li class="nav-border"><a href="team.php">Team</a></li>
            <li class="nav-border"><a href="contact">Contact</a></li>
            <li class=""><a class="get-cta-btn d-block d-md-none" href="#" style="padding:13px;" data-bs-toggle="modal"
                    data-bs-target="#getaquote">Get a
                    Quotes</a></li>
        </ul>
        <div class="contact-info d-block d-md-none">
            <div class="contact-details">
                <div class="contact-item">
                    <a href="tel:+91 8178076344">
                        <i class="fa-solid fa-phone-volume" style="padding: 2px;"></i>
                        <p class="contact-text d-inline text-white">+91 8178076344</p>
                    </a>
                </div>
                <div class="contact-item">
                    <a href="mailto:info@arawebtechnologies.com">
                        <i class="fa-regular fa-envelope" style="padding: 2px;"></i>
                        <p class="contact-text d-inline text-white">info@arawebtechnologies.com</p>
                    </a>
                </div>
            </div>
            <div class="social-icons">
                <a href="https://www.facebook.com/arawebtechnologies" target="_blank">
                    <i class="fa-brands fa-facebook-f" style="margin:0 10px;"></i>
                </a>
                <a href="https://www.linkedin.com/company/ara-web-technologies?originalSubdomain=in" target="_blank">
                    <i class="fa-brands fa-linkedin-in" style="margin:0 10px;"></i>
                </a>
                <a href="https://www.instagram.com/arawebtechnologies/" target="_blank">
                    <i class="fa-brands fa-instagram" style="margin:0 10px;"></i>
                </a>
            </div>

        </div>
        <!-- <div class="nav-indicator" aria-hidden="true"></div> -->
    </div>
    <div class="cta-container">
        <a class="get-cta-btn" type="button" data-bs-toggle="modal" data-bs-target="#getaquote">Get
            a
            Quotes</a>

    </div>
</nav>
<!-- Modal -->
<div class="modal fade " id="getaquote" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="staticBackdropLabel">Request a Quote</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form action="" method="post">
                <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Name"   required>
                </div>
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input type="tel" name="phone" class="form-control" placeholder="Phone or Whatsapp" pattern="[0-9]{10}" title="Enter 10 digit mobile number" required>
                </div>
                <div class="mb-3">
                    <select class="form-select" name="service" required>
                        <option value="" disabled selected>Select Service Type</option>
                        <option value="Digital Marketing">Digital Marketing</option>
                        <option value="Web Development">Web Development</option>
                        <option value="UI/UX Design">UI/UX Design</option>
                        <option value="App Development">App Development</option>
                        <option value="Branding">Branding</option>
                    </select>
                </div>
                <div class="mb-3">
                    <textarea name="message" class="form-control" placeholder="Message" rows="4" required></textarea>
                </div>
               
                <div class="modal-footer">
                    <button type="button" class="custom-btn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="custom-btn" name="contact-enquiry">Submit</button>
                </div> 
            </form>
            </div>
           
        </div>
    </div>
</div>