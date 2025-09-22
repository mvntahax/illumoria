<?php
require_once '../../src/header.php';
require_once __DIR__ . '/../../../config.php';

$user_id = (int) $_SESSION['admin']['id'];
$sql = "SELECT * FROM users WHERE id = {$user_id} AND role = 'admin'";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    redirect('/index.php');
}

$user = mysqli_fetch_assoc($result);
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($name) || empty($email)) {
        $error = 'Please enter both name and email';
    } else {
        $check_sql = "SELECT * FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "' AND id != {$user_id}";
        $check_result = mysqli_query($conn, $check_sql);

        if ($check_result && mysqli_num_rows($check_result) > 0) {
            $error = 'Email already exists for another user';
        } else {
            $update_sql = "UPDATE users SET 
                           name = '" . mysqli_real_escape_string($conn, $name) . "', 
                           email = '" . mysqli_real_escape_string($conn, $email) . "'";

            if (!empty($current_password) && !empty($new_password)) {
                if (!password_verify($current_password, $user['password'])) {
                    $error = 'Current password is incorrect';
                } elseif ($new_password !== $confirm_password) {
                    $error = 'New passwords do not match';
                } else {
                    $hashed_password = mysqli_real_escape_string($conn, password_hash($new_password, PASSWORD_DEFAULT));
                    $update_sql .= ", password = '{$hashed_password}'";
                }
            }

            if (empty($error)) {
                $update_sql .= " WHERE id = {$user_id}";

                if (mysqli_query($conn, $update_sql)) {
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;

                    createNotification('Profile Updated', 'Your profile has been updated.');
                    $success = 'Profile updated successfully';

                    $result = mysqli_query($conn, $sql);
                    $user = mysqli_fetch_assoc($result);
                } else {
                    $error = 'Error updating profile: ' . mysqli_error($conn);
                }
            }
        }
    }
}

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 2 * 1024 * 1024;
    $file = $_FILES['profile_image'];

    if (!in_array($file['type'], $allowed_types)) {
        $error = 'Only JPG, PNG, and GIF images are allowed';
    } elseif ($file['size'] > $max_size) {
        $error = 'Image size should be less than 2MB';
    } else {
        $upload_dir = $_SERVER['DOCUMENT_ROOT'] . '/Illumoria' . UPLOAD_PATH;
        $filename = basename($file['name']);
        $target_file = $upload_dir . $filename;

        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($file['tmp_name'], $target_file)) {
            $old_image_path = $_SERVER['DOCUMENT_ROOT'] . '/Illumoria' . UPLOAD_PATH . $user['profile_image'];
            if (!empty($user['profile_image']) && file_exists($old_image_path)) {
                unlink($old_image_path);
            }

            $relative_path = $filename;
            $update_sql = "UPDATE users SET profile_image = '" . mysqli_real_escape_string($conn, $relative_path) . "' WHERE id = {$user_id}";

            if (mysqli_query($conn, $update_sql)) {
                $success = 'Profile image updated successfully';
                $result = mysqli_query($conn, $sql);
                $user = mysqli_fetch_assoc($result);
            } else {
                $error = 'Error updating profile image: ' . mysqli_error($conn);
            }
        } else {
            $error = 'Failed to upload image';
        }
    }
}

$check_column_sql = "SHOW COLUMNS FROM users LIKE 'profile_image'";
$check_column_result = mysqli_query($conn, $check_column_sql);

if (!$check_column_result || mysqli_num_rows($check_column_result) === 0) {
    $add_column_sql = "ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) DEFAULT NULL";
    mysqli_query($conn, $add_column_sql);
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">My Profile</h1>
</div>

<div class="row" data-aos="fade-up" data-aos-delay="200">
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Profile Image</h6>
            </div>
            <div class="card-body text-center">
                <div class="mb-3">
                    <?php if (!empty($user['profile_image']) && file_exists($_SERVER['DOCUMENT_ROOT'] . '/Illumoria' . UPLOAD_PATH . $user['profile_image'])): ?>
                        <img src="<?php echo htmlspecialchars(UPLOAD_PATH . $user['profile_image']); ?>" alt="Profile Image"
                            class="img-profile rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <div class="img-profile rounded-circle bg-primary d-flex align-items-center justify-content-center mx-auto"
                            style="width: 150px; height: 150px;">
                            <span class="text-white"
                                style="font-size: 3rem;"><?php echo htmlspecialchars(strtoupper(substr($user['name'], 0, 1))); ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="profile_image" class="form-label">Change Profile Image</label>
                        <input type="file" class="form-control" id="profile_image" name="profile_image"
                            accept="image/*">
                        <div class="form-text">Max file size: 2MB. Allowed formats: JPG, PNG, GIF</div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload Image
                    </button>
                </form>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Account Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5 class="font-weight-bold">Role</h5>
                    <p><span class="badge bg-primary">Administrator</span></p>
                </div>

                <div class="mb-3">
                    <h5 class="font-weight-bold">Account Created</h5>
                    <p><?php echo htmlspecialchars(date('F d, Y', strtotime($user['created_at']))); ?></p>
                </div>

                <div class="mb-3">
                    <h5 class="font-weight-bold">Last Updated</h5>
                    <p><?php echo htmlspecialchars(date('F d, Y', strtotime($user['updated_at']))); ?></p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Edit Profile</h6>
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

                    <hr class="my-4">
                    <h5 class="mb-3">Change Password</h5>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input type="password" class="form-control" id="current_password" name="current_password">
                        <div class="form-text">Leave blank to keep current password</div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password">
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Recent Activity</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                    // Get recent notifications
                    $activity_sql = "SELECT * FROM notifications ORDER BY created_at DESC LIMIT 25";
                    $activity_result = $conn->query($activity_sql);

                    if ($activity_result && $activity_result->num_rows > 0):
                        while ($activity = $activity_result->fetch_assoc()):
                            ?>
                            <div class="timeline-item">
                                <div class="timeline-item-marker">
                                    <div class="timeline-item-marker-text">
                                        <?php echo htmlspecialchars(date('M d', strtotime($activity['created_at']))); ?>
                                    </div>
                                    <div class="timeline-item-marker-indicator bg-primary"></div>
                                </div>
                                <div class="timeline-item-content">
                                    <div class="fw-bold"><?php echo htmlspecialchars($activity['title']); ?></div>
                                    <div class="text-muted"><?php echo htmlspecialchars($activity['message']); ?></div>
                                    <div class="text-xs text-muted">
                                        <?php echo htmlspecialchars(date('h:i A', strtotime($activity['created_at']))); ?>
                                    </div>
                                </div>
                            </div>
                            <?php
                        endwhile;
                    else:
                        ?>
                        <div class="text-center py-4">
                            <div class="text-muted">No recent activity</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Timeline Styles */
    .timeline {
        position: relative;
        padding-left: 1.5rem;
    }

    .timeline:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0.75rem;
        height: 100%;
        width: 1px;
        background-color: #e3e6ec;
    }

    .timeline-item {
        display: flex;
        margin-bottom: 1.5rem;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-item-marker {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-right: 1rem;
    }

    .timeline-item-marker-text {
        font-size: 0.75rem;
        color: #a2acba;
        margin-bottom: 0.25rem;
    }

    .timeline-item-marker-indicator {
        height: 0.75rem;
        width: 0.75rem;
        border-radius: 100%;
        background-color: #fff;
        border: 1px solid #e3e6ec;
    }

    .timeline-item-content {
        padding-top: 0;
        padding-bottom: 2rem;
        padding-left: 0.5rem;
        padding-right: 0;
    }
</style>

<?php require_once '../../src/footer.php'; ?>