<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'include/db-config.php';
if (!isset($_SESSION['is_admin_logged_in']) || $_SESSION['is_admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}
// use for success alrt in submit blog data
$flashMessage = isset($_SESSION['flash_message']) ? $_SESSION['flash_message'] : null;

if ($flashMessage) {
    unset($_SESSION['flash_message']);
}

// fetch team memebr data from team table
$sql = "SELECT * FROM blog ORDER BY id DESC";
$result = $conn->query($sql);


// delete memeber code
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $response = ['success' => false, 'message' => ''];

    // Check if 'id' is provided
    if (!empty($_POST['id'])) {
        $id = intval($_POST['id']);

        // Retrieve all image paths before deleting the blog
        $stmt = $conn->prepare("SELECT banner_img, thumb_img, add_img1, add_img2, add_img3 FROM blog WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $images = [
                $row['banner_img'],
                $row['thumb_img'],
                $row['add_img1'],
                $row['add_img2'],
                $row['add_img3']
            ];

            // Delete the blog from the database
            $stmt = $conn->prepare("DELETE FROM blog WHERE id = ?");
            $stmt->bind_param("i", $id);

            if ($stmt->execute()) {
                // Delete all images from the storage
                foreach ($images as $imagePath) {
                    if (!empty($imagePath) && file_exists($imagePath)) {
                        unlink($imagePath); // Delete the image file
                    }
                }

                $response['success'] = true;
                $response['message'] = 'Blog and associated images successfully deleted.';
            } else {
                $response['message'] = 'Failed to delete the blog. Please try again.';
            }
        } else {
            $response['message'] = 'Blog not found.';
        }

        $stmt->close();
    } else {
        $response['message'] = 'Invalid blog ID.';
    }

    // Close the database connection
    $conn->close();

    // Send the JSON response
    echo json_encode($response);
    exit;
}


