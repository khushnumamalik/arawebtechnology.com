<?php
require_once 'admin/include/db-config.php';

// Search blog
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $searchInput = trim($conn->real_escape_string($_POST['search']));

    $category_filter = isset($_GET['cat']) ? $_GET['cat'] : '';
    $formatted_category = ucwords(str_replace('-', ' ', $category_filter));
    $formatted_category = $conn->real_escape_string($formatted_category); // Using $conn->real_escape_string
    if ($formatted_category == 'Ui Ux Design') {
        $formatted_category = 'UI/UX Design';
    }
    if (!empty($category_filter)) {


        $searchTerm = '%' . $searchInput . '%';

        if (!empty($searchInput)) {
            $sql = "SELECT * FROM blog 
                    WHERE (b_title LIKE ? 
                    OR b_desc LIKE ? 
                    OR short_desc LIKE ?) 
                    AND b_category = ? ORDER BY id desc";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param('ssss', $searchTerm, $searchTerm, $searchTerm, $formatted_category);
        }

    } else if (empty($category_filter)) {

        if (!empty($searchInput)) {
            $sql = "SELECT * FROM blog WHERE b_title LIKE ? OR b_desc LIKE ? OR short_desc LIKE ? ORDER BY id desc";
            $stmt = $conn->prepare($sql);
            $searchTerm = '%' . $searchInput . '%';
            $stmt->bind_param('sss', $searchTerm, $searchTerm, $searchTerm);
        } else if (empty($searchInput)) {
            $sql = "SELECT * FROM blog ORDER BY id desc";
            $stmt = $conn->prepare($sql);
        }
    } else if (!empty($category_filter) and empty($searchInput)) {

        $sql = "SELECT * FROM blog WHERE b_category = ? ORDER BY id desc";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('s', $formatted_category);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $output = '';
        while ($row = $result->fetch_assoc()) {
            $desc = substr($row['b_desc'], 0, 50);
            $cat_url = $row['b_category']; // Ensure this variable is set properly

            $output .= '
            <div class="blog-box">
                <a href="blog-detail.php?cat=' . urlencode($cat_url) . '&slug=' . urlencode($row['b_url']) . '" style="text-decoration: none; color: inherit;">
                    <div class="blog-img">
                        <img src="' . htmlspecialchars(str_replace("../", "", $row['thumb_img'])) . '" alt="' . htmlspecialchars($row['img_alt']) . '">
                    </div>
                    <h3 class="blog-heading">' . htmlspecialchars($row['b_title']) . '</h3>
                    <p class="blog-content">' . htmlspecialchars($desc) . '...</p>
                    <p class="blog-date">' . date("F j, Y", strtotime($row['created_date'])) . '</p>
                </a>
            </div>';
        }
        echo json_encode(['success' => true, 'html' => $output]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No Blog found.']);
    }

    $stmt->close();
    $conn->close();
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <?php include("include/head.php");?>

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/blog.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <style>
        .blog-box{
            height:unset;
        }
    </style>
</head>
 
<body>
    <header class="hero-container hero-container-about">
        <img src="assets/images/about-bg.png" alt="" height="392" class="hero-background" />

        <?php include_once('include/nav_header.php'); ?>

        <div class="about-heading">
            <h1>Blog</h1>
            <div>
                <span><a href="<?= BASE_URL ?>" class="first-home"> Home </a>/ </span>
                <a href="blog.php" class="about-tag-a">Blog</a>
            </div>
           
        </div>
    </header>


    <!-- Services container -->
    <section class="blog-container">
        <div class="blog-filter">
            <div class="search-box">
                <form action="" method="get">
                    <input type="text" placeholder="Search Here..." id="search_blog_pg">
                    <button class="d-none d-md-block"> Search</button>
                    <button class="d-block d-md-none"><img src="assets/images/search-icon.svg" alt=""></button>
                </form>
            </div>
            <div class="category-mob d-block d-sm-none" id="filter-btn">
                Filter <img src="assets/images/filter.svg" alt="" id="filter-icon">
            </div>
            <div class="blog-category category-popup d-none d-sm-block" id="category-popup">
                <h3>Blog Categories</h3>
                <ul>

                    <li><a href="blog.php?cat=web-development" class="category-filter"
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
                    <li><a href="blog.php?cat=digital-marketing" class="category-filter"
                            data-category="digital-marketing">Digital Marketing 
                            <span>
                                 <?php
                                $blog = "select id from blog where b_category='Digital Marketing'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                
                            </span></a></li>
                    <li><a href="blog.php?cat=ui-ux-design" class="category-filter" data-category="ui-ux-design">UI/UX
                            Design 
                            <span>
                                <?php
                                $blog = "select id from blog where b_category='UI/UX Design'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                
                            </span></a></li>
                    <li><a href="blog.php?cat=app-development" class="category-filter"
                            data-category="app-development">App Development <span>
                                  <?php
                                $blog = "select id from blog where b_category='App Development'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                </span></a>
                    </li>
                    <li><a href="blog.php?cat=branding" class="category-filter" data-category="branding">Branding <span>
                                 <?php
                                $blog = "select id from blog where b_category='Cloud Service'";
                                $blogResult = mysqli_query($conn, $blog);
                                $blogCount = $blogResult->num_rows;
                                echo  '('.$blogCount.')';
                                ?>  
                                
                                </span></a></li>
                    <li><a href="blog.php?cat=cloud-service" class="category-filter" data-category="cloud-service">Cloud Service <span>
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
                <?php
                $category_filter = isset($_GET['cat']) ? $_GET['cat'] : '';
                if ($category_filter) {
                    $formatted_category = ucwords(str_replace('-', ' ', $category_filter));
                    // Fetch blogs based on category
                    $formatted_category = mysqli_real_escape_string($conn, $formatted_category);
                    if ($formatted_category == 'Ui Ux Design')
                        $formatted_category = 'UI/UX Design';

                    $sql = "SELECT * FROM blog WHERE b_category = '$formatted_category' ORDER BY RAND() LIMIT 3";

                } else {
                    // Fetch all blogs by default
                    $sql = "SELECT * FROM blog ORDER BY RAND() LIMIT 3";
                }
                $relatdresult = $conn->query($sql);
                if ($relatdresult->num_rows > 0) {
                    while ($row = $relatdresult->fetch_assoc()) {
                        echo '<div class="related-blog-box">
                    <div class="img-related-blog">
                        <img src="' . htmlspecialchars(str_replace('../', '', $row['thumb_img'])) . '" alt="' . htmlspecialchars($row['img_alt']) . '"  loading="lazy">
                    </div>
                    <p class="related-blog-date">' . date("F j, Y", strtotime($row['created_date'])) . '</p>
                    <h4>' . htmlspecialchars($row['b_title']) . '</h4>
                 </div>';
                    }
                }
                ?>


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
        <div class="blog-grid-container mb-4">
            <?php
            // fetch team data from db
            $category_filter = isset($_GET['cat']) ? $_GET['cat'] : '';

            if ($category_filter) {
                $formatted_category = ucwords(str_replace('-', ' ', $category_filter));
                // Fetch blogs based on category
                $formatted_category = mysqli_real_escape_string($conn, $formatted_category);
                if ($formatted_category == 'Ui Ux Design')
                    $formatted_category = 'UI/UX Design';

                $sql = "SELECT * FROM blog WHERE b_category = '$formatted_category' ORDER BY id desc";
            } else {
                // Fetch all blogs by default
                $sql = "SELECT * FROM blog ORDER BY id desc";
            }

            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $cat_url = "";
                    $desc = substr($row['short_desc'], 0, 130);
                    //change category into - format
                    $db_category = [
                        'website-development' => 'Website Design',
                        'digital-marketing' => 'Digital Marketing',
                        'ui-ux-design' => 'UI/UX Design',
                        'app-development' => 'App Development',
                        'branding' => 'Branding',
                        'cloud-service' => 'Cloud Service'
                    ];
                    foreach ($db_category as $category_key => $category_name) {
                        if ($category_name == $row['b_category'])
                            $cat_url = $category_key;
                    }
                    ?>
                    <div class="blog-box">
                        <a href="/blog/<?= urlencode($cat_url); ?>/<?= urlencode($row['b_url']); ?>"
                            style="text-decoration: none; color: inherit;">
                            <div class="blog-img">
                                <img src="<?= htmlspecialchars(str_replace('../', '', $row['thumb_img'])) ?>"
                                    alt="<?= htmlspecialchars($row['img_alt']) ?>" loading="lazy">
                            </div>
                            <h3 class="blog-heading"><?= htmlspecialchars($row['b_title']) ?>
                            </h3>
                            <p class="blog-content"><?= $desc ?>...
                            </p>
                            <p class="blog-date"><?= date("F j, Y", strtotime($row['created_date'])); ?></p>
                        </a>
                    </div>

                    <?php
                }
            }
            ?>

        </div>
    </section>


    <!-- Footer -->
    <?php include_once('include/footer.php') ?>




