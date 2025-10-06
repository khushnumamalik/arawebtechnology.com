<?php
require_once 'admin/include/db-config.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Araweb | About</title>
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon"> <!-- Favicon link -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/case_study.css">
    <link rel="stylesheet" href="assets/css/footer.css">
</head>


<body>
    <header class="hero-container hero-container-about">
        <img src="assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        <?php include_once('include/nav_header.php'); ?>

        <div class="about-heading">
            <h1>Case Study</h1>
            <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="case-study1.php" class="about-tag-a">Case Study</a>
            </div>
          
        </div>
    </header>

    <div class="case-header">
        <h2>Let's Dive Into Our Creative Showcase</h2>
        <p>A showcase of our most inspiring projects. Each one is a journey of innovation,passion, and bold creativity.
        </p>
    </div>
    <!-- Model that is case study detail page  data will goes throgh backend db-->
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class=" modal-dialog modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="case-banner-img">
                        <img src="assets/images/creative1.webp" alt="">
                    </div>
                    <div class="project-details">
                        <div class="case-category ">
                            <h4 class="project-cat">Category</h4>
                            <div class="project-name">Web Development</div>

                        </div>
                        <div class="case-category">
                            <h4 class="project-cat">Client</h4>
                            <div class="project-name">Niox Xiox</div>
                        </div>
                        <div class="case-category">
                            <h4 class="project-cat">Timeframe</h4>
                            <div class="project-name">2 Months</div>
                        </div>
                        <div class="case-category">
                            <h4 class="project-cat">Website</h4>
                            <div class="project-name">www.niox.com</div>
                        </div>
                    </div>
                    <hr class="mt-0 mb-4" style="opacity:1;">
                    <h1>Shopify Responsive Website Design</h1>
                    <div class="project-content">
                        <h2>Project Overview</h2>
                        <p>Unveil a world of creativity, strategy, and technology as we offer a spectrum of services
                            tailored to elevate your brand’s presence. From captivating design to strategic insights,
                            we’re here to craft experiences that leave a lasting impact. Unveil a world of creativity,
                            strategy, and technology as we offer a spectrum of services tailored to elevate your brand’s
                            presence. From captivating design to strategic insights, we’re here to craft experiences
                            that leave a lasting impact.</p>
                    </div>
                    <div class="d-flex project-container">
                        <div class="project-objective ">
                            <h3>Project Objective</h3>
                            <p>Once the client brief is received, the creative team conducts thorough research and
                                analysis. This includes market research, competitor analysis, and audience demographics.
                                The goal is to gather insights that will inform the creative direction and strategy.</p>
                        </div>
                        <div class="project-solution">
                            <h3>The Solution</h3>
                            <p>Once the client brief is received, the creative team conducts thorough research and
                                analysis. This includes market research, competitor analysis, and audience demographics.
                                The goal is to gather insights that will inform the creative direction and strategy.</p>
                        </div>

                    </div>
                    <div class="project-img-cont d-flex">
                        <div class="sub-img1">
                            <img src="assets/images/creative1.webp" alt="">
                        </div>
                        <div class="sub-img1">
                            <div class="sub-img2">
                                <img src="assets/images/creative1.webp" alt="">
                            </div>
                            <div class="sub-img2">
                                <img src="assets/images/creative1.webp" alt="">
                            </div>
                        </div>
                    </div>

                    <!-- project require -->
                    <div class="project-req">
                        <h2>Project Requirement:</h2>
                        <div class="require-list-box d-flex">
                            <div class="require-list  ">
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-10">Requirement Analysis</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Site Architecture</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">UI/UX Design</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Responsive Design</p>
                                </div>
                            </div>
                            <div class="require-list  ">
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Frontend Development</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Backend Development</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Database Integration</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">API Integration</p>
                                </div>
                            </div>
                            <div class="require-list  ">
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Security Measure</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Security Measure</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Testing and QA</p>
                                </div>
                                <div class="req-list-item  ">
                                    <img src="assets/images/check2.svg" alt="">
                                    <p class="col-11">Deployment and Monitoring</p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="d-flex project-container">
                        <div class="project-objective">
                            <h3>The Challenges</h3>
                            <p>Unveil a world of creativity, strategy, and technology as we offer a spectrum of services
                                tailored to elevate your brand’s presence. From captivating design to strategic
                                insights, we’re here to craft experiences that leave a lasting impact. Unveil a world of
                                creativity, strategy, and technology as we offer a spectrum of services tailored to
                                elevate your brand’s presence.</p>
                        </div>
                        <div class="project-solution ">
                            <h3>The Result</h3>
                            <p>Unveil a world of creativity, strategy, and technology as we offer a spectrum of services
                                tailored to elevate your brand's presence. From captivating design to strategic
                                insights, we're here to craft experiences that leave a lasting impact. Unveil a world of
                                creativity, strategy, and technology as we offer a spectrum of services tailored to
                                elevate your brand's presence.</p>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="custom-btn" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End model -->

    <!-- List all case study -->
    <section class="case-container">
        <div class="case-box">
            <div class="case-img"><img src="assets/images/creative1.webp" alt=""></div>
            <div class="case-content">
                <h2 class="case-heading">Shopify Responsive Website Design</h2>
                <p>Unveil a world of creativity, strategy, and technology as we offer a spectrum of services tailored to
                    elevate your brand's presence.</p>
                <a href="" class="custom-btn" type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    Details
                </a>
                <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop">
                    Launch
                </button> -->
            </div>
        </div>
        <div class="case-box">
            <div class="case-img"><img src="assets/images/creative1.webp" alt=""></div>
            <div class="case-content">
                <h2 class="case-heading">Shopify Responsive Website Design</h2>
                <p>Unveil a world of creativity, strategy, and technology as we offer a spectrum of services tailored to
                    elevate your brand's presence.</p>
                <a href="" class="custom-btn">
                    Details
                </a>
            </div>
        </div>
        <div class="case-box">
            <div class="case-img"><img src="assets/images/creative1.webp" alt=""></div>
            <div class="case-content">
                <h2 class="case-heading">Shopify Responsive Website Design</h2>
                <p>Unveil a world of creativity, strategy, and technology as we offer a spectrum of services tailored to
                    elevate your brand's presence.</p>
                <a href="" class="custom-btn">
                    Details
                </a>
            </div>
        </div>
    </section>
    <!-- Model  -->

    <!-- Footer -->
    <?php include_once('include/footer.php') ?>




</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/common.js"></script>


</html>