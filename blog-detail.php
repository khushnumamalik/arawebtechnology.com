<?php
require_once 'admin/include/db-config.php';

//fetch blog title using slug url to display in banner
$blog_url = isset($_GET['slug']) ? $_GET['slug'] : '';
$query = $conn->prepare("SELECT * FROM blog  WHERE b_url = ?");
$query->bind_param('s', $blog_url);
$query->execute();
$result_product = $query->get_result();
$row = $result_product->fetch_assoc();

$title =$row['b_title'];
$meta_desc =$row['meta_desc'];
$canonical = $row['canonical'];
// submit comment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit-comment'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['blog-comment']);
    $blog = htmlspecialchars($_POST['blogtitle']);

   // Prepare email content
        $to = "info@arawebtechnologies.com";
        $subject = "New comment of blog from arawebtechnologies.com";
        $body = "
            <table border='1' cellpadding='5' cellspacing='0' style='border-collapse:collapse; width: 100%;'>
                <tr><th colspan='2'>Blog Comment Details</th></tr>
                <tr><td>Blog</td><td>".$blog."</td></tr>
                <tr><td>Name</td><td>".$name."</td></tr>
                <tr><td>Email</td><td>".$email."</td></tr>
                <tr><td>Message</td><td>".$message."</td></tr>
            
            </table>
        ";

        $headers = "From: no-reply@arawebtechnologies.com\r\n";
        $headers .= "Reply-To: no-reply@arawebtechnologies.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";


    if (mail($to, $subject, $body, $headers)) {
         
        echo "<script>alert('Thank You for comment us. We will back to you soon.');</script>";
    } else {
         echo "<script>alert('Sorry, there was an error sending your comment. Please try again later.');</script>";
    }
}



?>


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head.php");?>
        <link rel="icon" href="<?= BASE_URL ?>assets/images/favicon.png" type="image/x-icon">

    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/blog.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/footer.css">
</head>


