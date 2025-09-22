<?php

require_once '../../src/header.php';

// Check if an ID is provided in the URL, otherwise redirect
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('/dashboard/pages/main-categories/view.php');
}

// Get the main category ID from the URL
$main_category_id = (int) $_GET['id'];

// Fetch the main category data from the database
$sql = "SELECT * FROM main_categories WHERE id = $main_category_id";
$result = mysqli_query($conn, $sql);

// If the category doesn't exist, redirect
if (!$result || mysqli_num_rows($result) === 0) {
    redirect('/dashboard/pages/main-categories/view.php');
}

$main_category = mysqli_fetch_assoc($result);

// Initialize form variables with existing data
$name = $main_category['name'];
$description = $main_category['description'];
$status = $main_category['status'];
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $new_status = (int) ($_POST['status'] ?? 0);

    if (empty($name)) {
        $error = 'Please enter main category name.';
    } else {
        // Check for duplicate names (excluding the current category)
        $check_sql = "SELECT id FROM main_categories WHERE name = '$name' AND id != $main_category_id";
        $check_result = mysqli_query($conn, $check_sql);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'Main category name already exists.';
        } else {
            // Update the main category in the database
            $update_sql = "UPDATE main_categories 
                           SET name = '$name', description = '$description', status = $new_status, updated_at = NOW() 
                           WHERE id = $main_category_id";

            if (mysqli_query($conn, $update_sql)) {
                // If the status changed, update sub-categories and products
                if ($new_status != $main_category['status']) {
                    $update_sub_sql = "UPDATE sub_categories SET status = $new_status WHERE main_category_id = $main_category_id";
                    mysqli_query($conn, $update_sub_sql);

                    $update_products_sql = "UPDATE products SET status = $new_status 
                                            WHERE category_id IN (SELECT id FROM sub_categories WHERE main_category_id = $main_category_id)";
                    mysqli_query($conn, $update_products_sql);
                }

                createNotification('Main Category Updated', "Main Category '{$name}' has been updated.");
                redirect("/dashboard/pages/main-categories/view.php");
            } else {
                $error = 'Error updating main category: ' . mysqli_error($conn);
                redirect("/dashboard/pages/main-categories/view.php");
            }
        }
    }
}

// Count the number of sub-categories associated with this main category
$count_sql = "SELECT COUNT(*) AS count FROM sub_categories WHERE main_category_id = $main_category_id";
$count_result = mysqli_query($conn, $count_sql);

$subcategory_count = 0;
if ($count_result && mysqli_num_rows($count_result) > 0) {
    $count_row = mysqli_fetch_assoc($count_result);
    $subcategory_count = $count_row['count'];
}
?>

<!-- HTML for the page content -->
<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Edit Main Category</h1>
    <a href="view.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Main Categories
    </a>
</div>

<?php
// Display success/error messages from URL parameters
if (isset($_GET['status']) && isset($_GET['message'])) {
    $status_type = $_GET['status'];
    $status_message = $_GET['message'];
    $alert_class = '';
    switch ($status_type) {
        case 'success':
            $alert_class = 'alert-success';
            break;
        case 'error':
            $alert_class = 'alert-danger';
            break;
        case 'warning':
            $alert_class = 'alert-warning';
            break;
        case 'info':
            $alert_class = 'alert-info';
            break;
        default:
            $alert_class = 'alert-info';
            break;
    }
    echo '<div class="alert ' . $alert_class . ' alert-dismissible fade show" role="alert" data-aos="fade-in">
              ' . $status_message . '
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>';
}
?>

<div class="row" data-aos="fade-up" data-aos-delay="200">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Main Category Information</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Main Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>"
                            required pattern="[A-Za-z\s]{1,}" title="Only letters, numbers, and spaces are allowed.">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"
                            rows="4"><?php echo $description; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="1" <?php echo ($status == 1) ? 'selected' : ''; ?>>Active</option>
                            <option value="0" <?php echo ($status == 0) ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Update Main Category</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Main Category Details</h6>
            </div>
            <div class="card-body">
                <p><strong>Main Category ID:</strong> <?php echo $main_category['id']; ?></p>
                <p><strong>Status:</strong>
                    <span class="badge <?php echo $main_category['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                        <?php echo $main_category['status'] ? 'Active' : 'Inactive'; ?>
                    </span>
                </p>
                <p><strong>Sub-Categories:</strong> <?php echo $subcategory_count; ?></p>
                <p><strong>Created At:</strong>
                    <?php echo date('M d, Y H:i:s', strtotime($main_category['created_at'])); ?></p>
                <p><strong>Last Updated:</strong>
                    <?php echo date('M d, Y H:i:s', strtotime($main_category['updated_at'])); ?></p>

                <?php if ($subcategory_count > 0): ?>
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle"></i> This main category has <?php echo $subcategory_count; ?>
                        sub-category(ies). Deleting this main category will also delete its sub-categories.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for auto-hiding alerts -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alertElement = document.querySelector('.alert-dismissible');
        if (alertElement) {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alertElement);
                bsAlert.close();
            }, 5000); // Hide after 5 seconds
        }
    });
</script>

<?php require_once '../../src/footer.php'; ?>