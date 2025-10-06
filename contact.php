<?php
require_once 'admin/include/db-config.php';
$title = "Get in Touch with Ara Web Technologies ";
$meta_desc = "Have questions on your digital journey? Contact Ara Web Technologies today. Whether it's inquiries or consultations, our team is ready to assist.";
$canonical = "https://arawebtechnologies.com/contact";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['formContact'])) {
    // Retrieve form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $service = htmlspecialchars($_POST['service']);
    $about = htmlspecialchars($_POST['about']);
    $location = htmlspecialchars($_POST['location']);
    $message = htmlspecialchars($_POST['message']);

   // Prepare email content
        $to = "info@arawebtechnologies.com";
        $subject = "New contact detail from arawebtechnologies.com";
        $body = "
            <table border='1' cellpadding='5' cellspacing='0' style='border-collapse:collapse; width: 100%;'>
                <tr><th colspan='2'>Contact Details</th></tr>
                <tr><td>Name</td><td>".$name."</td></tr>
                <tr><td>Email</td><td>".$email."</td></tr>
                <tr><td>Phone</td><td>".$phone."</td></tr>
                <tr><td>Service Type</td><td>".$service."</td></tr>
                <tr><td>How here about us</td><td>".$about."</td></tr>
                <tr><td>Message</td><td>".$message."</td></tr>
            </table>
        ";

        $headers = "From: no-reply@arawebtechnologies.com\r\n";
        $headers .= "Reply-To: no-reply@arawebtechnologies.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    // Send email
    if (mail($to, $subject, $body, $headers)) {
        // echo "Thank you for your message. We will get back to you shortly.";
           header("Location: contact.php?success=1");
    } else {
        // echo "Sorry, there was an error sending your message. Please try again later.";
          header("Location: contact.php?success=1");
    }
}



    if (isset($_GET['success']) && $_GET['success'] == 1) {
         echo "<script>
             alert('Thank You for contact us. We will back to you soon.');
        
             history.replaceState(null, null, window.location.pathname);
        </script>";
    }
    if (isset($_GET['error']) && $_GET['error'] == 1) {
       echo "<script>
        alert('There was an error sending your contact. Please try again.');
      
        history.replaceState(null, null, window.location.pathname);
         </script>";

    }
  
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head.php");?>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/contact.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <style>
       
    </style>
</head>


