<?php
require_once '../../src/header.php';

// Redirect if no user ID is provided or if the ID is invalid
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('/dashboard/pages/users/view.php');
}

$user_id = (int) $_GET['id'];

// Check if the user exists and is not an admin
$sql = "SELECT * FROM users WHERE id = $user_id AND role != 'admin'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    redirect('/dashboard/pages/users/view.php');
}

$user = mysqli_fetch_assoc($result);
$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($name) || empty($email)) {
        $error = 'Please enter both name and email';
    } else {
        // Check for duplicate email
        $check_sql = "SELECT * FROM users WHERE email = '$email' AND id != $user_id";
        $check_result = mysqli_query($conn, $check_sql);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'Email already exists for another user';
        } else {
            $update_sql = "UPDATE users SET name = '$name', email = '$email'";

            // Update password if a new one is provided
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_sql .= ", password = '$hashed_password'";
            }

            $update_sql .= ", updated_at = NOW() WHERE id = $user_id";

            if (mysqli_query($conn, $update_sql)) {
                createNotification('User Updated', "User $name has been updated.");
                $success = 'User updated successfully';

                // Re-fetch user data to display the latest changes
                $result = mysqli_query($conn, $sql);
                $user = mysqli_fetch_assoc($result);
            } else {
                $error = 'Error updating user: ' . mysqli_error($conn);
            }
        }
    }
}
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Edit User</h1>
    <a href="view.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Users
    </a>
</div>

<!-- Edit User Form -->
<div class="row" data-aos="fade-up" data-aos-delay="200">
    <div class="col-lg-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?php echo htmlspecialchars($user['name']); ?>" required pattern="[A-Za-z\s]{1,}"
                            title="Only letters, numbers, and spaces are allowed.">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password (leave blank to keep current)</label>
                        <input type="password" class="form-control" id="password" name="password">
                        <small class="text-muted">Only fill this if you want to change the password</small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save fa-sm text-white-50 me-1"></i> Update User
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">User Details</h6>
            </div>
            <div class="card-body">
                <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['id']); ?></p>
                <p><strong>Role:</strong> <?php echo htmlspecialchars(ucfirst($user['role'])); ?></p>
                <p><strong>Created At:</strong>
                    <?php echo htmlspecialchars(date('M d, Y H:i:s', strtotime($user['created_at']))); ?></p>
                <p><strong>Last Updated:</strong>
                    <?php echo htmlspecialchars(date('M d, Y H:i:s', strtotime($user['updated_at']))); ?></p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../src/footer.php'; ?>