<?php
require_once 'admin/include/db-config.php';
$title = "Team Ara We Technologies";
$meta_desc = "Get to know the talented minds shaping digital excellence at Ara Web Technologies";
$canonical = "https://arawebtechnologies.com/team.php";
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <?php include("include/head.php");?>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/team.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <style>
       
    </style>
</head>

<body>
    <header class="hero-container hero-container-about">
        <img src="assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        <?php include_once('include/nav_header.php'); ?>

        <div class="about-heading">
            <h1>Our Team</h1>
            <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="team.php" class="about-tag-a">Our Team</a>
            </div>
         
        </div>
    </header>

    <section class="team-container">
        <?php
        $sql = "SELECT * FROM team";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                ?>
                <div class="member-box">
                    <div class="member-thumbnail"><img src="<?= htmlspecialchars(str_replace('../', '', $row['member_img'])) ?>"
                            alt="<?= htmlspecialchars($row['img_alt']) ?>">
                    </div>
                    <div class="team-pg-degination">
                        <h4 class="team-name"><?= htmlspecialchars($row['member_name']) ?></h4>
                        <h5 class="team-position"><?= htmlspecialchars($row['member_designation']) ?></h5>
                    </div>
                </div>
                <?php
            }
        }

        $conn->close();
        ?>

    </section>

    <!-- Footer -->
    <?php include_once('include/footer.php') ?>




</body>
<script src=" https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/common.js"></script>


</html>