<body>
    <header class="hero-container hero-container-about">
        <img src="assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        <?php include_once('include/nav_header.php'); ?>

        <div class="about-heading">
            <h1>Contact Us</h1>
                     <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="contact.php" class="about-tag-a">Contact Us</a>
            </div>
         
        </div>
    </header>

    <!-- contact-head-sec -->
    <section class="contact-head-sec">
        <h3>Our Headquarters Location</h3>
        <div class="contact-container">
            <div class="contact-box">
                <img src="assets/images/location.svg" alt="">
                <h3>Company Address</h3>
                <p>Scf-1 second floor ashoka enclave part 2 sector 37,faridabad</p>
            </div>
            <div class="contact-box">
                <a href="tel:+918178076344" style="color:inherit;">
                    <img src="assets/images/calls.svg" alt="">
                    <h3>Call Us</h3>
                    <p>+918178076344</p>
                </a>

            </div>
            <div class="contact-box">
                <a href="mailto:info@arawebtechnologies.com" style="color:inherit;">
                    <img src="assets/images/email.svg" alt="">
                    <h3>Mail Us</h3>
                    <p>info@arawebtechnologies.com</p>
                </a>
            </div>
        </div>
    </section>
    <section class="contct-form-container">
        <div class="contct-form-box">
            <form action="" id="formContact" method="POST">
                <div class="row">
                    <div class="col-sm-6 col-12 mb-4">
                        <input type="text" placeholder="Name*" name="name" class="form-control" required>

                    </div>
                    <div class="col-sm-6 col-12  mb-4">
                        <input type="text" placeholder="Email*" name="email" class="form-control" required>
                    </div>
                    <div class="col-sm-6 col-12  mb-4">
                        <input type="tel" placeholder="Phone or Whatsapp*" name="phone" class="form-control" pattern="[0-9]{10}" title="Enter 10 digit mobile number" required>
                    </div>
                    <div class="col-sm-6 col-12  mb-4">
                        <select class="form-select" name="service" required>
                            <option selected disable value="" disable>Select Service Type</option>
                            <option value="Digital marketing">Digital marketing</option>
                            <option value="Web Development">Web Development</option>
                            <option value="UI/UX Design">UI/UX Design</option>
                            <option value="App Development">App Development</option>
                            <option value="Branding">Branding</option>
                            <option value="Cloud Service">Cloud Service</option>
                        </select>
                    </div>
                    <div class="col-sm-6 col-12  mb-4">
                        <select class="form-select" name="about" aria-label="Default select example" required>
                            <option selected disable value="">How did you hear about us</option>
                            <option value="Instagram">Instagram</option>
                            <option value="Facebook">Facebook</option>
                            <option value="Friends">Friends</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    <div class="col-sm-6 col-12  mb-4">
                        <input type="text" placeholder="Your Location*" name="location" class="form-control" required>
                    </div>
                    <div class="col-12  mb-4">
                        <textarea  id="" name="message" placeholder="Message*" rows="6"
                            class="form-control" required></textarea>
                    </div>
                </div>
                <button type="submit" role="button" id="submit-contact-btn" name="formContact">Get Connected</button>
            </form>
        </div>
        <div class="contact-quote">
            <h3>Say Hi!</h3>
            <p>Have any Query ? Connect with us for all your Digital Problems!</p>
            <div><img src="assets/images/contact-hi.webp" alt=""></div>
            <h4>Interrogation</h4>
            <a href="mailto:info@arawebtechnologies.com"">
                info@arawebtechnologies.com
            </a>
            <div class=" social-icons">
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
    </section>

    <h2 id="branch-heading">
        Our Branch Office Locations
    </h2>
   
    <section class="branch-map">
        <div class="branch-box">
            <div class="branch-box-item"
                data-map="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d26514.734207499223!2d150.9137573743164!3d-33.8292956!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b1297fdc46530b9%3A0xf8c0fa16bec8ce94!2sAustralia%20Post%20-%20Greystanes%20LPO!5e0!3m2!1sen!2sin!4v1735627928169!5m2!1sen!2sin">
                <div class="branch-img"><img src="assets/images/office/building1.webp" alt="" width="100" height=""></div>
                <div class="branch-name">
                    <h4>Australia Branch</h4>
                    <p>PO BOX 5019 Greystanes NSW 2145, Australia</p>
                </div>
            </div>
            <div class="branch-box-item"
                data-map="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d231243.33154267605!2d55.08513000974405!3d25.095867199758633!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f42d5cd070fdb%3A0x291957c5950d16ce!2sEmirates%20Post%20-%20Dubai%20Central%20Post%20Office!5e0!3m2!1sen!2sin!4v1735627841058!5m2!1sen!2sin"">
                <div class="branch-img"><img src="assets/images/office/building2.webp" alt="" width="100" height="100"></div>
                <div class="branch-name">
                    <h4>Dubai Branch</h4>
                    <p>P.O Box No. 62846, Dubai U.A.E</p>
                </div>
            </div>
            <div class="branch-box-item"
                data-map="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3507.2129243805457!2d77.30806907958984!3d28.47313362880073!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce714dd6c606d%3A0x3efaf878c844f16b!2sA-2%2C%20Palla%202%2C%20Palla%202%20Village%2C%20Sector%2036%2C%20Faridabad%2C%20Haryana%20121010!5e0!3m2!1sen!2sin!4v1735627553012!5m2!1sen!2sin">
                <div class="branch-img"><img src="assets/images/office/building3.webp" alt="" width="100" height="100"></div>
                <div class="branch-name">
                    <h4>India Branch 1</h4>
                    <p> Scf-1 second floor ashoka enclave part 2 sector 37,faridabad</p>
                </div>
            </div>
            <div class="branch-box-item"
                data-map="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3504.691802260631!2d77.24906287500527!3d28.54898198787073!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce3cf817b97d3%3A0x82547da0dbe99f0f!2sGoverdhan%20Building!5e0!3m2!1sen!2sin!4v1735627720682!5m2!1sen!2sin">
                <div class="branch-img"><img src="assets/images/office/building4.webp" alt="" width="100" height="100"></div>
                <div class="branch-name">
                    <h4>India Branch 2</h4>
                    <p>506 , goverdhan building, Nehru Place, New Delhi, 110019</p>
                </div>
            </div>
        </div>
        <div class="map-container"></div>
    </section>

    <section class="contact-thought">
        <div class="">
            Seeking Help? Let's Talk
        </div>
        <a href="#formContact" class="custom-btn">Get In Touch</a>
    </section>

    <!-- Footer -->
    <?php include_once('include/footer.php') ?>




</body>
<script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/common.js"></script>
<script>
    const locations = document.querySelectorAll('.branch-box-item');
    const mapContainer = document.querySelector('.map-container');

    function activateLocation(location) {
        // Remove "active" class from all locations
        locations.forEach(loc => loc.classList.remove('active'));

        // Add "active" class to the clicked location
        location.classList.add('active');

        // Get the map URL from data-map attribute
        const mapUrl = location.getAttribute('data-map');

        // Remove existing iframe if present
        mapContainer.innerHTML = '';

        // Create and append iframe
        const iframe = document.createElement('iframe');
        iframe.src = mapUrl;
        mapContainer.appendChild(iframe);
    }

    // Initialize first location on page load
    window.onload = () => {
        activateLocation(locations[0]); // Activate the first location by default
    };

    // Add click event to each location
    locations.forEach(location => {
        location.addEventListener('click', () => {
            activateLocation(location);
        });
    });
</script>

</html>