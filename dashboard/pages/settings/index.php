<?php
require_once '../../src/header.php';

$error = '';
$success = '';
$settings = [];

if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Fetch all existing settings from the database
$sql = "SELECT * FROM settings";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

// Handle form submission to update settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (array_key_exists($key, $default_settings)) {
            $update_sql = "UPDATE settings SET setting_value = '" . $value . "' WHERE setting_key = '" . $key . "'";
            mysqli_query($conn, $update_sql);
        }
    }

    createNotification('Settings Updated', 'System settings have been updated.');
    $success = 'Settings updated successfully';

    $settings = [];
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    }
}
?>

<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">System Settings</h1>
    <a href="backup.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-database fa-sm text-white-50"></i> Backup Database
    </a>
</div>

<!-- Settings Form -->
<div class="row" data-aos="fade-up" data-aos-delay="200">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Configure System Settings</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2">General Settings</h5>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="site_name" class="form-label">Site Name</label>
                            <input type="text" class="form-control" id="site_name" name="site_name"
                                value="<?php echo $settings['site_name'] ?? ''; ?>" pattern="[A-Za-z\s]{1,}"
                                title="Only letters, numbers, and spaces are allowed.">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="site_email" class="form-label">Site Email</label>
                            <input type="email" class="form-control" id="site_email" name="site_email"
                                value="<?php echo $settings['site_email'] ?? ''; ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="currency" class="form-label">Currency</label>
                            <select class="form-select" id="currency" name="currency">
                                <option value="PKR" <?php echo ($settings['currency'] ?? '') === 'PKR' ? 'selected' : ''; ?>>PKR</option>
                                <option value="USD" <?php echo ($settings['currency'] ?? '') === 'USD' ? 'selected' : ''; ?>>USD</option>
                                <option value="EUR" <?php echo ($settings['currency'] ?? '') === 'EUR' ? 'selected' : ''; ?>>EUR</option>
                                <option value="GBP" <?php echo ($settings['currency'] ?? '') === 'GBP' ? 'selected' : ''; ?>>GBP</option>
                            </select>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="currency_symbol" class="form-label">Currency Symbol</label>
                            <input type="text" class="form-control" id="currency_symbol" name="currency_symbol"
                                value="<?php echo $settings['currency_symbol'] ?? ''; ?>">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                            <input type="number" class="form-control" id="tax_rate" name="tax_rate"
                                value="<?php echo $settings['tax_rate'] ?? ''; ?>" min="0" step="0.01">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label for="shipping_fee" class="form-label">Default Shipping Fee</label>
                            <input type="number" class="form-control" id="shipping_fee" name="shipping_fee"
                                value="<?php echo $settings['shipping_fee'] ?? ''; ?>" min="0" step="0.01">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2">Order Settings</h5>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="order_prefix" class="form-label">Order ID Prefix</label>
                            <input type="text" class="form-control" id="order_prefix" name="order_prefix"
                                value="<?php echo $settings['order_prefix'] ?? ''; ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="products_per_row" class="form-label">Products Per Row</label>
                            <select class="form-select" id="products_per_row" name="products_per_row">
                                <option value="5" <?php echo ($settings['products_per_row'] ?? '') === '5' ? 'selected' : ''; ?>>5</option>
                                <option value="4" <?php echo ($settings['products_per_row'] ?? '') === '4' ? 'selected' : ''; ?>>4</option>
                                <option value="3" <?php echo ($settings['products_per_row'] ?? '') === '3' ? 'selected' : ''; ?>>3</option>
                                <option value="2" <?php echo ($settings['products_per_row'] ?? '') === '2' ? 'selected' : ''; ?>>2</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2">Email Settings</h5>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="smtp_host" class="form-label">SMTP Host</label>
                            <input type="text" class="form-control" id="smtp_host" name="smtp_host"
                                value="<?php echo $settings['smtp_host'] ?? ''; ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="smtp_port" class="form-label">SMTP Port</label>
                            <input type="text" class="form-control" id="smtp_port" name="smtp_port"
                                value="<?php echo $settings['smtp_port'] ?? ''; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="smtp_username" class="form-label">SMTP Username</label>
                            <input type="text" class="form-control" id="smtp_username" name="smtp_username"
                                value="<?php echo $settings['smtp_username'] ?? ''; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="smtp_password" class="form-label">SMTP Password</label>
                            <input type="password" class="form-control" id="smtp_password" name="smtp_password"
                                value="<?php echo $settings['smtp_password'] ?? ''; ?>">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="smtp_encryption" class="form-label">SMTP Encryption</label>
                            <select class="form-select" id="smtp_encryption" name="smtp_encryption">
                                <option value="tls" <?php echo ($settings['smtp_encryption'] ?? '') === 'tls' ? 'selected' : ''; ?>>TLS</option>
                                <option value="ssl" <?php echo ($settings['smtp_encryption'] ?? '') === 'ssl' ? 'selected' : ''; ?>>SSL</option>
                                <option value="none" <?php echo ($settings['smtp_encryption'] ?? '') === 'none' ? 'selected' : ''; ?>>None</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../src/footer.php'; ?>