<body>
    <header class="hero-container hero-container-about">
        <img src="<?= BASE_URL ?>assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        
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
       <a href="<?= BASE_URL ?>"> <img src="<?= BASE_URL ?>assets/images/araweb-logo.png" alt="Company Logo" class="logo" /></a>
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
                <img src="<?= BASE_URL ?>assets/images/araweb-logo.png" alt="Company Logo" class="logo" />
            </li>
            <!--<li class="nav-border"><a href="<?= BASE_URL ?>" class="nav-active">Home</a></li>-->
            <li class="nav-border"><a href="<?= BASE_URL ?>about.php">About Us</a></li>
            <li class="nav-border service-nav">
                <a href="service.php">Services</a>
                <img src="<?= BASE_URL ?>assets/images/angle-right.svg" alt="" width="10px;" class="caret-icon">

                <div class="service-dropdown">
                    <a href="<?= BASE_URL ?>./digital-marketing.php" id="digital-a">
                        Digital Marketing
                    </a>
                    <img src="<?= BASE_URL ?><?= BASE_URL ?>assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="digital-dropdown">
                        <a href="<?= BASE_URL ?>seo.php">Search Engine Optimization</a>
                        <a href="<?= BASE_URL ?>social-media-optimization.php">Search Media Optimization</a>
                        <a href="<?= BASE_URL ?>ppc-advertising.php">Pay Per Click(PPC)</a>
                        <a href="<?= BASE_URL ?><?= BASE_URL ?>email-marketing.php">Email Marketing</a>
                        <a href="<?= BASE_URL ?>local-business-marketing.php">Local Bussiness</a>
                    </div>

                    <a href="<?= BASE_URL ?>./web-development.php" id="web-a">
                        Web Development
                    </a>
                    <img src="<?= BASE_URL ?>assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="web-dropdown">
                        <a href="<?= BASE_URL ?>wordpress-website.php">Customise Wordpress Website</a>
                        <a href="<?= BASE_URL ?>react-website.php">Website using React</a>
                        <a href="<?= BASE_URL ?>php-website.php">Website using PHP</a>
                        <a href="<?= BASE_URL ?>laravel-website.php">Website using Laravel</a>
                    </div>
                    
                    <a href="<?= BASE_URL ?>./ui-ux-design.php" id="uiux-a">
                        UI/UX Design
                    </a>
                    <img src="<?= BASE_URL ?><?= BASE_URL ?>assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="uiux-dropdown">
                        <a href="<?= BASE_URL ?>custome-web-design.php">Web Design</a>
                        <a href="<?= BASE_URL ?>custome-mobile-app-design.php">Mobile App design</a>
                    </div>

                    <a href="<?= BASE_URL ?>./app-development.php" id="app-a">
                        App Development
                    </a>
                    <img src="<?= BASE_URL ?>assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="app-dropdown">
                        <a href="<?= BASE_URL ?>android-app-dev.php">Android App Development</a>
                        <a href="<?= BASE_URL ?>ios-app-dev.php">IOS App Development</a>
                    </div>

                    <a href="<?= BASE_URL ?>./branding.php" id="brand-a">
                        Branding
                    </a>
                    <img src="<?= BASE_URL ?>assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="brand-dropdown">
                        <a href="<?= BASE_URL ?>graphic-design.php">Graphic Designing</a>
                        <a href="<?= BASE_URL ?>logo-design.php">Logo Designing</a>
                        <a href="<?= BASE_URL ?>video-editing.php">Video Editing</a>
                    </div>


                    <a href="<?= BASE_URL ?>./cloud-service.php" id="cloud-a">
                        Cloud Service
                    </a>
                    <img src="<?= BASE_URL ?>assets/images/angle-right.svg" alt="" width="10px;" class="sub-caret-icon">
                    <div class="sub-service-dropdown" id="cloud-dropdown">
                        <a href="<?= BASE_URL ?>google-workspace.php">Google Workspace</a>
                        <a href="<?= BASE_URL ?><?= BASE_URL ?>web-hosting.php">Hosting</a>
                    </div>

                </div>
            </li>
            <li class="nav-border"><a href="<?= BASE_URL ?>message.php">Director's Message</a></li>
            <li class="nav-border"><a href="<?= BASE_URL ?>blog.php">Blog</a></li>
            <li class="nav-border"><a href="<?= BASE_URL ?><?= BASE_URL ?>team.php">Team</a></li>
            <li class="nav-border"><a href="<?= BASE_URL ?>contact.php">Contact</a></li>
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
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Request a Quote</h1>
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

        <div class="about-heading">
            <h1>Blog Detail</h1>
            <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="<?= BASE_URL ?>blog.php" class="first-home">Blog</a> /
                <span class="about-tag-a"><?= $row['b_title']; ?></span>
            </div>
          
        </div>
    </header>


    <!-- Services container -->
    <section class="blog-container">
        <div class="blog-filter">
            <!-- <div class="search-box visually-hidden">
                <form action="" method="get">
                    <input type="text" placeholder="Search Here...">
                    <button class="d-none d-md-block"> Search</button>
                    <button class="d-block d-md-none"><img src="assets/images/search-icon.svg" alt=""></button>
                </form>
            </div> -->
            <div class="category-mob d-block d-sm-none" id="filter-btn">
                Filter <img src="<?= BASE_URL ?>assets/images/filter.svg" alt="" id="filter-icon">
            </div>
            <div class="blog-category category-popup d-none d-sm-block" id="category-popup">
                <h3>Blog Categories</h3>
                 <ul>

                    <li><a href="<?= BASE_URL ?>blog.php?cat=web-development" class="category-filter"
                            data-category="web-development">Website
                            Development
                            <span>
                               <?php
                                $blog = "select id from blog where b_category='Web Development'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                
                            </span></a></li>
                    <li><a href="<?= BASE_URL ?>blog.php?cat=digital-marketing" class="category-filter"
                            data-category="digital-marketing">Digital Marketing 
                            <span>
                                 <?php
                                $blog = "select id from blog where b_category='Digital Marketing'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                
                            </span></a></li>
                    <li><a href="<?= BASE_URL ?>blog.php?cat=ui-ux-design" class="category-filter" data-category="ui-ux-design">UI/UX
                            Design 
                            <span>
                                <?php
                                $blog = "select id from blog where b_category='UI/UX Design'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                
                            </span></a></li>
                    <li><a href="<?= BASE_URL ?>blog.php?cat=app-development" class="category-filter"
                            data-category="app-development">App Development <span>
                                  <?php
                                $blog = "select id from blog where b_category='App Development'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                </span></a>
                    </li>
                    <li><a href="<?= BASE_URL ?>blog.php?cat=branding" class="category-filter" data-category="branding">Branding <span>
                                 <?php
                                $blog = "select id from blog where b_category='Cloud Service'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                
                                </span></a></li>
                    <li><a href="<?= BASE_URL ?>blog.php?cat=cloud-service" class="category-filter" data-category="cloud-service">Cloud Service <span>
                                  <?php
                                $blog = "select id from blog where b_category='Cloud Service'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                </span></a></li>
                </ul>
            </div>
            <div class="related-blog d-none d-sm-block">
                <h3>Recent Posts</h3>
                <div class="related-blog-box">
                    <div class="img-related-blog">
                        <img src="<?= BASE_URL ?>assets/images/b1.png" alt="">
                    </div>
                    <p class="related-blog-date">December 5,2024</p>
                    <h4>Digital Marketing</h4>
                </div>
                <div class="related-blog-box">
                    <div class="img-related-blog">
                        <img src="<?= BASE_URL ?>assets/images/b2.png" alt="">
                    </div>
                    <p class="related-blog-date">December 5,2024</p>
                    <h4>Digital Marketing</h4>
                </div>
                <div class="related-blog-box">
                    <div class="img-related-blog">
                        <img src="<?= BASE_URL ?>assets/images/b3.png" alt="">
                    </div>
                    <p class="related-blog-date">December 5,2024</p>
                    <h4>Digital Marketing</h4>
                </div>
            </div>
            <!--<div class="blog-tag d-none d-sm-block mb-3">-->
            <!--    <h3>Tags</h3>-->
            <!--    <div class="blog-tag-box">-->
            <!--        <div class="tag-link">Design</div>-->
            <!--        <div class="tag-link">App Development</div>-->
            <!--        <div class="tag-link">Web Development</div>-->
            <!--        <div class="tag-link">Branding</div>-->
            <!--        <div class="tag-link">UI/UX Design</div>-->
            <!--        <div class="tag-link">Digital Marketing</div>-->
            <!--    </div>-->
            <!--</div>-->
        </div>
        <div class="blog-detail-container">
            <?php
            $slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';

            if (!empty($slug)) {
                // SQL query to fetch blog details
                $sql = "SELECT * FROM blog WHERE b_url = '$slug'";
                $result = $conn->query($sql);
                if ($result->num_rows == 1) {
                    $row = $result->fetch_assoc();
                    ?>

                    <!-- blog banner img -->
<div class="blog-dtl-img">
    <img src="/<?= htmlspecialchars(ltrim(str_replace('../', '', $row['banner_img']), '/')) ?>"
         alt="<?= htmlspecialchars($row['img_alt']) ?>" 
         loading="lazy">
</div>

                    <!-- blog post time -->
                    <div class="date-time-blog">
                        <p><?= date("F j, Y", strtotime($row['created_date'])); ?></p>
                        <p>3 min read</p>
                    </div>
                    <!-- blog title -->
                    <h2 id="blog-heading-dtl"><?= htmlspecialchars($row['b_title']) ?></h2>

                    <!-- blog short desc -->
                    <p><?= htmlspecialchars($row['short_desc']) ?>
                    </p>
                    <br>
                    <!-- <h4 class="blog-subheading">The Rise of Intelligent Solutions</h4> -->
                    <?php
                    // break paragraph desc into 3 chunk to display in paragraph
                    $paragraps = preg_split('/(?<!\w\.\w.)(?<![A-Z][a-z]\.)(?<=\.|\?)\s/', htmlspecialchars($row['b_desc']));
                    $chunk1 = '';
                    $chunk2 = '';
                    $chunk3 = '';
                    if (count($paragraps) >= 4) {
                        // First chunk (first 5 sentences)
                        $chunk1 = implode(' ', array_slice($paragraps, 0, 4));

                        // Second chunk (next 5 sentences)
                        $chunk2 = implode(' ', array_slice($paragraps, 4, 8));

                        // Third chunk (remaining sentences)
                        $chunk3 = implode(' ', array_slice($paragraps, 8));
                    }
                    ?>
                    <p> <?= $chunk1 ?> </p>

                    <!-- blog additional banner img -->
                    <?php if (isset($row['add_img1']) != null) { ?>
                        <div class="blog-sub-img">
                            <img src="/<?= htmlspecialchars(str_replace('../', '', $row['add_img1'])) ?>"
                                alt="<?= htmlspecialchars($row['img_alt']) ?>" loading="lazy">
                        </div>
                    <?php } ?>

                    <p> <?= $chunk2 ?> </p>
                    <div class="blog-sub-img2">
                        <?php if (isset($row['add_img2']) != null) { ?>
                            <div class="blog-sub-img-2a">
                                <img src="/<?= htmlspecialchars(str_replace('../', '', $row['add_img2'])) ?>"
                                    alt="<?= htmlspecialchars($row['img_alt']) ?>" loading="lazy">
                            </div>
                        <?php }
                        if (isset($row['add_img3']) != null) {
                            ?>
                            <div class="blog-sub-img-2a">
                                <img src="/<?= htmlspecialchars(str_replace('../', '', $row['add_img3'])) ?>"
                                    alt="<?= htmlspecialchars($row['img_alt']) ?>" loading="lazy">
                            </div>
                        <?php } ?>
                    </div>
                    <p> <?= $chunk3 ?> </p>
                    <?php
                } else {
                    echo "No blog found for the given slug.";
                }
            }
            // Close the connection
            $conn->close();
            ?>

            <div class="blog-comment-box">
                <h4>Leave a comment</h4>
                <p>If you have any questions or would like to book a session please contact us.</p>
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-sm-6 col-12">
                            <input type="text" placeholder="Name*" name="name" required>

                        </div>
                        <div class="col-sm-6 col-12">
                            <input type="email" placeholder="Email*" name="email" required>
                            <input type="hidden" name="blogtitle" value="<?= $row['b_title']; ?>">
                        </div>
                        <div class="col-12">

                            <textarea name="blog-comment" id="" placeholder="Message*" rows="4" required></textarea>
                        </div>
                    </div>
                    <button name="submit-comment" type="submit">Submit</button>
                </form>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <style>
    a:hover{
        color:#ffa800;
    }
