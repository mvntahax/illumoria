<?php
require_once '../../src/header.php';

global $allowed_extensions;

$error = '';
$success = '';
$main_categories = [];

$name = '';
$description = '';
$status = 1;
$main_category_id = '';

// Fetch main categories for the dropdown
$main_cat_sql = "SELECT id, name FROM main_categories ORDER BY name ASC";
$main_cat_result = mysqli_query($conn, $main_cat_sql);
if ($main_cat_result && mysqli_num_rows($main_cat_result) > 0) {
    while ($row = mysqli_fetch_assoc($main_cat_result)) {
        $main_categories[] = $row;
    }
} else {
    $error = 'Database error fetching main categories: ' . mysqli_error($conn);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $main_category_id = $_POST['main_category_id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $status = isset($_POST['status']) ? 1 : 0;

    if (empty($main_category_id)) {
        $error = 'Please select a main category.';
    } elseif (empty($name)) {
        $error = 'Please enter sub-category name.';
    } else {
        // Check if sub-category already exists
        $check_sql = "SELECT id FROM sub_categories WHERE name = '$name' AND main_category_id = '$main_category_id'";
        $check_result = mysqli_query($conn, $check_sql);
        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'Sub-category name already exists under this main category.';
        }

        if (empty($error)) {
            $image_filename = '';

            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $file_name = $_FILES['image']['name'];
                $file_size = $_FILES['image']['size'];
                $file_tmp = $_FILES['image']['tmp_name'];

                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                if (in_array($file_ext, $allowed_extensions)) {
                    $max_file_size = 5 * 1024 * 1024;
                    if ($file_size <= $max_file_size) {
                        $image_filename = 'subcategory_' . uniqid() . '.' . $file_ext;
                        $target_upload_dir = $_SERVER['DOCUMENT_ROOT'] . UPLOAD_URL;
                        $target_file_path = $target_upload_dir . $image_filename;

                        if (!is_dir($target_upload_dir)) {
                            if (!mkdir($target_upload_dir, 0777, true)) {
                                $error = 'Failed to create upload directory.';
                            }
                        }

                        if (empty($error)) {
                            if (!move_uploaded_file($file_tmp, $target_file_path)) {
                                $error = 'Failed to upload image.';
                                $image_filename = '';
                            }
                        }
                    } else {
                        $error = 'File size must be less than ' . ($max_file_size / (1024 * 1024)) . 'MB.';
                    }
                } else {
                    $error = 'Only ' . implode(', ', $allowed_extensions) . ' files are allowed.';
                }
            }

            // Insert into database
            if (empty($error)) {
                $insert_sql = "INSERT INTO sub_categories (main_category_id, name, description, image, status) 
                               VALUES ('$main_category_id', '$name', '$description', '$image_filename', '$status')";
                if (mysqli_query($conn, $insert_sql)) {
                    createNotification('Sub-Category Added', "New sub-category '$name' has been added.");
                    $success = 'Sub-Category added successfully!';
                    redirect('/dashboard/pages/sub-categories/view.php');
                } else {
                    $error = 'Error adding sub-category: ' . mysqli_error($conn);
                    if (!empty($image_filename) && file_exists($target_file_path)) {
                        unlink($target_file_path);
                    }
                }
            }
        }
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Add New Sub-Category</h1>
    <a href="view.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Sub-Categories
    </a>
</div>

<div class="row" data-aos="fade-up" data-aos-delay="200">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Sub-Category Information</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="main_category_id" class="form-label">Main Category</label>
                        <select class="form-control" id="main_category_id" name="main_category_id" required>
                            <option value="">Select Main Category</option>
                            <?php foreach ($main_categories as $mc): ?>
                                <option value="<?php echo $mc['id']; ?>" <?php echo (isset($main_category_id) && $main_category_id == $mc['id']) ? 'selected' : ''; ?>>
                                    <?php echo $mc['name']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="name" class="form-label">Sub-Category Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>"
                            required pattern="[A-Za-z\s]{1,}" title="Only letters, numbers, and spaces are allowed.">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"
                            rows="4"><?php echo $description; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Recommended size: 500x500 pixels. Max file size: 5MB. Allowed formats:
                            <?php echo implode(', ', $allowed_extensions); ?>.</small>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="status" name="status" <?php echo ($status) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="status">Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Add Sub-Category</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Sub-Category Tips</h6>
            </div>
            <div class="card-body">
                <p>Sub-categories help further organize your products within main categories, making navigation easier
                    for customers.</p>
                <p>Tips for effective sub-categories:</p>
                <ul>
                    <li>Assign to the correct main category</li>
                    <li>Use clear, specific names</li>
                    <li>Maintain a logical hierarchy</li>
                    <li>Use high-quality images</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../src/footer.php'; ?>