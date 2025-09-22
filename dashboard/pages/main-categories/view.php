<?php

require_once '../../src/header.php';

// Main category deletion logic
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $main_category_id = (int) $_GET['delete'];

    $check_sql = "SELECT * FROM main_categories WHERE id = $main_category_id";
    $check_result = mysqli_query($conn, $check_sql);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        // First, delete sub-categories associated with the main category
        $delete_sub_categories_sql = "DELETE FROM sub_categories WHERE main_category_id = $main_category_id";
        mysqli_query($conn, $delete_sub_categories_sql);

        // Then, delete the main category itself
        $delete_sql = "DELETE FROM main_categories WHERE id = $main_category_id";
        if (mysqli_query($conn, $delete_sql)) {
            createNotification('Main Category Deleted', 'A main category has been deleted from the system.');
            redirect("/dashboard/pages/main-categories/view.php");
        } else {
            $error = 'Error deleting main category: ' . mysqli_error($conn);
            redirect("/dashboard/pages/main-categories/view.php");
        }
    } else {
        redirect("/dashboard/pages/main-categories/view.php");
    }
}

// Process status toggle
if (isset($_GET['toggle_status']) && !empty($_GET['toggle_status'])) {
    $main_category_id = (int) $_GET['toggle_status'];

    $check_sql = "SELECT status, name FROM main_categories WHERE id = $main_category_id";
    $check_result = mysqli_query($conn, $check_sql);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $category = mysqli_fetch_assoc($check_result);
        $new_status = $category['status'] ? 0 : 1;

        // Update the main category status
        mysqli_query($conn, "UPDATE main_categories SET status = $new_status WHERE id = $main_category_id");

        // Update the status of all associated sub-categories
        mysqli_query($conn, "UPDATE sub_categories SET status = $new_status WHERE main_category_id = $main_category_id");

        // Update the status of all associated products
        mysqli_query($conn, "UPDATE products SET status = $new_status WHERE category_id IN (SELECT id FROM sub_categories WHERE main_category_id = $main_category_id)");

        $status_text = $new_status ? 'activated' : 'deactivated';
        createNotification('Category Status Updated', "Main category '{$category['name']}' has been $status_text.All associated sub-categories and products were also updated.");

        redirect("/dashboard/pages/main-categories/view.php?status=success&message=Main category, its subcategories, and all products have been successfully $status_text.");
    } else {
        redirect("/dashboard/pages/main-categories/view.php?status=warning&message=Main category not found.");
    }
}

// Fetch all main categories with their sub-category count
$sql = "SELECT mc.*, COUNT(sc.id) AS subcategory_count
        FROM main_categories mc
        LEFT JOIN sub_categories sc ON mc.id = sc.main_category_id
        GROUP BY mc.id
        ORDER BY mc.created_at DESC";
$result = mysqli_query($conn, $sql);

$main_categories = [];
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $main_categories[] = $row;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Main Categories Management</h1>
    <a href="add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Add New Main Category
    </a>
</div>

<div class="card shadow mb-4" data-aos="fade-up" data-aos-delay="200">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">All Main Categories</h6>
    </div>
    <div class="card-body">
        <?php if (isset($error) && !empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <div class="table-responsive">
            <table class="table table-bordered" id="mainCategoriesTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Sub-Categories</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($main_categories as $main_category): ?>
                        <tr>
                            <td><?php echo $main_category['id']; ?></td>
                            <td><?php echo $main_category['name']; ?></td>
                            <td><?php echo mb_substr($main_category['description'], 0, 100) . (strlen($main_category['description']) > 100 ? '...' : ''); ?>
                            </td>
                            <td><?php echo $main_category['subcategory_count']; ?></td>
                            <td class="text-center">
                                <span class="badge <?php echo $main_category['status'] ? 'bg-success' : 'bg-secondary'; ?>">
                                    <?php echo $main_category['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                            </td>
                            <td class="text-center"><?php echo date('M d, Y', strtotime($main_category['created_at'])); ?>
                            </td>
                            <td class="text-center">
                                <a href="edit.php?id=<?php echo $main_category['id']; ?>" class="text-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="?toggle_status=<?php echo $main_category['id']; ?>"
                                    class="<?php echo $main_category['status'] ? 'text-warning' : 'text-success'; ?>"
                                    onclick="return confirm('Are you sure you want to <?php echo $main_category['status'] ? 'deactivate' : 'activate'; ?> this main category?')">
                                    <i class="fas <?php echo $main_category['status'] ? 'fa-ban' : 'fa-check'; ?>"></i>
                                </a>
                                <a href="?delete=<?php echo $main_category['id']; ?>" class="text-danger"
                                    onclick="return confirm('Are you sure you want to delete this main category? This will also delete ALL <?php echo $main_category['subcategory_count']; ?> associated sub-categories. This action cannot be undone!')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($main_categories)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No main categories found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new DataTable('#mainCategoriesTable', {
            responsive: true
        });

        // Hide alert after a few seconds (optional)
        const alert = document.querySelector('.alert-dismissible');
        if (alert) {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000); // Hide after 5 seconds
        }
    });
</script>

<?php require_once '../../src/footer.php'; ?>