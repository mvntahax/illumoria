<?php
require_once '../../src/header.php';

$error = '';
$success = '';

// Get all active main categories
$main_categories = [];
$main_categories_sql = "SELECT id, name FROM main_categories WHERE status = 1 ORDER BY name ASC";
if ($res = mysqli_query($conn, $main_categories_sql)) {
    while ($row = mysqli_fetch_assoc($res)) {
        $main_categories[] = $row;
    }
}

// Get all active sub categories
$all_sub_categories = [];
$all_sub_categories_sql = "SELECT id, main_category_id, name FROM sub_categories WHERE status = 1 ORDER BY name ASC";
if ($res = mysqli_query($conn, $all_sub_categories_sql)) {
    while ($row = mysqli_fetch_assoc($res)) {
        $all_sub_categories[] = $row;
    }
}

// Default form values
$name = $_POST['name'] ?? '';
$selected_main_category_id = (int) ($_POST['main_category_id'] ?? 0);
$selected_sub_category_id = (int) ($_POST['sub_category_id'] ?? 0);
$description = $_POST['description'] ?? '';
$price = (float) ($_POST['price'] ?? 0);
$quantity = (int) ($_POST['quantity'] ?? 0);
$status = isset($_POST['status']) ? 1 : 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($name)) {
        $error = 'Please enter product name';
    } elseif ($selected_sub_category_id <= 0) {
        $error = 'Please select a sub-category';
    } elseif ($price <= 0) {
        $error = 'Please enter a valid price';
    } else {
        $check_sql = "SELECT id FROM products WHERE name = '$name'";
        $check_res = mysqli_query($conn, $check_sql);
        if ($check_res && mysqli_num_rows($check_res) > 0) {
            $error = 'Product name already exists';
        }

        $image = '';
        if (empty($error) && isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
            $file_name = $_FILES['image']['name'];
            $file_size = $_FILES['image']['size'];
            $file_tmp = $_FILES['image']['tmp_name'];
            $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed_ext)) {
                if ($file_size <= 5000000) {
                    $new_file = 'product_' . time() . '.' . $ext;
                    $upload_dir = $_SERVER['DOCUMENT_ROOT'] . UPLOAD_URL;
                    $target_file = $upload_dir . $new_file;

                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }

                    if (move_uploaded_file($file_tmp, $target_file)) {
                        $image = $new_file;
                    } else {
                        $error = 'Failed to upload image';
                    }
                } else {
                    $error = 'File size must be less than 5MB';
                }
            } else {
                $error = 'Invalid image format';
            }
        }

        // Insert product
        if (empty($error)) {
            $insert_sql = "INSERT INTO products 
                (category_id, name, description, price, quantity, image, status, created_at, updated_at) 
                VALUES (
                    $selected_sub_category_id, 
                    '$name', 
                    '$description', 
                    $price, 
                    $quantity, 
                    '$image', 
                    $status, 
                    NOW(), NOW()
                )";

            if (mysqli_query($conn, $insert_sql)) {
                if (function_exists('createNotification')) {
                    createNotification('Product Added', "New product '$name' has been added.");
                }
                $_SESSION['success'] = 'Product added successfully';
                header('Location: /dashboard/pages/products/view.php');
                exit;
            } else {
                $error = 'Error adding product: ' . mysqli_error($conn);
            }
        }
    }

    if (!empty($error)) {
        $_SESSION['error'] = $error;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Add New Product</h1>
    <a href="view.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Products
    </a>
</div>

<div class="row" data-aos="fade-up" data-aos-delay="200">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product Information</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <?php if (empty($main_categories)): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> You need to create at least one active <strong>main
                            category</strong> before adding products.
                        <a href="../main_categories/add.php" class="alert-link">Create a main category now</a>.
                    </div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="name" class="form-label">Product Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?php echo htmlspecialchars($name); ?>" required pattern="[A-Za-z\s]{1,}"
                            title="Only letters, numbers, and spaces are allowed.">
                    </div>

                    <div class="mb-3">
                        <label for="main_category_id" class="form-label">Main Category</label>
                        <select class="form-select" id="main_category_id" name="main_category_id" required>
                            <option value="">Select Main Category</option>
                            <?php foreach ($main_categories as $main_category): ?>
                                <option value="<?php echo $main_category['id']; ?>" <?php echo ($selected_main_category_id == $main_category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($main_category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="sub_category_id" class="form-label">Sub Category</label>
                        <select class="form-select" id="sub_category_id" name="sub_category_id" required>
                            <option value="">Select Sub Category</option>
                            <?php // Options will be dynamically populated by JavaScript client-side ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description"
                            rows="4"><?php echo htmlspecialchars($description); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Price
                                (<?php echo $settings['currency_symbol']; ?>)</label>
                            <input type="number" class="form-control" id="price" name="price" min="0.01" step="0.01"
                                value="<?php echo number_format($price, 2, '.', ''); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="0"
                                value="<?php echo $quantity; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Product Image</label>
                        <input type="file" class="form-control" id="image" name="image">
                        <small class="text-muted">Recommended size: 800x800 pixels. Max file size: 5MB.</small>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="status" name="status" <?php echo $status ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="status">Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary" <?php echo empty($main_categories) ? 'disabled' : ''; ?>>
                        Add Product
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product Tips</h6>
            </div>
            <div class="card-body">
                <p>Tips for creating effective product listings:</p>
                <ul>
                    <li>Use clear, descriptive names</li>
                    <li>Include detailed product descriptions</li>
                    <li>Set accurate pricing and quantity levels</li>
                    <li>Upload high-quality images</li>
                    <li>Select the appropriate <strong>main and subcategories</strong></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mainCategorySelect = document.getElementById('main_category_id');
        const subCategorySelect = document.getElementById('sub_category_id');
        // Pass all sub-categories data from PHP to JavaScript
        const allSubCategories = <?php echo json_encode($all_sub_categories); ?>;

        function populateSubcategories(selectedMainCategoryId, initialSubCategoryId = 0) {
            subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
            subCategorySelect.disabled = true;

            if (selectedMainCategoryId) {
                // Filter sub-categories based on the selected main_category_id
                const filteredSubCategories = allSubCategories.filter(sub =>
                    sub.main_category_id == selectedMainCategoryId
                );

                if (filteredSubCategories.length > 0) {
                    filteredSubCategories.forEach(subCategory => {
                        const option = document.createElement('option');
                        option.value = subCategory.id;
                        option.textContent = subCategory.name;
                        // Retain selected sub-category if page reloads (e.g., due to validation error)
                        if (subCategory.id == initialSubCategoryId) {
                            option.selected = true;
                        }
                        subCategorySelect.appendChild(option);
                    });
                    subCategorySelect.disabled = false;
                } else {
                    subCategorySelect.innerHTML = '<option value="">No Sub Categories found</option>';
                }
            } else {
                subCategorySelect.innerHTML = '<option value="">Select Main Category First</option>';
            }
        }

        // Event listener for main category change
        mainCategorySelect.addEventListener('change', function () {
            populateSubcategories(this.value);
        });

        // On initial page load or after a form submission (e.g., with validation errors)
        const initialMainCategoryId = mainCategorySelect.value;
        const initialSubCategoryId = <?php echo json_encode($selected_sub_category_id); ?>;

        // If a main category was pre-selected (e.g., after an error), populate sub-categories
        if (initialMainCategoryId) {
            populateSubcategories(initialMainCategoryId, initialSubCategoryId);
        } else {
            // Ensure sub-category dropdown is disabled if no main category is selected initially
            subCategorySelect.disabled = true;
        }
    });
</script>

<?php require_once '../../src/footer.php'; ?>