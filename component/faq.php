<section class="faq-container  background-image-bg mx-container">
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
        <?php
        // Get the current page's filename without the .php extension
        $page = basename($_SERVER['PHP_SELF'], '.php');

        // Check if the page is a category page (e.g., digital-marketing.php, web-dev.php)
        if (in_array($page, ['digital-marketing', 'web-development', 'branding', 'cloud-service', 'app-development', 'ui-ux-design'])) {
            // Category page logic: Fetch all FAQs for the category
        
            if ($page == 'ui-ux-design') {
                $category = "UI/UX Design";
            } else {
                $category = ucwords(str_replace('-', ' ', $page));  // Convert 'web-dev' to 'Web Development'
            }

            // Prepare the SQL query to fetch all FAQs for the category
            $stmt = mysqli_prepare($conn, "SELECT * FROM faq WHERE faq_cat = ? ORDER BY id DESC");
            mysqli_stmt_bind_param($stmt, "s", $category);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($result && mysqli_num_rows($result) > 0) {
                // Display all FAQs for the selected category
                while ($faq = mysqli_fetch_assoc($result)) {
                    echo '<div class="faq-list-box">
                        <div class="faq-quest">
                            <p>' . htmlspecialchars($faq['faq_quest']) . '</p> 
                            <img src="assets/images/up-arow.svg" alt="">
                        </div>
                        <p class="faq-body">' . htmlspecialchars($faq['faq_ans']) . '</p>
                    </div>';
                }
            } else {
                echo "<p>No FAQs available for this category.</p>";
            }

            // Close the statement
            mysqli_stmt_close($stmt);

        } else {
            // General FAQ page logic: Fetch one FAQ for each category
        
            // List of categories to display one FAQ from each
            $categories = ['Web Development', 'Digital Marketing', 'Branding', 'Cloud Service', 'App Development', 'UI/UX'];
            $faqs = [];

            // Loop through each category and fetch one FAQ for each
            foreach ($categories as $category) {
                // Prepare the SQL query to fetch one FAQ for the category
                $stmt = mysqli_prepare($conn, "SELECT * FROM faq WHERE faq_cat = ? LIMIT 1");
                mysqli_stmt_bind_param($stmt, "s", $category);
                mysqli_stmt_execute($stmt);
                $result = mysqli_stmt_get_result($stmt);

                if ($result && mysqli_num_rows($result) > 0) {
                    $faq = mysqli_fetch_assoc($result); // Fetch one FAQ
                    $faqs[$category] = $faq;
                }

                // Close the statement
                mysqli_stmt_close($stmt);
            }

            // Display one FAQ from each category
            foreach ($faqs as $category => $faq) {
                echo '<div class="faq-list-box">
                    <div class="faq-quest">
                        <p>' . htmlspecialchars($faq['faq_quest']) . '</p> 
                        <img src="assets/images/up-arow.svg" alt="">
                    </div>
                    <p class="faq-body">' . htmlspecialchars($faq['faq_ans']) . '</p>
                </div>';
            }
        }
        ?>
    </div>
</section>