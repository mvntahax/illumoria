<?php
require_once '../../src/header.php';
require_once(__DIR__ . '/../../../config.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect("/dashboard/pages/products/view.php");
}

$product_id = (int) $_GET['id'];

$product_sql = "SELECT * FROM products WHERE id = $product_id LIMIT 1";
$product_result = mysqli_query($conn, $product_sql);
if (!$product_result || mysqli_num_rows($product_result) === 0) {
    redirect("/dashboard/pages/products/view.php");
}
$product = mysqli_fetch_assoc($product_result);

$error = '';
$success = '';

$main_categories = [];
$main_cat_res = mysqli_query($conn, "SELECT id, name FROM main_categories WHERE status = 1 ORDER BY name ASC");
while ($row = mysqli_fetch_assoc($main_cat_res)) {
    $main_categories[] = $row;
}

$all_sub_categories = [];
$sub_cat_res = mysqli_query($conn, "SELECT id, main_category_id, name FROM sub_categories WHERE status = 1 ORDER BY name ASC");
while ($row = mysqli_fetch_assoc($sub_cat_res)) {
    $all_sub_categories[] = $row;
}

$name = $_POST['name'] ?? $product['name'];
$selected_sub_category_id = (int) ($_POST['category_id'] ?? $product['category_id']);
$description = $_POST['description'] ?? $product['description'];
$price = (float) ($_POST['price'] ?? $product['price']);
$quantity = (int) ($_POST['quantity'] ?? $product['quantity']);
$status = isset($_POST['status']) ? 1 : ($product['status'] ?? 0);
$selected_main_category_id = 0;

if ($selected_sub_category_id > 0) {
    $main_cat_res = mysqli_query($conn, "SELECT main_category_id FROM sub_categories WHERE id = $selected_sub_category_id LIMIT 1");
    if ($main_cat_res && mysqli_num_rows($main_cat_res) > 0) {
        $main_cat_data = mysqli_fetch_assoc($main_cat_res);
        $selected_main_category_id = (int) $main_cat_data['main_category_id'];
    }
}
if (isset($_POST['main_category_id']) && (int) $_POST['main_category_id'] > 0) {
    $selected_main_category_id = (int) $_POST['main_category_id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $selected_main_category_id = (int) $_POST['main_category_id'];
    $selected_sub_category_id = (int) $_POST['category_id'];
    $description = $_POST['description'];
    $price = (float) $_POST['price'];
    $quantity = (int) $_POST['quantity'];
    $status = isset($_POST['status']) ? 1 : 0;

    $base_upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/Illumoria' . UPLOAD_PATH;
    $old_image_path_full = !empty($product['image']) ? $base_upload_dir . $product['image'] : null;
    $new_image_name = $product['image'];

    if (empty($name)) {
        $error = 'Please enter product name';
    } elseif ($selected_sub_category_id <= 0) {
        $error = 'Please select a sub-category';
    } elseif ($price <= 0) {
        $error = 'Please enter a valid price';
    } else {
        $check_res = mysqli_query($conn, "SELECT id FROM products WHERE name = '$name' AND id != $product_id");
        if (mysqli_num_rows($check_res) > 0) {
            $error = 'Product name already exists';
        }

        if (empty($error) && isset($_POST['delete_image']) && $_POST['delete_image'] == 1) {
            if ($old_image_path_full && file_exists($old_image_path_full)) {
                unlink($old_image_path_full);
            }
            $new_image_name = '';
        }

        if (empty($error) && isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($file_ext, $allowed_extensions)) {
                $error = 'Invalid file type.';
            } elseif ($file['size'] > 5 * 1024 * 1024) {
                $error = 'File too large.';
            } else {
                $new_image_name = 'product_' . uniqid() . '.' . $file_ext;
                $target_file_path = $base_upload_dir . $new_image_name;
                if (!is_dir($base_upload_dir)) {
                    mkdir($base_upload_dir, 0755, true);
                }
                if (move_uploaded_file($file['tmp_name'], $target_file_path)) {
                    if ($old_image_path_full && file_exists($old_image_path_full)) {
                        unlink($old_image_path_full);
                    }
                } else {
                    $error = 'Failed to upload image.';
                    $new_image_name = $product['image'];
                }
            }
        }
    }

    if (empty($error)) {
        $update_sql = "
            UPDATE products SET
                category_id = $selected_sub_category_id,
                name = '$name',
                description = '$description',
                price = $price,
                quantity = $quantity,
                image = '$new_image_name',
                status = $status,
                updated_at = NOW()
            WHERE id = $product_id
        ";

        if (mysqli_query($conn, $update_sql)) {
            $_SESSION['success_message'] = 'Product updated successfully!';
            createNotification('Product Updated', "Product '$name' has been updated.");
            redirect("/dashboard/pages/products/edit.php?id=" . $product_id);
        } else {
            $error = 'DB Error: ' . mysqli_error($conn);
            $_SESSION['error_message'] = $error;
            redirect("/dashboard/pages/products/edit.php?id=" . $product_id);
        }
    } else {
        $_SESSION['error_message'] = $error;
        redirect("/dashboard/pages/products/edit.php?id=" . $product_id);
    }
}

// Messages
$error = $_SESSION['error_message'] ?? '';
$success = $_SESSION['success_message'] ?? '';
unset($_SESSION['error_message'], $_SESSION['success_message']);