</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<!-- <script src="assets/js/custom.js"></script> -->
<script src="assets/js/common.js"></script>
<script>
    document.getElementById('filter-btn').addEventListener('click', function (event) {
        var popup = document.getElementById('category-popup');
        var icon = document.getElementById('filter-icon');

        popup.classList.toggle('d-none'); // Toggle the visibility of the popup
        popup.classList.toggle('show'); // Add show class for transition

        // Change icon based on popup state
        if (popup.classList.contains('show')) {
            icon.src = "assets/images/down-arow-filter.svg"; // Change to arrow up icon
        } else {
            icon.src = "assets/images/filter.svg"; // Change back to filter icon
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
            icon.src = "assets/images/filter.svg"; // Change back to filter icon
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
                const url = window.location.href.split('?')[0] + '?cat=' + category;
                window.location.href = url;
            });
        });
    });

    //--- search blog
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('search_blog_pg');
        const tableContent = document.querySelector('.blog-grid-container');

        searchInput.addEventListener('input', function () {
            const query = searchInput.value.trim();

            if (query.length >= 0) {
                fetch('blog.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({ action: 'search', search: query }),
                })
                    .then((response) => response.json())
                    .then((data) => {

                        if (data.success) {
                            tableContent.innerHTML = data.html;
                        } else {
                            tableContent.innerHTML = `<tr><td colspan="6" class="text-center">${data.message}</td></tr>`;
                        }
                    })
                    .catch((error) => console.error('Error:', error));
            }
        });
    });

</script>

</html>