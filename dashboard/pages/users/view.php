<?php
require_once '../../src/header.php';

// User deletion
if (isset($_GET['delete']) && !empty($_GET['delete'])) {
    $user_id = (int) $_GET['delete'];

    $check_sql = "SELECT * FROM users WHERE id = $user_id AND role != 'admin'";
    $check_result = mysqli_query($conn, $check_sql);

    if ($check_result && mysqli_num_rows($check_result) > 0) {
        $delete_sql = "DELETE FROM users WHERE id = $user_id";
        if (mysqli_query($conn, $delete_sql)) {
            createNotification('User Deleted', 'A user has been deleted from the system.');
            redirect('/dashboard/pages/users/view.php');
        }
    }
}

$sql = "SELECT * FROM users ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$users = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Users Management</h1>
    <a href="add.php" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Add New User
    </a>
</div>

<!-- Users Table -->
<div class="card shadow mb-4" data-aos="fade-up" data-aos-delay="200">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">All Users</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="usersTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['id']); ?></td>
                            <td><?php echo htmlspecialchars($user['name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td>
                                <span class="badge <?php echo $user['role'] == 'admin' ? 'bg-danger' : 'bg-info'; ?>">
                                    <?php echo htmlspecialchars(ucfirst($user['role'])); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars(date('M d, Y', strtotime($user['created_at']))); ?></td>
                            <td class="d-flex flex-row justify-content-center gap-2">
                                <?php if ($user['role'] != 'admin'): ?>
                                    <a href="edit.php?id=<?php echo htmlspecialchars($user['id']); ?>" class="text-primary"
                                        title="Edit User" aria-label="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?delete=<?php echo htmlspecialchars($user['id']); ?>" class="text-danger"
                                        onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.')"
                                        title="Delete User" aria-label="Delete User">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">No actions available</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="text-center">No users found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Initialize DataTable -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof DataTable !== 'undefined') {
            new DataTable('#usersTable', {
                responsive: true
            });
        }
    });
</script>

<?php require_once '../../src/footer.php'; ?>