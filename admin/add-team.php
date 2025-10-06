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
    $stmt = $conn->prepare("SELECT * FROM team WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the member exists
    if ($result->num_rows === 1) {
        $member = $result->fetch_assoc();
    } else {
        $_SESSION['error_message'] = "Team member not found!";
        header("Location: view-team.php");
        exit;
    }
    $stmt->close();
}
// END

// add submit memebr
if ($_SERVER['REQUEST_METHOD'] === 'POST' and !isset($_GET['id']) && empty($_GET['id'])) {
    // Sanitize and validate input
    $member_name = htmlspecialchars(trim($_POST['member_name']), ENT_QUOTES, 'UTF-8');
    $designation = htmlspecialchars(trim($_POST['designation']), ENT_QUOTES, 'UTF-8');
    $img_alt = htmlspecialchars(trim($_POST['img_alt']), ENT_QUOTES, 'UTF-8');
    $meta_desc = htmlspecialchars(trim($_POST['meta_desc']), ENT_QUOTES, 'UTF-8');
    $canonical = htmlspecialchars(trim($_POST['canonical']), ENT_QUOTES, 'UTF-8');

    // Validation
    $errors = [];

    if (empty($member_name)) {
        $errors[] = "Member Name is required.";
    }
    if (empty($designation)) {
        $errors[] = "Designation is required.";
    }
    if (empty($canonical)) {
        $errors[] = "Canonical is required.";
    }

    // Handle image upload
    // Handle image upload
    $member_img = '';
    if (!empty($_FILES['member_img']['name'])) {
        $base_dir = "../assets/images/team/"; // The team directory where the image will be stored

        // Generate a unique image name using uniqid() and original image extension
        $imageFileType = strtolower(pathinfo($_FILES['member_img']['name'], PATHINFO_EXTENSION));
        $unique_img_name = uniqid($member_name, true) . '.' . $imageFileType;
        $member_img = $base_dir . $unique_img_name;

        // Validate image type
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
        if (!in_array($imageFileType, $allowedTypes)) {
            $errors[] = "Only JPG, JPEG, PNG, GIF, SVG, and WEBP files are allowed for the image.";
        }

        // Move uploaded file
        if (empty($errors)) {
            if (!move_uploaded_file($_FILES['member_img']['tmp_name'], $member_img)) {
                $errors[] = "There was an error uploading the file.";
            }
        }
    }
    // If there are errors, display them
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
        exit;
    }

    // Use the database connection for prepared statements
    $stmt = $conn->prepare("INSERT INTO team (member_name, member_designation, member_img, img_alt, meta_desc, canonical) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssss", $member_name, $designation, $member_img, $img_alt, $meta_desc, $canonical);

    if ($stmt->execute()) {
        // echo "<p style='color: green;'>Data successfully inserted.</p>";
        $_SESSION['flash_message'] = 'Form successfully submitted!';
        header("Location: view-team.php");
        exit;

    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}

