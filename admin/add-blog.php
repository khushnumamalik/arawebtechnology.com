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
    $stmt = $conn->prepare("SELECT * FROM blog WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the member exists
    if ($result->num_rows === 1) {
        $blog = $result->fetch_assoc();
    } else {
        $_SESSION['error_message'] = "Blog not found!";
        header("Location: view-blog.php");
        exit;
    }
    $stmt->close();
}
// END

// Start add submit memebr
if ($_SERVER['REQUEST_METHOD'] === 'POST' and !isset($_GET['id']) && empty($_GET['id'])) {
    // Sanitize and validate input
    $blog_title = htmlspecialchars(trim($_POST['blog_title']), ENT_QUOTES, 'UTF-8');
    $blog_category = htmlspecialchars(trim($_POST['blog_category']), ENT_QUOTES, 'UTF-8');
    $blog_url = htmlspecialchars(trim($_POST['blog_url']), ENT_QUOTES, 'UTF-8');
    $img_alt = htmlspecialchars(trim($_POST['img_alt']), ENT_QUOTES, 'UTF-8');
    $blog_shortdesc = htmlspecialchars(trim($_POST['blog_shortdesc']), ENT_QUOTES, 'UTF-8');
    $blog_desc = htmlspecialchars(trim($_POST['blog_desc']), ENT_QUOTES, 'UTF-8');
    $meta_desc = htmlspecialchars(trim($_POST['meta_desc']), ENT_QUOTES, 'UTF-8');
    $canonical = htmlspecialchars(trim($_POST['canonical']), ENT_QUOTES, 'UTF-8');

    $errors = [];
    $base_dir = "../assets/images/blog/"; // Directory for storing images

    // Function to handle image upload
    function uploadImage($file, $base_dir, $field_name)
    {
        if (!empty($file['name'])) {
            $imageFileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $unique_img_name = uniqid($field_name, true) . '.' . $imageFileType;
            $image_path = $base_dir . $unique_img_name;

            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
            if (!in_array($imageFileType, $allowedTypes)) {
                return ["error" => "Only JPG, JPEG, PNG, GIF, SVG, and WEBP files are allowed."];
            }

            if (move_uploaded_file($file['tmp_name'], $image_path)) {
                return ["path" => $image_path];
            } else {
                return ["error" => "There was an error uploading the file."];
            }
        }
        return ["path" => null];
    }

    // Handle mandatory images
    $banner_img = uploadImage($_FILES['banner_img'], $base_dir, 'banner_img');
    $thumb_img = uploadImage($_FILES['thumb_img'], $base_dir, 'thumb_img');

    if (isset($banner_img['error']))
        $errors[] = $banner_img['error'];
    if (isset($thumb_img['error']))
        $errors[] = $thumb_img['error'];

    // Handle optional additional images
    $add_img1 = uploadImage($_FILES['add_img1'], $base_dir, 'add_img1')['path'];
    $add_img2 = uploadImage($_FILES['add_img2'], $base_dir, 'add_img2')['path'];
    $add_img3 = uploadImage($_FILES['add_img3'], $base_dir, 'add_img3')['path'];

    if (empty($errors)) {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO blog 
            (b_title, b_url, b_category, banner_img, thumb_img, img_alt, short_desc, b_desc, add_img1, add_img2, add_img3, meta_desc, canonical, created_date) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param(
            "sssssssssssss",
            $blog_title,
            $blog_url,
            $blog_category,
            $banner_img['path'],
            $thumb_img['path'],
            $img_alt,
            $blog_shortdesc,
            $blog_desc,
            $add_img1,
            $add_img2,
            $add_img3,
            $meta_desc,
            $canonical
        );

        if ($stmt->execute()) {
            $_SESSION['flash_message'] = 'Blog successfully submitted!';
            header("Location: view-blog.php");
            exit;
        } else {
            echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    } else {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
    }

    $conn->close();
}


//----update Blog code
// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id']) && !empty($_GET['id'])) {
//     $id = intval($_GET['id']);

//     // Sanitize and validate input
//     $blog_title = htmlspecialchars(trim($_POST['blog_title']), ENT_QUOTES, 'UTF-8');
//     $blog_category = htmlspecialchars(trim($_POST['blog_category']), ENT_QUOTES, 'UTF-8');
//     $blog_url = htmlspecialchars(trim($_POST['blog_url']), ENT_QUOTES, 'UTF-8');
//     $img_alt = htmlspecialchars(trim($_POST['img_alt']), ENT_QUOTES, 'UTF-8');
//     $blog_shortdesc = htmlspecialchars(trim($_POST['blog_shortdesc']), ENT_QUOTES, 'UTF-8');
//     $blog_desc = htmlspecialchars(trim($_POST['blog_desc']), ENT_QUOTES, 'UTF-8');
//     $meta_desc = htmlspecialchars(trim($_POST['meta_desc']), ENT_QUOTES, 'UTF-8');
//     $canonical = htmlspecialchars(trim($_POST['canonical']), ENT_QUOTES, 'UTF-8');

//     // Fetch existing blog data
//     $stmt = $conn->prepare("SELECT banner_img, thumb_img, add_img1, add_img2, add_img3 FROM blog WHERE id = ?");
//     $stmt->bind_param("i", $id);
//     $stmt->execute();
//     $stmt->bind_result($existing_banner_img, $existing_thumb_img, $existing_add_img1, $existing_add_img2, $existing_add_img3);
//     $stmt->fetch();
//     $stmt->close();

//     $errors = [];
//     $base_dir = "../assets/images/blog/"; // Image storage directory

//     // Handle image uploads
//     function updateImage($file, $base_dir, $existing_image, $field_name)
//     {
//         if (!empty($file['name'])) {
//             // Delete the old image
//             if (!empty($existing_image) && file_exists($existing_image)) {
//                 unlink($existing_image);
//             }
//             $imageFileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
//             $unique_img_name = uniqid($field_name, true) . '.' . $imageFileType;
//             $image_path = $base_dir . $unique_img_name;

//             $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
//             if (!in_array($imageFileType, $allowedTypes)) {
//                 return ["error" => "Only JPG, JPEG, PNG, GIF, SVG, and WEBP files are allowed."];
//             }

//             if (move_uploaded_file($file['tmp_name'], $image_path)) {
//                 return ["path" => $image_path];
//             } else {
//                 return ["error" => "There was an error uploading the file."];
//             }
//         }
//         return ["path" => $existing_image];
//     }

//     // Update banner image
//     $banner_img = updateImage($_FILES['banner_img'], $base_dir, $existing_banner_img, 'banner_img');
//     $thumb_img = updateImage($_FILES['thumb_img'], $base_dir, $existing_thumb_img, 'thumb_img');
//     $add_img1 = updateImage($_FILES['add_img1'], $base_dir, $existing_add_img1, 'add_img1')['path'];
//     $add_img2 = updateImage($_FILES['add_img2'], $base_dir, $existing_add_img2, 'add_img2')['path'];
//     $add_img3 = updateImage($_FILES['add_img3'], $base_dir, $existing_add_img3, 'add_img3')['path'];

//     // Check for errors
//     if (isset($banner_img['error']))
//         $errors[] = $banner_img['error'];
//     if (isset($thumb_img['error']))
//         $errors[] = $thumb_img['error'];

//     if (!empty($errors)) {
//         foreach ($errors as $error) {
//             echo "<p style='color: red;'>$error</p>";
//         }
//         exit;
//     }

//     // Update the blog in the database
//     $stmt = $conn->prepare("UPDATE blog 
//         SET b_title = ?, b_url = ?, b_category = ?, banner_img = ?, thumb_img = ?, img_alt = ?, short_desc = ?, b_desc = ?, add_img1 = ?, add_img2 = ?, add_img3 = ?, meta_desc = ?, canonical = ? 
//         WHERE id = ?");
//     if ($stmt === false) {
//         die("Prepare failed: " . $conn->error);
//     }

//     $stmt->bind_param(
//         "sssssssssssssi",
//         $blog_title,
//         $blog_url,
//         $blog_category,
//         $banner_img['path'],
//         $thumb_img['path'],
//         $img_alt,
//         $blog_shortdesc,
//         $blog_desc,
//         $add_img1,
//         $add_img2,
//         $add_img3,
//         $meta_desc,
//         $canonical,
//         $id
//     );

//     if ($stmt->execute()) {
//         $_SESSION['flash_message'] = 'Blog updated successfully!';
//         header("Location: view-blog.php");
//         exit;
//     } else {
//         echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
//     }

//     $stmt->close();
//     $conn->close();
// }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);

    // Sanitize and validate inputs
    $blog_title = htmlspecialchars(trim($_POST['blog_title']), ENT_QUOTES, 'UTF-8');
    $blog_category = htmlspecialchars(trim($_POST['blog_category']), ENT_QUOTES, 'UTF-8');
    $blog_url = htmlspecialchars(trim($_POST['blog_url']), ENT_QUOTES, 'UTF-8');
    $img_alt = htmlspecialchars(trim($_POST['img_alt']), ENT_QUOTES, 'UTF-8');
    $blog_shortdesc = htmlspecialchars(trim($_POST['blog_shortdesc']), ENT_QUOTES, 'UTF-8');
    $blog_desc = htmlspecialchars(trim($_POST['blog_desc']), ENT_QUOTES, 'UTF-8');
    $meta_desc = htmlspecialchars(trim($_POST['meta_desc']), ENT_QUOTES, 'UTF-8');
    $canonical = htmlspecialchars(trim($_POST['canonical']), ENT_QUOTES, 'UTF-8');

    // Fetch existing blog data
    $stmt = $conn->prepare("SELECT banner_img, thumb_img, add_img1, add_img2, add_img3 FROM blog WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($existing_banner_img, $existing_thumb_img, $existing_add_img1, $existing_add_img2, $existing_add_img3);
    $stmt->fetch();
    $stmt->close();

    $base_dir = "../assets/images/blog/";

    // Handle removal flags for additional images
    $remove_add_img1 = isset($_POST['remove_add_img1']) ? $_POST['remove_add_img1'] : 'no';
    $remove_add_img2 = isset($_POST['remove_add_img2']) ? $_POST['remove_add_img2'] : 'no';
    $remove_add_img3 = isset($_POST['remove_add_img3']) ? $_POST['remove_add_img3'] : 'no';

    // Handle image uploads or removals
    $banner_img_result = updateImage($_FILES['banner_img'], $base_dir, $existing_banner_img, 'banner_img', 'no');
    $banner_img = $banner_img_result['path'] ?? $existing_banner_img;

    $thumb_img_result = updateImage($_FILES['thumb_img'], $base_dir, $existing_thumb_img, 'thumb_img', 'no');
    $thumb_img = $thumb_img_result['path'] ?? $existing_thumb_img;

    $add_img1_result = updateImage($_FILES['add_img1'], $base_dir, $existing_add_img1, 'add_img1', $remove_add_img1);
    $add_img1 = ($remove_add_img1 === 'yes') ? "" : ($add_img1_result['path'] ?? $existing_add_img1);

    $add_img2_result = updateImage($_FILES['add_img2'], $base_dir, $existing_add_img2, 'add_img2', $remove_add_img2);
    $add_img2 = ($remove_add_img2 === 'yes') ? "" : ($add_img2_result['path'] ?? $existing_add_img2);

    $add_img3_result = updateImage($_FILES['add_img3'], $base_dir, $existing_add_img3, 'add_img3', $remove_add_img3);
    $add_img3 = ($remove_add_img3 === 'yes') ? "" : ($add_img3_result['path'] ?? $existing_add_img3);

    // Update the blog in the database
    $stmt = $conn->prepare("
        UPDATE blog 
        SET 
            b_title = ?, 
            b_url = ?, 
            b_category = ?, 
            banner_img = ?, 
            thumb_img = ?, 
            img_alt = ?, 
            short_desc = ?, 
            b_desc = ?, 
            add_img1 = ?, 
            add_img2 = ?, 
            add_img3 = ?, 
            meta_desc = ?, 
            canonical = ? 
        WHERE id = ?
    ");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssssssssssi",
        $blog_title,
        $blog_url,
        $blog_category,
        $banner_img,
        $thumb_img,
        $img_alt,
        $blog_shortdesc,
        $blog_desc,
        $add_img1,
        $add_img2,
        $add_img3,
        $meta_desc,
        $canonical,
        $id
    );

    if ($stmt->execute()) {
        $_SESSION['flash_message'] = 'Blog updated successfully!';
        header("Location: view-blog.php");
        exit;
    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}

// Helper function to handle image uploads/removals
function updateImage($file, $base_dir, $existing_image, $field_name, $remove_flag)
{
    if ($remove_flag === 'yes') {
        // Remove the image
        if (!empty($existing_image) && file_exists($existing_image)) {
            unlink($existing_image);
        }
        return ["path" => ""]; // Return empty string for database
    }

    if (!empty($file['name'])) {
        // Delete the old image if a new one is uploaded
        if (!empty($existing_image) && file_exists($existing_image)) {
            unlink($existing_image);
        }

        $imageFileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $unique_img_name = uniqid($field_name, true) . '.' . $imageFileType;
        $image_path = $base_dir . $unique_img_name;

        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
        if (!in_array($imageFileType, $allowedTypes)) {
            return ["error" => "Only JPG, JPEG, PNG, GIF, SVG, and WEBP files are allowed."];
        }

        if (move_uploaded_file($file['tmp_name'], $image_path)) {
            return ["path" => $image_path];
        } else {
            return ["error" => "There was an error uploading the file."];
        }
    }

    return ["path" => $existing_image];
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Add Blog</title>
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

        <h3>Blog</h3>
        <div class="add-blog-container">
            <div class="blog-head">
                <h4>Add Blog</h4>
            </div>
            <div class="blog-form">
                <form method="POST" enctype="multipart/form-data" action="">
                    <div class="row">
                        <div class="col-12 mb-4 col-md-6">
                            <label for="blog_title" class="form-label">Blog Title</label>
                            <span class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" id="blog_title" placeholder="Blog Title"
                                name="blog_title"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($blog['b_title']) : "" ?>" required>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="blog_url" class="form-label">Blog Category</label>
                            <span class="star-icon">*</span>
                            <select class="form-select" name="blog_category" required>
                                <option selected>Blog Category</option>
                                <?php
                                // Available categories
                                $categories = ['Digital Marketing', 'Web Development', 'UI/UX Design', 'App Development', 'Branding', 'Cloud Service'];

                                // Loop through the categories and set the selected one
                                foreach ($categories as $category) {
                                    $selected = (isset($blog['b_category']) && $blog['b_category'] == $category) ? 'selected' : '';
                                    echo "<option value=\"$category\" $selected>$category</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="blog_url" class="form-label">URL</label><span class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" id="blog_url" placeholder="Blog Url"
                                name="blog_url"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($blog['b_url']) : "" ?>" required>
                        </div>

                        <div class="col-12 mb-4 col-md-6">
                            <label for="banner_img" class="form-label">Banner Image</label><span
                                class="star-icon">*</span>
                            <input type="file" class="form-control shadow-none" id="banner-img" name="banner_img"
                                <?= empty($blog['banner_img']) ? 'required' : '' ?>>
                            <?php if (!empty($blog['banner_img'])): ?>
                                <p>Current Image:
                                    <img src="<?= htmlspecialchars($blog['banner_img']); ?>" alt="Current Image"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="thumb_img" class="form-label">Thumbnail Image</label><span
                                class="star-icon">*</span>
                            <input type="file" class="form-control shadow-none" id="blog-thumbnail" name="thumb_img"
                                <?= empty($blog['thumb_img']) ? 'required' : '' ?>>
                            <?php if (!empty($blog['thumb_img'])): ?>
                                <p>Current Image:
                                    <img src="<?= htmlspecialchars($blog['thumb_img']); ?>" alt="Current Image"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 mb-4 col-md-6 mb-4">
                            <label for="img_alt" class="form-label">Image Alt</label><span class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" id="img-alt" placeholder="Image Alt"
                                name="img_alt"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($blog['img_alt']) : "" ?>" required>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="add_img1" class="form-label">Additional Image1</label>
                            <input type="file" class="form-control shadow-none" id="add-img1" name="add_img1">
                            <?php if (!empty($blog['add_img1'])): ?>
                                <p>Current Image:
                                    <img src="<?= htmlspecialchars($blog['add_img1']); ?>" alt="Current Image"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                </p>
                                <label>
                                    <input type="checkbox" name="remove_add_img1" value="yes"> Remove this image
                                </label>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="add-img1" class="form-label">Additional Image 2</label>
                            <input type="file" class="form-control shadow-none" id="add-img1" name="add_img2">
                            <?php if (!empty($blog['add_img2'])): ?>
                                <p>Current Image:
                                    <img src="<?= htmlspecialchars($blog['add_img2']); ?>" alt="Current Image"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                </p>
                                <label>
                                    <input type="checkbox" name="remove_add_img2" value="yes"> Remove this image
                                </label>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="add-img1" class="form-label">Additional Image 3</label>
                            <input type="file" class="form-control shadow-none" id="add-img2" name="add_img3">
                            <?php if (!empty($blog['add_img3'])): ?>
                                <p>Current Image:
                                    <img src="<?= htmlspecialchars($blog['add_img3']); ?>" alt="Current Image"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                </p>
                                <label>
                                    <input type="checkbox" name="remove_add_img2" value="yes"> Remove this image
                                </label>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 mb-4 ">
                            <label for="blog_shortdesc" class="form-label">Short Description</label><span
                                class="star-icon">*</span>
                            <textarea type="text" class="form-control shadow-none" id="blog_shortdesc" rows="3"
                                placeholder="Blog short Description" name="blog_shortdesc"
                                required><?= isset($_GET['id']) ? htmlspecialchars($blog['short_desc']) : "" ?></textarea>
                        </div>
                        <div class="col-12 mb-4 ">
                            <label for="blog_desc" class="form-label">Description</label><span
                                class="star-icon">*</span>
                            <textarea type="text" class="form-control shadow-none" id="blog-desc" rows="6"
                                placeholder="Blog Description" name="blog_desc"
                                required><?= isset($_GET['id']) ? htmlspecialchars($blog['b_desc']) : "" ?></textarea>
                            <small style="font-size: 12px;font-style:italic;">Add atleast 10 sentences.</small>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="meta_desc" class="form-label">Meta Description</label><span
                                class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" id="blog-meta-desc"
                                placeholder="Meta Description" name="meta_desc"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($blog['meta_desc']) : "" ?>" required>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="blog_canonical" class="form-label">Canonical</label><span
                                class="star-icon">*</span>
                            <input type="text" class="form-control shadow-none" id="blog-canonical"
                                placeholder="Canonical" name="canonical"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($blog['canonical']) : "" ?>" required>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end my-4">
                        <a href="view-blog.php" class="blog-preview-btn me-2">Back</a>
                        <button class="blog-submit-btn" type="submit"
                            name="submit"><?php echo isset($_GET['id']) ? "Update" : "Submit"; ?></button>
                    </div>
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