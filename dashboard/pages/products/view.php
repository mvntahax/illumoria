<?php
require_once '../../src/header.php';
require_once __DIR__ . '/../../../config.php';

// Delete product
if (!empty($_GET['delete'])) {
    $product_id = (int) $_GET['delete'];

    $check_sql = "SELECT * FROM products WHERE id = {$product_id}";
    if ($check_result = mysqli_query($conn, $check_sql)) {
        if (mysqli_num_rows($check_result) > 0) {
            $product = mysqli_fetch_assoc($check_result);

            $delete_sql = "DELETE FROM products WHERE id = {$product_id}";
            if (mysqli_query($conn, $delete_sql)) {
                $full_server_image_path = $_SERVER['DOCUMENT_ROOT'] . UPLOAD_URL . $product['image'];
                if (!empty($product['image']) && file_exists($full_server_image_path)) {
                    unlink($full_server_image_path);
                }

                createNotification('Product Deleted', 'A product has been deleted from the system.');

                redirect("/dashboard/pages/products/view.php");
            }
        }
        mysqli_free_result($check_result);
    }
}

// Toggle product status
if (!empty($_GET['toggle_status'])) {
    $product_id = (int) $_GET['toggle_status'];

    $check_sql = "SELECT * FROM products WHERE id = {$product_id}";
    if ($check_result = mysqli_query($conn, $check_sql)) {
        if (mysqli_num_rows($check_result) > 0) {
            $product = mysqli_fetch_assoc($check_result);
            $new_status = $product['status'] ? 0 : 1;

            $update_sql = "UPDATE products 
                           SET status = {$new_status}, updated_at = NOW() 
                           WHERE id = {$product_id}";
            if (mysqli_query($conn, $update_sql)) {
                $status_text = $new_status ? 'activated' : 'deactivated';
                createNotification('Product Status Updated', "Product '{$product['name']}' has been {$status_text}.");

                redirect("/dashboard/pages/products/view.php");
            }
        }
        mysqli_free_result($check_result);
    }
}

$sql = "SELECT p.*, sc.name AS category_name 
        FROM products p 
        LEFT JOIN sub_categories sc ON p.category_id = sc.id 
        ORDER BY p.created_at DESC";

$products = [];
if ($result = mysqli_query($conn, $sql)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
    mysqli_free_result($result);
}
?>


<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Products Management</h1>
    <a href="add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Add New Product
    </a>
</div>

<div class="card shadow mb-4" data-aos="fade-up" data-aos-delay="200">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">All Products</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="productsTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['id']); ?></td>
                            <td>
                                <?php if (!empty($product['image'])): ?>
                                    <img src="<?php echo htmlspecialchars(UPLOAD_PATH . $product['image']); ?>"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-thumbnail"
                                        style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="fas fa-box text-secondary"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($settings['currency_symbol']); ?>
                                <?php echo htmlspecialchars(number_format($product['price'], 2)); ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?php echo $product['quantity'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo htmlspecialchars($product['quantity']); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge <?php echo $product['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $product['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="edit.php?id=<?php echo htmlspecialchars($product['id']); ?>" class="text-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?toggle_status=<?php echo htmlspecialchars($product['id']); ?>"
                                    class="<?php echo $product['status'] ? 'text-warning' : 'text-success'; ?>"
                                    onclick="return confirm('Are you sure you want to <?php echo $product['status'] ? 'deactivate' : 'activate'; ?> this product?')">
                                    <i class="fas <?php echo $product['status'] ? 'fa-ban' : 'fa-check'; ?>"></i>
                                </a>
                                <a href="?delete=<?php echo htmlspecialchars($product['id']); ?>" class="text-danger"
                                    onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No products found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new DataTable('#productsTable', {
            responsive: true
        });
    });
</script>

<?php require_once '../../src/footer.php'; ?>