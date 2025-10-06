<section class="latest-blog-container mx-container">
    <small class="line-blog"></small>
    <span>Blogs</span>
    <div class="heading-teams">
        <h2>Latest Posts</h2>
        <a class="blog-btn-desk custom-btn" href="blog.php">See All Blogs</a>
    </div>
    <p>Stay updated with insights, tips, and industry trends from our expert team. Explore all blogs and discover valuable content tailored to your success.
    </p>
    <a class="custom-btn blog-btn-mob" href="blog.php">See All Blogs</a>

    </div>
    <div class="blog-grid-container">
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
                    <div class="blog-img">
                        <img src="<?= htmlspecialchars(str_replace('../', '', $row['thumb_img'])) ?>" alt="" loading="lazy">
                    </div>
                    <h3 class="blog-heading"><?= htmlspecialchars($row['b_title']) ?>
                    </h3>
                    <a href="/blog/<?= urlencode($cat_url); ?>/<?= urlencode($row['b_url']); ?>"class="learn-more">LEARN
                        MORE
                        <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <?php
            }
        }
        ?>




    </div>
</section>