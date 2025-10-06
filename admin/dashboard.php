<?php 
session_start();
require_once 'include/db-config.php';

if (!isset($_SESSION['is_admin_logged_in']) || $_SESSION['is_admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard</title>
    <link rel="icon" href="../assets/images/favicon.png" type="image/x-icon"> <!-- Favicon link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>

<body>
    <?php
    include_once('include/header.php');
    include_once('include/sidebar.php');
    ?>
    <section class="main-content">
        <h3>Dashboard</h3>
        <div class="card-container">
           <a href="view-team.php"> <div class="card">

            <?php
                                    $team = "SELECT id FROM team";
                                    $resultTeam = mysqli_query($conn, $team);
                                    $teamCount = $resultTeam->num_rows;
                                    ?>
                <p> Team Members</p>
                <h4><?php echo $teamCount; ?></h4>
                </a>
                <img src="../assets/images/d1.svg" alt="a">
            </div>
            <a href="view-blog.php">
            <div class="card">
                <?php
                $blog = "select id from blog";
                $blogResult = mysqli_query($conn, $blog);
                $blogCount = $blogResult->num_rows;
                ?>
                <p>Blogs</p>
                <h4><?php echo $blogCount; ?></h4> </a>
                <img src="../assets/images/d2.svg" alt="">
            </div>
            <div class="card">
                <p> Case Studies</p>
                <h4>22</h4>
                <img src="../assets/images/d3.svg" alt="">
            </div>
              <a href="view-faq.php">
            <div class="card">
                <?php
            $faq = "SELECT id FROM faq";
                                    $resultTeam = mysqli_query($conn, $faq);
                                    $faqCount = $resultTeam->num_rows;
                                    ?>
                <p>Total FAQ</p>
                <h4><?php echo $faqCount; ?></h4>
                 </a>
                <img src="../assets/images/d4.svg" alt="">
            </div>
        </div>
        <div class="leads-container-info">
            <div class="leads-list-box">
                <div class="leads-box">
                    <h6>Lead ID:</h6>
                    21213
                </div>
                <div class="leads-box">
                    <h6>Lead Date:</h6>
                    16-Dec-2024
                </div>
                <div class="leads-box">
                    <h6>Closure Date:</h6>
                    16-Dec-2024
                </div>
            </div>
            <div class="contact-container">
                <div class="contact-box">
                    <h5>Customer Details:</h5>
                    <div class="user-data">
                        <div>
                            <p style="text-align: left;">Name:</p>
                            <p>Ankit</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Phone Number</p>
                            <p>852369741</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Email:</p>
                            <p>user@gmail.com</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Service:</p>
                            <p>Web Development</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Location:</p>
                            <p>Faridabad Delhi</p>
                        </div>
                        <div>
                            <p style="text-align: left;">From where here about us:</p>
                            <p>Instagram</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Message:</p>
                            <p class="read-user-msg"><span class="msg-content">Lorem ipsum dolor sit amet consectetur
                                    adipisicing elit.
                                    Sunt,
                                    cupiditate?</span> <span class="toggle-read">Read Message</span></p>
                        </div>
                    </div>

                </div>
                <div class="contact-box">
                    <h5>Customer Details:</h5>
                    <div class="user-data">
                        <div>
                            <p style="text-align: left;">Name:</p>
                            <p>Ankit</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Phone Number</p>
                            <p>852369741</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Email:</p>
                            <p>user@gmail.com</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Service:</p>
                            <p>Web Development</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Location:</p>
                            <p>Faridabad Delhi</p>
                        </div>
                        <div>
                            <p style="text-align: left;">From where here about us:</p>
                            <p>Instagram</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Message:</p>
                            <p class="read-user-msg"><span class="msg-content">Lorem ipsum dolor sit amet consectetur
                                    adipisicing elit.
                                    Sunt,
                                    cupiditate?</span> <span class="toggle-read">Read Message</span></p>
                        </div>
                    </div>

                </div>
                <div class="contact-box">
                    <h5>Customer Details:</h5>
                    <div class="user-data">
                        <div>
                            <p style="text-align: left;">Name:</p>
                            <p>Ankit</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Phone Number</p>
                            <p>852369741</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Email:</p>
                            <p>user@gmail.com</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Service:</p>
                            <p>Web Development</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Location:</p>
                            <p>Faridabad Delhi</p>
                        </div>
                        <div>
                            <p style="text-align: left;">From where here about us:</p>
                            <p>Instagram</p>
                        </div>
                        <div>
                            <p style="text-align: left;">Message:</p>
                            <p class="read-user-msg"><span class="msg-content">Lorem ipsum dolor sit amet consectetur
                                    adipisicing elit.
                                    Sunt,
                                    cupiditate?</span> <span class="toggle-read">Read Message</span></p>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    </section>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

<script src="assets/js/admin.js"></script>

</html>