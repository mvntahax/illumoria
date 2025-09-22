<?php
require_once '../../src/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if (empty($name) || empty($email) || empty($password)) {
        $error = 'Please enter name, email and password';
    } else {
        $check_sql = "SELECT * FROM users WHERE email = '$email'";
        $check_result = mysqli_query($conn, $check_sql);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'Email already exists';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert_sql = "INSERT INTO users (name, email, password, role, status, created_at, updated_at) 
                           VALUES ('$name', '$email', '$hashed_password', '$role', 1, NOW(), NOW())";

            if (mysqli_query($conn, $insert_sql)) {
                createNotification('User Created', "New user $name has been added to the system as $role.");

                $success = 'User created successfully';

                $name = '';
                $email = '';
                $password = '';
                $role = 'user';
            } else {
                $error = 'Error creating user: ' . mysqli_error($conn);
            }
        }
    }
}
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Add New User</h1>
    <a href="view.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Users
    </a>
</div>

<!-- Add User Form -->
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
                            value="<?php echo htmlspecialchars($name ?? ''); ?>" required pattern="[A-Za-z\s]{1,}"
                            title="Only letters, numbers, and spaces are allowed.">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <small class="text-muted">Enter a strong password</small>
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-control" id="role" name="role">
                            <option value="user" <?php echo (isset($role) && $role == 'user') ? 'selected' : ''; ?>>
                                Customer</option>
                            <option value="admin" <?php echo (isset($role) && $role == 'admin') ? 'selected' : ''; ?>>
                                Admin</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save fa-sm text-white-50 me-1"></i> Save User
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
require_once '../../src/footer.php';
?>