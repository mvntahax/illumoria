<?php
require_once '../../src/header.php';

// Handle sub-category deletion
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $subcategory_id = (int) $_GET['delete'];

    $check_sql = "SELECT * FROM sub_categories WHERE id = $subcategory_id";
    $check_result = $conn->query($check_sql);

    if ($check_result && $check_result->num_rows > 0) {
        $delete_sql = "DELETE FROM sub_categories WHERE id = $subcategory_id";
        if ($conn->query($delete_sql)) {
            createNotification('Sub-Category Deleted', 'A sub-category has been deleted from the system.');
            $_SESSION['success_message'] = 'Sub-Category deleted successfully!';
            redirect('/dashboard/pages/sub-categories/view.php');
        }
    }
}

// Process status toggle
if (isset($_GET['toggle_status']) && !empty($_GET['toggle_status'])) {
    $category_id = (int) $_GET['toggle_status'];
    $check_sql = "SELECT * FROM sub_categories WHERE id = $category_id";
    $check_result = $conn->query($check_sql);

    if ($check_result && $check_result->num_rows > 0) {
        $category = $check_result->fetch_assoc();
        $new_status = $category['status'] ? 0 : 1;

        $update_category_sql = "UPDATE sub_categories SET status = $new_status WHERE id = $category_id";
        if ($conn->query($update_category_sql)) {
            $update_products_sql = "UPDATE products SET status = $new_status WHERE category_id = $category_id";
            $conn->query($update_products_sql);

            $status_text = $new_status ? 'activated' : 'deactivated';
            createNotification('Category Status Updated', "Category '{$category['name']}' has been $status_text.");
            $_SESSION['success_message'] = "Category '{$category['name']}' has been $status_text successfully.";
            redirect("/dashboard/pages/sub-categories/view.php");
        }
    }
}

// Fetch all sub-categories with their main category names
$sql = "SELECT sc.*, mc.name as main_category_name
        FROM sub_categories sc
        JOIN main_categories mc ON sc.main_category_id = mc.id
        WHERE mc.status = 1 
        ORDER BY sc.created_at DESC";
$result = mysqli_query($conn, $sql);
$subcategories = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $subcategories[] = $row;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Sub-Categories Management</h1>
    <a href="add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Add New Sub-Category
    </a>
</div>

<div class="card shadow mb-4" data-aos="fade-up" data-aos-delay="200">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">All Sub-Categories</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="subcategoriesTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Main Category</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subcategories as $subcategory): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subcategory['id']); ?></td>
                            <td>
                                <?php if (!empty($subcategory['image'])): ?>
                                    <img src="<?php echo UPLOAD_PATH . $subcategory['image']; ?>"
                                        alt="<?php echo htmlspecialchars($subcategory['name']); ?>" class="img-thumbnail"
                                        style="width: 50px; height: 50px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px;">
                                        <i class="fas fa-folder text-secondary"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($subcategory['name']); ?></td>
                            <td><?php echo htmlspecialchars($subcategory['main_category_name']); ?></td>
                            <td><?php echo htmlspecialchars(mb_substr($subcategory['description'], 0, 50) . (mb_strlen($subcategory['description']) > 50 ? '...' : '')); ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?php echo $subcategory['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $subcategory['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="text-center"><?php echo date('M d, Y', strtotime($subcategory['created_at'])); ?>
                            </td>
                            <td class="text-center">
                                <a href="edit.php?id=<?php echo htmlspecialchars($subcategory['id']); ?>"
                                    class="text-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?toggle_status=<?php echo htmlspecialchars($subcategory['id']); ?>"
                                    class="<?php echo $subcategory['status'] ? 'text-warning' : 'text-success'; ?>"
                                    onclick="return confirm('Are you sure you want to <?php echo $subcategory['status'] ? 'deactivate' : 'activate'; ?> this sub-category?')">
                                    <i class="fas <?php echo $subcategory['status'] ? 'fa-ban' : 'fa-check'; ?>"></i>
                                </a>
                                <a href="?delete=<?php echo htmlspecialchars($subcategory['id']); ?>" class="text-danger"
                                    onclick="return confirm('Are you sure you want to delete this sub-category? This action cannot be undone and will also delete all associated products.')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($subcategories)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No sub-categories found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new DataTable('#subcategoriesTable', {
            responsive: true
        });
    });
</script>

<?php require_once '../../src/footer.php'; ?>