//----update memebr code
if ($_SERVER['REQUEST_METHOD'] === 'POST' and isset($_GET['id']) && !empty($_GET['id'])) {
    // Sanitize and validate input
    $member_name = htmlspecialchars(trim($_POST['member_name']), ENT_QUOTES, 'UTF-8');
    $designation = htmlspecialchars(trim($_POST['designation']), ENT_QUOTES, 'UTF-8');
    $img_alt = htmlspecialchars(trim($_POST['img_alt']), ENT_QUOTES, 'UTF-8');
    $meta_desc = htmlspecialchars(trim($_POST['meta_desc']), ENT_QUOTES, 'UTF-8');
    $canonical = htmlspecialchars(trim($_POST['canonical']), ENT_QUOTES, 'UTF-8');


    // Handle image upload (only if a new image is uploaded)
    $member_img = $member['member_img']; // Retain current image if no new image is uploaded
    if (!empty($_FILES['member_img']['name'])) {
        $base_dir = "../assets/images/team/"; // Directory where the image will be stored

        // Delete the old image
        if (!empty($member['member_img']) && file_exists($member['member_img'])) {
            unlink($member['member_img']);
        }
        // Generate a unique image name
        $imageFileType = strtolower(pathinfo($_FILES['member_img']['name'], PATHINFO_EXTENSION));
        $unique_img_name = uniqid($member_name, true) . '.' . $imageFileType;
        $member_img = $base_dir . $unique_img_name;

        // Validate image type
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp'];
        if (!in_array($imageFileType, $allowedTypes)) {
            $errors[] = "Only JPG, JPEG, PNG, GIF, SVG, and WEBP files are allowed.";
        }

        // Move uploaded file
        if (empty($errors)) {
            if (!move_uploaded_file($_FILES['member_img']['tmp_name'], $member_img)) {
                $errors[] = "There was an error uploading the file.";
            }
        }
    }

    // If there are validation errors, show them
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<p style='color: red;'>$error</p>";
        }
        exit;
    }

    // If ID exists, update the member
    if (isset($id)) {
        // Update existing member in the database
        $stmt = $conn->prepare("UPDATE team SET member_name = ?, member_designation = ?, member_img = ?, img_alt = ?, meta_desc = ?, canonical = ? WHERE id = ?");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ssssssi", $member_name, $designation, $member_img, $img_alt, $meta_desc, $canonical, $id);

        if ($stmt->execute()) {
            $_SESSION['flash_message'] = 'Member updated successfully!';
            header("Location: view-team.php");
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
    <title>Admin | Add Team</title>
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

        <h3>Team</h3>
        <div class="add-blog-container">
            <div class="blog-head">
                <h4>Add Member</h4>
            </div>
            <div class="blog-form">
                <form method="POST" enctype="multipart/form-data" action="">
                    <div class="row">
                        <div class="col-12 mb-4 col-md-6">
                            <label for="member_name" class="form-label">Member Name</label>
                            <span style="color:red;">*</span>
                            <input type="text" class="form-control shadow-none" id="member_name" name="member_name"
                                placeholder="Name"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($member['member_name']) : "" ?>"
                                required>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="member_designation" class="form-label">Designation</label>
                            <span style="color:red;">*</span>
                            <input type="text" class="form-control shadow-none" name="designation"
                                id="member_designation"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($member['member_designation']) : "" ?>"
                                placeholder="Designation" required>
                        </div>

                        <div class="col-12 mb-4 col-md-6">
                            <label for="member_img" class="form-label">Profile Image</label><span
                                style="color:red;">*</span>
                            <input type="file" class="form-control shadow-none" name="member_img" id="member_img"
                                <?= empty($member['member_img']) ? 'required' : '' ?>>
                            <?php if (!empty($member['member_img'])): ?>
                                <p>Current Image:
                                    <img src="<?= htmlspecialchars($member['member_img']); ?>" alt="Current Image"
                                        style="width: 40px; height: 40px; object-fit: cover;">
                                </p>
                            <?php endif; ?>

                        </div>

                        <div class="col-12 mb-4 col-md-6 mb-4">
                            <label for="img_alt" class="form-label">Image Alt</label><span style="color:red;">*</span>
                            <input type="text" class="form-control shadow-none" name="img_alt" id="img_alt"
                                placeholder="Image Alt"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($member['img_alt']) : "" ?>" required>

                        </div>

                        <div class="col-12 mb-4 col-md-6">
                            <label for="meta_desc" class="form-label">Meta Description</label><span
                                style="color:red;">*</span>
                            <input type="text" class="form-control shadow-none" name="meta_desc" id="meta_desc"
                                placeholder="Meta Description"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($member['meta_desc']) : '' ?>"
                                required>
                        </div>
                        <div class="col-12 mb-4 col-md-6">
                            <label for="canonical" class="form-label">Canonical</label><span style="color:red;">*</span>
                            <input type="text" class="form-control shadow-none" name="canonical" id="canonical"
                                placeholder="Canonical"
                                value="<?= isset($_GET['id']) ? htmlspecialchars($member['canonical']) : '' ?>"
                                required>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end my-4">
                        <a class="blog-preview-btn me-2" href="view-team.php">Back</a>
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