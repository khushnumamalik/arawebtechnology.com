<?php
session_start();
require_once 'include/db-config.php';
if (!isset($_SESSION['is_admin_logged_in']) || $_SESSION['is_admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
// Fetch the member's data if an ID is passed via GET

if (isset($_GET['id']) && !empty($_GET['id'])) {
    // Fetch the data based on the ID in the URL
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM faq WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the member exists
    if ($result->num_rows === 1) {
        $faq = $result->fetch_assoc();
    } else {
        $_SESSION['error_message'] = "FAQ member not found!";
        header("Location: view-faq.php");
        exit;
    }
    $stmt->close();
}
// END

// add submit faq
if ($_SERVER['REQUEST_METHOD'] === 'POST' and !isset($_GET['id']) && empty($_GET['id'])) {
    // Sanitize and validate input
    $faq_quest = htmlspecialchars(trim($_POST['faq_quest']), ENT_QUOTES, 'UTF-8');
    $faq_cat = htmlspecialchars(trim($_POST['faq_cat']), ENT_QUOTES, 'UTF-8');
    $faq_ans = htmlspecialchars(trim($_POST['faq_ans']), ENT_QUOTES, 'UTF-8');
    $meta_desc = htmlspecialchars(trim($_POST['meta_desc']), ENT_QUOTES, 'UTF-8');
    $canonical = htmlspecialchars(trim($_POST['canonical']), ENT_QUOTES, 'UTF-8');



    // Use the database connection for prepared statements
    $stmt = $conn->prepare("INSERT INTO faq (faq_cat, faq_quest,  faq_ans, meta_desc, canonical) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sssss", $faq_cat, $faq_quest, $faq_ans, $meta_desc, $canonical);

    if ($stmt->execute()) {
        // echo "<p style='color: green;'>Data successfully inserted.</p>";
        $_SESSION['flash_message'] = 'FAQ successfully submitted!';
        header("Location: view-faq.php");
        exit;

    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}

//----update faq code
if ($_SERVER['REQUEST_METHOD'] === 'POST' and isset($_GET['id']) && !empty($_GET['id'])) {
    // Sanitize and validate input
    $faq_quest = htmlspecialchars(trim($_POST['faq_quest']), ENT_QUOTES, 'UTF-8');
    $faq_cat = htmlspecialchars(trim($_POST['faq_cat']), ENT_QUOTES, 'UTF-8');
    $faq_ans = htmlspecialchars(trim($_POST['faq_ans']), ENT_QUOTES, 'UTF-8');
    $meta_desc = htmlspecialchars(trim($_POST['meta_desc']), ENT_QUOTES, 'UTF-8');
    $canonical = htmlspecialchars(trim($_POST['canonical']), ENT_QUOTES, 'UTF-8');



    if (isset($id)) {
        // Update existing member in the database
        $stmt = $conn->prepare("UPDATE faq SET faq_quest = ?, faq_cat = ?, faq_ans = ?,  meta_desc = ?, canonical = ? WHERE id = ?");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("sssssi", $faq_quest, $faq_cat, $faq_ans, $meta_desc, $canonical, $id);

        if ($stmt->execute()) {
            $_SESSION['flash_message'] = 'FAQ updated successfully!';
            header("Location: view-faq.php");
            exit;
        } else {
            echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
    // Close connection
    $conn->close();

}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | FAQ</title>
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

        <h3>FAQ</h3>
        <div class="add-blog-container">
            <div class="blog-head">
                <h4>Add FAQ</h4>
            </div>
            <div class="blog-form">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-12 mb-4 col-md-6 mb-4">
                            <label for="faq_quest" class="form-label">FAQ Question</label><span
                                class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" id="faq_quest" placeholder="Question"
                                name="faq_quest"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($faq['faq_quest']) : "" ?>" required>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="faq_cat" class="form-label">FAQ Category</label>
                            <span class="star-icon">*</span>
                            <select class="form-select" aria-label="Default select example" name="faq_cat" required>
                                <option selected>FAQ Category</option>
                                <?php
                                // Available categories
                                $categories = ['Digital Marketing', 'Web Development', 'UI/UX Design', 'App Development', 'Branding', 'Cloud Service'];

                                // Loop through the categories and set the selected one
                                foreach ($categories as $category) {
                                    $selected = (isset($faq['faq_cat']) && $faq['faq_cat'] == $category) ? 'selected' : '';
                                    echo "<option value=\"$category\" $selected>$category</option>";
                                }
                                ?>
                            </select>
                        </div>




                        <div class="col-12  mb-4">
                            <label for="faq_ans" class="form-label">FAQ Answer</label><span class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" name="faq_ans" id="faq_ans"
                                placeholder="FAQ Answer"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($faq['faq_ans']) : "" ?>" required>
                        </div>

                        <div class="col-12 mb-4 col-md-6">
                            <label for="meta-desc" class="form-label">Meta Description</label><span
                                class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" name="meta_desc" id="blog-meta-desc"
                                placeholder="Meta Description"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($faq['meta_desc']) : "" ?>" required>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="blog-canonical" class="form-label">Canonical</label><span
                                class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" name="canonical" id="blog-canonical"
                                placeholder="Canonical"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($faq['canonical']) : "" ?>" required>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end my-4">
                        <a href="" class="blog-preview-btn me-2" href="view-faq.php">Back</a>
                        <button class="blog-submit-btn" type="submit"
                            name="submit"><?php echo isset($_GET['id']) ? "Update" : "Submit"; ?></button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

<script src="assets/js/admin.js"></script>

</html>