</style>

<section class="footer-container mx-container">
    <div class="footer-inner-container">
        <div class="footer-desc custom-width-12">
           <a href="<?= BASE_URL ?>"> <img src="<?= BASE_URL ?>assets/images/araweb-logo.png" alt="" style="margin-left:-5px" width="158px"></a>
            <p>Our action plan is focused and planned. We are result oriented organization</p>
            <p class="footer-heading follow-hd">Follow Us on</p>
            <div class="follow-links-footer">
                <a href="https://www.linkedin.com/company/ara-web-technologies?originalSubdomain=in" target="_blank">
                    <i class="fa-brands fa-linkedin-in"></i>
                </a>
                <a href="https://www.facebook.com/arawebtechnologies" target="_blank">
                    <i class="fa-brands fa-facebook-f" style="margin:0 7px;"></i>
                </a>

                <a href="https://www.instagram.com/arawebtechnologies/" target="_blank">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>
        </div>
        <div class="footer-quick-links custom-width-12">
            <p class="footer-heading">Quick Links</p>
            <ul>
                <!--<li><a href="<?= BASE_URL ?>">Home</a></li>-->
                <li><a href="<?= BASE_URL ?>about.php">About Us</a></li>
                <li><a href="<?= BASE_URL ?>service.php">Services</a></li>
                <li><a href="<?= BASE_URL ?>message.php">Director's Message</a></li>
                <li><a href="<?= BASE_URL ?>blog.php">Blog</a></li>
                <li><a href="<?= BASE_URL ?>team.php">Team</a></li>
                <li><a href="<?= BASE_URL ?>contact.php">Contact Us</a></li>
            </ul>
        </div>
        <div class="footer-services">
            <p class="footer-heading">Services</p>
            <ul>
                <li><a href="<?= BASE_URL ?>digital-marketing.php">Digital Marketing</a></li>
                <li><a href="<?= BASE_URL ?>web-development.php">Web Development</a></li>
                <li><a href="<?= BASE_URL ?>ui-ux-design.php"> UI/UX Design</a></li>
                <li><a href="<?= BASE_URL ?>app-development.php"> App Development</a></li>
                <li><a href="<?= BASE_URL ?>branding.php"> Branding</a></li>
                <li><a href="<?= BASE_URL ?>cloud-service.php">Cloud Service</a></li>
            </ul>
        </div>
        <div class="footer-contact custom-width-12">
            <p class="footer-heading">Contact Us</p>
            <ul>
                <li>
                    <a href="tel:+918178076344"><i class="fa-solid fa-phone"></i>
                    <span style="display:inline-block;">+91 8178076344</span></a>
                </li>

                <li>
                    <a href="mailto:info@arawebtechnologies.com">
                        <i class=" fa-regular fa-envelope"></i>
                    
                    <span style="display:inline-block;">info@arawebtechnologies.com</span></a>
                </li>
                <li>
                    <a href="mailto:info@arawebtechnologies.com">
                        <i class="fa-solid fa-location-dot"></i>
                    </a>
                    <p style="display:inline;">Scf-1 second floor ashoka enclave part 2 sector 31,
                        faridabad, Haryana
                    </p>
                </li>
            </ul>
        </div>
    </div>
    <hr>
    <div class="footer-terms">
        <p> <a href="<?= BASE_URL ?>"> Ara web technologies </a> <?= date("Y"); ?> © All right reserved.</p>
        <p><a href="<?= BASE_URL ?>terms-conditions.php">Terms & Conditions.</a> &nbsp;&nbsp;<a href="privacy-policy.php" >  Privacy & Policy.</a></p>
    </div>