//---------------- search blog--------------------------//////////////////
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $searchInput = trim($conn->real_escape_string($_POST['search']));

    $sql = "SELECT * FROM blog";
    $params = [];
    $types = "";

    // If search input is not empty, adjust query
    if (!empty($searchInput)) {
        $sql .= " WHERE b_title LIKE ? OR b_desc LIKE ? OR short_desc LIKE ? OR b_category LIKE ?";
        $searchInput = '%' . $searchInput . '%';
        $params = [$searchInput, $searchInput, $searchInput, $searchInput];
        $types = "ssss";
    }

    $sql .= " ORDER BY id DESC";
    $stmt = $conn->prepare($sql);

    // Bind parameters if needed
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $output = '';
        $count = 1;

        while ($row = $result->fetch_assoc()) {
            $desc = substr($row['b_desc'], 0, 50);
            $output .= '
                <tr id="row-' . $row['id'] . '">
                    <th>' . $count++ . '</th>
                    <td style="max-width: 230px;">' . htmlspecialchars($row['b_title']) . '</td>
                    <td style="max-width: 280px;">' . $desc . '...</td>
                     <td>' . htmlspecialchars($row['b_category']) . '</td>
                    <td>
                        <img src="' . htmlspecialchars($row['thumb_img']) . '" alt="Profile Image" style="width: 70px; height: 50px; object-fit: cover; border-radius: 10px;">
                    </td>
                    <td>' . date("d-M-Y", strtotime($row['created_date'])) . '</td>
                    <td>
                        <a href="add-blog.php?id=' . $row['id'] . '" class="edit-btn">
                            <img src="../assets/images/edit.svg" alt="Edit">
                        </a>
                        <a class="trash-btn" data-id="' . $row['id'] . '" type="button">
                            <img src="../assets/images/icons/trash.svg" alt="Delete">
                        </a>
                    </td>
                </tr>';
        }
        echo json_encode(['success' => true, 'html' => $output]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No results found.']);
    }

    $stmt->close();
    $conn->close();
    exit;
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Blog</title>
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

        <h3>Blogs</h3>
        <!-- Alert msg when memeber added succesfully -->
        <?php if ($flashMessage): ?>
            <div class="toast align-items-center text-bg-success border-0 end-0 position-absolute" role="alert"
                aria-live="assertive" aria-atomic="true" style="top: 70px;">
                <div class="d-flex">
                    <div class="toast-body">
                        <?= $flashMessage; ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>

        <?php endif; ?>
        <!-- End sucess msg -->
        <div class="blog-container">
            <div class="blog-head">
                <h4>Blog Details</h4>
                <div class="d-flex align-items-center justify-content-end">
                    <input type="text" class="form-control w-50 me-2 shadow-none outline-none" placeholder="Search"
                        class="blog-search-input" id="search_blog">
                    <a href="add-blog.php" class="btn btn-sm btn-success"><img src="../assets/images/plus.svg" alt="">
                        Add
                        Blog</a>
                </div>
            </div>

            <div class="blog-table">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr class="row-head">
                            <th scope="col">SNo</th>
                            <th scope="col">Bog Title</th>
                            <th scope="col">Description</th>
                            <th scope="col">Category</th>
                            <th scope="col">Blog image</th>
                            <th scope="col">Publish Date</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody class="table-content">
                        <?php if ($result->num_rows > 0): ?>
                            <?php $count = 1; ?>
                            <?php while ($row = $result->fetch_assoc()):
                                $desc = substr($row['b_desc'], 0, 50);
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
                                <tr id="row-<?= $row['id']; ?>">
                                    <th><?= $count++; ?></th>
                                    <td style="max-width: 230px;"><?= htmlspecialchars($row['b_title']); ?></td>
                                    <td style="max-width: 280px;"><?= $desc ?>...</td>
                                    <td><?= htmlspecialchars($row['b_category']); ?></td>
                                    <td>
                                        <img src="<?= htmlspecialchars($row['thumb_img']); ?>" alt="Profile Image"
                                            style="width: 70px; height: 50px; object-fit: cover; border-radius: 10px;">
                                    </td>
                                    <td><?= date("d-M-Y", strtotime($row['created_date'])); ?></td>
                                    <td>
                                        <!-- View btn -->
                                        <a href="../blog-detail.php?cat=<?= urldecode($cat_url); ?>&slug=<?= urlencode($row['b_url']); ?>"
                                            class="edit-btn" target="blank">
                                            <img src="../assets/images/icons/view-eye.svg" alt="view">
                                        </a>
                                        <!-- Edit Button -->
                                        <a href="add-blog.php?id=<?= $row['id']; ?>" class="edit-btn">
                                            <img src="../assets/images/edit.svg" alt="Edit">
                                        </a>
                                        <!-- Delete Button -->
                                        <a class="trash-btn" data-id="<?= $row['id']; ?>" type="button"> <img
                                                src=" ../assets/images/icons/trash.svg" alt="Delete">
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No Blog found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="assets/js/admin.js"></script>
<script>
    // If there's a flash message, show the toast
    <?php if ($flashMessage): ?>
        var toast = new bootstrap.Toast(document.querySelector('.toast'));
        toast.show();
    <?php endif; ?>

    // Delete data 
    $(document).on('click', '.trash-btn', function () {
        const blogId = $(this).data('id'); // Get the ID of the blog to delete
        if (confirm('Are you sure you want to delete this Blog?')) {
            $.ajax({
                url: 'view-blog.php', // The PHP script for deletion
                type: 'POST',
                data: { id: blogId },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        $('#row-' + blogId).remove();

                        const toastHTML = `
                        <div class="toast align-items-center text-bg-success border-0 end-0 position-absolute" role="alert" aria-live="assertive" aria-atomic="true" style="z-index: 1050; top: 70px; right: 20px;">
                            <div class="d-flex">
                                <div class="toast-body">
                                    ${response.message}
                                </div>
                                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                            </div>
                        </div>
                    `;
                        $('body').append(toastHTML);
                        const toast = new bootstrap.Toast($('.toast').last()[0]); // Initialize the toast
                        toast.show();

                        // Remove the toast after it disappears
                        $('.toast').last().on('hidden.bs.toast', function () {
                            $(this).remove();
                        });

                    } else {
                        alert(response.message);
                    }
                },
                error: function () {
                    alert('An error occurred while deleting the Blog.');
                }
            });
        }
    });


    //--- search blog
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('search_blog');
        const tableContent = document.querySelector('.table-content');

        searchInput.addEventListener('input', function () {
            const query = searchInput.value.trim();

            if (query.length >= 0) {
                fetch('view-blog.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: new URLSearchParams({ action: 'search', search: query }),
                })
                    .then((response) => response.json())
                    .then((data) => {


                        if (data.success) {
                            tableContent.innerHTML = data.html; // Update the table rows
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