$display_category_name = 'Unknown';
if (isset($product['category_id']) && $product['category_id']) {
    $category_id_safe = (int) $product['category_id'];
    $cat_sql = "
        SELECT mc.name AS main_cat_name, sc.name AS sub_cat_name 
        FROM sub_categories sc
        INNER JOIN main_categories mc ON sc.main_category_id = mc.id
        WHERE sc.id = {$category_id_safe}
    ";
    if ($cat_result = mysqli_query($conn, $cat_sql)) {
        if (mysqli_num_rows($cat_result) > 0) {
            $cat_row = mysqli_fetch_assoc($cat_result);
            $display_category_name = htmlspecialchars($cat_row['main_cat_name']) .
                ' > ' .
                htmlspecialchars($cat_row['sub_cat_name']);
        }
        mysqli_free_result($cat_result);
    } else {
        error_log('Database error fetching category name: ' . mysqli_error($conn));
    }
}

$order_count = 0;
$product_id_safe = (int) $product_id;
$count_sql = "SELECT COUNT(*) as count FROM order_items WHERE product_id = {$product_id_safe}";
if ($count_result = mysqli_query($conn, $count_sql)) {
    if (mysqli_num_rows($count_result) > 0) {
        $count_row = mysqli_fetch_assoc($count_result);
        $order_count = (int) $count_row['count'];
    }
    mysqli_free_result($count_result);
} else {
    error_log('Database error counting orders: ' . mysqli_error($conn));
}
?>


<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Edit Product</h1>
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
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <?php if (empty($main_categories)): ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> No active main categories found.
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
                            <?php foreach ($main_categories as $m_category): ?>
                                <option value="<?php echo htmlspecialchars($m_category['id']); ?>" <?php echo ($selected_main_category_id == $m_category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($m_category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Sub Category</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Select Sub Category</option>
                            <?php // Options populated by JavaScript client-side ?>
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
                                (<?php echo htmlspecialchars($settings['currency_symbol']); ?>)</label>
                            <input type="number" class="form-control" id="price" name="price" min="0.01" step="0.01"
                                value="<?php echo number_format($price, 2, '.', ''); ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="quantity" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="quantity" name="quantity" min="0"
                                value="<?php echo htmlspecialchars($quantity); ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Product Image</label>
                        <?php
                        $display_image_path = '';
                        $full_server_image_path = $_SERVER['DOCUMENT_ROOT'] . UPLOAD_URL . $product['image'];
                        if (!empty($product['image']) && file_exists($full_server_image_path)):
                            $display_image_path = UPLOAD_PATH . $product['image'];
                            ?>
                            <div class="mb-2">
                                <img src="<?php echo htmlspecialchars($display_image_path); ?>"
                                    alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-thumbnail"
                                    style="max-width: 200px;">
                                <div class="form-check mt-2">
                                    <input type="checkbox" class="form-check-input" id="delete_image" name="delete_image"
                                        value="1">
                                    <label class="form-check-label" for="delete_image">Delete current image</label>
                                </div>
                            </div>
                        <?php endif; ?>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Recommended size: 800x800 pixels. Max file size: 5MB. Allowed types:
                            <?php echo (isset($allowed_extensions) ? implode(', ', $allowed_extensions) : 'JPG, JPEG, PNG, GIF, WEBP'); ?></small>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="status" name="status" <?php echo $status ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="status">Active</label>
                    </div>

                    <button type="submit" class="btn btn-primary" <?php echo empty($main_categories) ? 'disabled' : ''; ?>>
                        Update Product
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product Details</h6>
            </div>
            <div class="card-body">
                <p><strong>Product ID:</strong> <?php echo htmlspecialchars($product['id']); ?></p>
                <p><strong>Current Category:</strong> <?php echo $display_category_name; ?></p>
                <p><strong>Orders:</strong> <?php echo htmlspecialchars($order_count); ?></p>
                <p><strong>Created At:</strong>
                    <?php echo htmlspecialchars(date('M d, Y H:i:s', strtotime($product['created_at']))); ?></p>
                <p><strong>Last Updated:</strong>
                    <?php echo htmlspecialchars(date('M d, Y H:i:s', strtotime($product['updated_at']))); ?></p>

                <?php if ($order_count > 0): ?>
                    <div class="alert alert-info mt-3">
                        <i class="fas fa-info-circle"></i> This product has been ordered
                        <?php echo htmlspecialchars($order_count); ?> time(s). Changing the price will not affect existing
                        orders.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mainCategorySelect = document.getElementById('main_category_id');
        const subCategorySelect = document.getElementById('category_id');
        // Pass all sub-categories data from PHP to JavaScript
        const allSubCategories = <?php echo json_encode($all_sub_categories); ?>;

        // Get initial values from PHP for pre-selection
        const initialMainCategoryId = <?php echo json_encode($selected_main_category_id); ?>;
        const initialSubCategoryId = <?php echo json_encode($selected_sub_category_id); ?>;

        function populateSubcategories(selectedMainId, currentSubId = 0) {
            subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
            subCategorySelect.disabled = true;

            if (selectedMainId) {
                const filteredSubCategories = allSubCategories.filter(sub =>
                    sub.main_category_id == selectedMainId
                );

                if (filteredSubCategories.length > 0) {
                    filteredSubCategories.forEach(subCategory => {
                        const option = document.createElement('option');
                        option.value = subCategory.id;
                        option.textContent = subCategory.name;
                        // Set 'selected' if this is the product's current sub-category
                        if (subCategory.id == currentSubId) {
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

        // On initial page load, populate sub-categories based on the product's existing category
        // This handles both initial load and form re-submission with validation errors
        if (initialMainCategoryId) {
            // Set the main category dropdown value based on the product's main category
            mainCategorySelect.value = initialMainCategoryId;
            populateSubcategories(initialMainCategoryId, initialSubCategoryId);
        } else {
            // Ensure sub-category dropdown is disabled if no main category is selected initially
            subCategorySelect.disabled = true;
        }
    });
</script>

<?php require_once '../../src/footer.php'; ?>