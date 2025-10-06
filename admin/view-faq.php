<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once 'include/db-config.php';
if (!isset($_SESSION['is_admin_logged_in']) || $_SESSION['is_admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// use for success alrt in submit faq data
$flashMessage = isset($_SESSION['flash_message']) ? $_SESSION['flash_message'] : null;

if ($flashMessage) {
    unset($_SESSION['flash_message']);
}

// fetch faq data for table
$sql = "SELECT * FROM faq ORDER BY id DESC";
$resultFAQ = $conn->query($sql);
// END

//Start delete FAQ code
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    // Prepare the response array
    $response = ['success' => false, 'message' => ''];

    // Validate 'id'
    if (!empty($_POST['id']) && is_numeric($_POST['id'])) {
        $id = intval($_POST['id']); // Sanitize the ID

        // Check if the record exists
        $checkStmt = $conn->prepare("SELECT id FROM faq WHERE id = ?");
        $checkStmt->bind_param("i", $id);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            // Record exists, proceed with deletion
            $deleteStmt = $conn->prepare("DELETE FROM faq WHERE id = ?");
            $deleteStmt->bind_param("i", $id);

            if ($deleteStmt->execute()) {
                $response['success'] = true;
                $response['message'] = 'FAQ successfully deleted.';
            } else {
                $response['message'] = 'Failed to delete the FAQ. Please try again.';
            }
            $deleteStmt->close();
        } else {
            $response['message'] = 'FAQ not found.';
        }

        $checkStmt->close();
    } else {
        $response['message'] = 'Invalid FAQ ID.';
    }

    // Close the database connection
    $conn->close();


    echo json_encode($response);
    exit;
}

// END delete code

//---------------- search member--------------------------//////////////////

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $searchInput = trim($conn->real_escape_string($_POST['search']));

    $sql = "SELECT * FROM faq";
    $params = [];
    $types = "";

    // If search input is not empty, adjust query
    if (!empty($searchInput)) {
        $sql .= " WHERE faq_cat LIKE ? OR faq_quest LIKE ? OR faq_ans LIKE ?";
        $searchInput = '%' . $searchInput . '%';
        $params = [$searchInput, $searchInput, $searchInput];
        $types = "sss";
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
            $output .= '
                <tr id="row-' . $row['id'] . '">
                    <th>' . $count++ . '</th>
                    <td  style="max-width: 300px;">' . htmlspecialchars($row['faq_quest']) . '</td>
                    <td style="max-width: 300px;">' . htmlspecialchars($row['faq_ans']) . '</td>
                    <td>' . htmlspecialchars($row['faq_cat']) . '</td>
                    <td>' . date("d-M-Y", strtotime($row['created_date'])) . '</td>
                    <td>
                        <a href="add-faq.php?id=' . $row['id'] . '" class="edit-btn">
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
        <!-- Alert msg when memeber added succesfully -->
        <?php if ($flashMessage): ?>
            <div class="toast align-items-center text-bg-success border-0 end-0  position-absolute" role="alert"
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
                <h4>FAQ List</h4>
                <div class="d-flex align-items-center justify-content-end">
                    <input type="text" class="form-control w-50 me-2 shadow-none outline-none" placeholder="Search"
                        id="search-faq" name="search_input" class="blog-search-input">
                    <a href="add-faq.php" class="btn btn-sm btn-success"><img src="../assets/images/plus.svg" alt="">
                        Add
                        FAQ</a>
                </div>
            </div>

            <div class="blog-table">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr class="row-head">
                            <th scope="col">SNo</th>
                            <th scope="col">Question</th>
                            <th scope="col">Answer</th>
                            <th scope="col">Category</th>
                            <th scope="col">Added Date</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody class="table-content">
                        <?php if ($resultFAQ->num_rows > 0): ?>
                            <?php $count = 1; ?>
                            <?php while ($row = $resultFAQ->fetch_assoc()): ?>
                                <tr id="row-<?= $row['id']; ?>">
                                    <th><?= $count++; ?></th>
                                    <td style="max-width: 300px;"><?= htmlspecialchars($row['faq_quest']); ?></td>
                                    <td style="max-width:300px;"><?= htmlspecialchars($row['faq_ans']); ?></td>
                                    <td><?= htmlspecialchars($row['faq_cat']); ?></td>

                                    <td><?= date("d-M-Y", strtotime($row['created_date'])); ?></td>
                                    <td>

                                        <!-- Edit Button -->
                                        <a href="add-faq.php?id=<?= $row['id']; ?>" class="edit-btn">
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
                                <td colspan="6" class="text-center">No FAQ found.</td>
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
        const faqId = $(this).data('id'); // Get the ID of the member to delete
        if (confirm('Are you sure you want to delete this member?')) {
            $.ajax({
                url: 'view-faq.php', // The PHP script for deletion
                type: 'POST',
                data: { id: faqId },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        $('#row-' + faqId).remove();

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
                    alert('An error occurred while deleting the member.');
                }
            });
        }
    });


    //--- search memeber
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('search-faq');
        const tableContent = document.querySelector('.table-content');

        searchInput.addEventListener('input', function () {
            const query = searchInput.value.trim();

            if (query.length >= 0) {
                fetch('view-faq.php', {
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