</section>




</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="<?= BASE_URL ?>assets/js/custom.js"></script>
<script src="<?= BASE_URL ?>assets/js/common.js"></script>
<script>
    document.getElementById('filter-btn').addEventListener('click', function (event) {
        var popup = document.getElementById('category-popup');
        var icon = document.getElementById('filter-icon');

        popup.classList.toggle('d-none'); // Toggle the visibility of the popup
        popup.classList.toggle('show'); // Add show class for transition

        // Change icon based on popup state
        if (popup.classList.contains('show')) {
            icon.src = "<?= BASE_URL ?>assets/images/down-arow-filter.svg"; // Change to arrow up icon
        } else {
            icon.src = "<?= BASE_URL ?>assets/images/filter.svg"; // Change back to filter icon
        }

        // Prevent the click event from bubbling up to the document
        event.stopPropagation();
    });

    // Close the popup when clicking outside of it
    document.addEventListener('click', function (event) {
        var popup = document.getElementById('category-popup');
        var filterBtn = document.getElementById('filter-btn');

        if (!popup.contains(event.target) && !filterBtn.contains(event.target)) {
            popup.classList.add('d-none'); // Hide the popup
            popup.classList.remove('show'); // Remove show class
            var icon = document.getElementById('filter-icon');
            icon.src = "<?= BASE_URL ?>assets/images/filter.svg"; // Change back to filter icon
        }
    });

    // filter the category using php
    document.addEventListener('DOMContentLoaded', function () {

        const urlParams = new URLSearchParams(window.location.search);
        const currentCategory = urlParams.get('cat');

        document.querySelectorAll('.category-filter').forEach(function (link) {
            const category = link.getAttribute('data-category');

            // Check if the category matches the currentCategory in the URL
            if (category === currentCategory) {
                link.classList.add('active');
                link.querySelector('span').style.color = "#fff";

            }

            // Add click event to update URL and redirect
            link.addEventListener('click', function (event) {
                event.preventDefault();

                // Redirect with updated category filter
                const url = "blog.php" + '?cat=' + category;
                window.location.href = url;
            });
        });
    });


</script>

</html>