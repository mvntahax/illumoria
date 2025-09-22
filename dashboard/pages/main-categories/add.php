<?php

require_once '../../src/header.php';

// Initialize variables with default values
$name = '';
$description = '';
$status = 1;
$error = '';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = (int) ($_POST['status'] ?? 1);

    if (empty($name)) {
        $error = 'Please enter a name for the main category.';
    } else {
        // Check if a category with the same name already exists
        $check_sql = "SELECT id FROM main_categories WHERE name = '$name'";
        $check_result = mysqli_query($conn, $check_sql);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'A main category with this name already exists.';
        } else {
            // Insert the new main category into the database
            $insert_sql = "INSERT INTO main_categories (name, description, status) 
                           VALUES ('$name', '$description', '$status')";
            if (mysqli_query($conn, $insert_sql)) {
                // Create a notification and redirect on success
                createNotification(
                    'Main Category Added',
                    "New main category '{$name}' has been added with status: " . ($status ? 'Active' : 'Inactive')
                );
                redirect('/dashboard/pages/main-categories/view.php');
            } else {
                // Handle insertion error
                $error = 'Error adding main category: ' . mysqli_error($conn);
            }
        }
    }
}
?>

<!-- HTML for the page content -->
<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Add New Main Category</h1>
    <a href="view.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Main Categories
    </a>
</div>

<?php
// Display success/error messages from URL parameters
if (isset($_GET['status']) && isset($_GET['message'])) {
    $status_type = $_GET['status'];
    $status_message = $_GET['message'];
    $alert_class = ($status_type === 'success') ? 'alert-success' : 'alert-danger';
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

                    <button type="submit" class="btn btn-primary">Add Main Category</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Main Category Tips</h6>
            </div>
            <div class="card-body">
                <p>Main categories are the top-level organization for your products. They help customers broadly
                    navigate your store.</p>
                <p>Tips for effective main categories:</p>
                <ul>
                    <li>Use broad, general terms</li>
                    <li>Keep names concise</li>
                    <li>Reflect your primary product types</li>
                </ul>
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
            }, 5000);
        }
    });
</script>

<?php require_once '../../src/footer.php'; ?>