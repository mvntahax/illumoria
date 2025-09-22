<?php
require_once '../../src/header.php';
require_once __DIR__ . '/../../../config.php';

// Redirect if order ID is not provided or is empty
if (!isset($_GET['id']) || empty($_GET['id'])) {
    redirect('/dashboard/pages/orders/view.php');
}

$order_id = (int) $_GET['id'];

// SQL query to fetch order details, including user and shipping info
$sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email,
               ci.address, ci.cell_number, ci.name AS shipping_name
        FROM orders o
        JOIN users u ON o.user_id = u.id
        LEFT JOIN checkout_information ci ON o.id = ci.order_id 
        WHERE o.id = $order_id";

$result = mysqli_query($conn, $sql);

// Redirect if the order is not found
if (!$result || mysqli_num_rows($result) === 0) {
    redirect('/dashboard/pages/orders/view.php');
}

$order = mysqli_fetch_assoc($result);

// SQL query to fetch order items
$items_sql = "SELECT oi.*, p.name AS product_name, p.image AS product_image
              FROM order_items oi
              JOIN products p ON oi.product_id = p.id
              WHERE oi.order_id = $order_id";

$items_result = mysqli_query($conn, $items_sql);
$order_items = [];

if ($items_result && mysqli_num_rows($items_result) > 0) {
    while ($row = mysqli_fetch_assoc($items_result)) {
        $order_items[] = $row;
    }
}

// Logic to update order status and stock
if (isset($_POST['update_status']) && !empty($_POST['status'])) {
    $status = $_POST['status'];
    $valid_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    if (in_array(strtolower($status), $valid_statuses)) {
        mysqli_begin_transaction($conn);
        $success = false;

        try {
            $update_sql = "UPDATE orders SET status = '$status', updated_at = NOW() WHERE id = $order_id";

            if (mysqli_query($conn, $update_sql)) {
                if (strtolower($status) == 'delivered') {
                    foreach ($order_items as $item) {
                        $product_id = (int) $item['product_id'];
                        $quantity_ordered = (int) $item['quantity'];
                        $stock_update_sql = "UPDATE products SET quantity = quantity - $quantity_ordered WHERE id = $product_id";

                        if (!mysqli_query($conn, $stock_update_sql)) {
                            throw new Exception("Failed to deduct stock for product ID: " . $product_id);
                        }
                    }
                }

                mysqli_commit($conn);
                $success = true;
            } else {
                throw new Exception("Failed to update order status.");
            }

        } catch (Exception $e) {
            mysqli_rollback($conn);
            createNotification('Error', 'Failed to update order status: ' . $e->getMessage(), 'error');
        }

        if ($success) {
            createNotification('Order Status Updated', "Order #$order_id has been updated to " . $status . ".");
            $result = mysqli_query($conn, $sql);
            $order = mysqli_fetch_assoc($result);
        }
    } else {
        createNotification('Error', 'Invalid status provided.', 'error');
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Order Details</h1>
    <a href="view.php" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Orders
    </a>
</div>

<div class="row" data-aos="fade-up" data-aos-delay="200">
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5 class="font-weight-bold">Order #<?php echo $order['id']; ?></h5>
                    <p class="mb-0">Date: <?php echo date('F d, Y H:i:s', strtotime($order['created_at'])); ?></p>
                </div>

                <div class="mb-3">
                    <h6 class="font-weight-bold">Order Number</h6>
                    <p class="mb-0"><?php echo $order['order_number']; ?></p>
                </div>

                <div class="mb-3">
                    <h6 class="font-weight-bold">Status</h6>
                    <?php
                    $status_class = '';
                    switch (strtolower($order['status'])) {
                        case 'pending':
                            $status_class = 'bg-warning';
                            break;
                        case 'processing':
                            $status_class = 'bg-info';
                            break;
                        case 'shipped':
                            $status_class = 'bg-primary';
                            break;
                        case 'delivered':
                            $status_class = 'bg-success';
                            break;
                        case 'cancelled':
                            $status_class = 'bg-danger';
                            break;
                        default:
                            $status_class = 'bg-secondary';
                            break;
                    }
                    ?>
                    <span class="badge <?php echo $status_class; ?>">
                        <?php echo ucfirst($order['status']); ?>
                    </span>
                </div>

                <div class="mb-3">
                    <h6 class="font-weight-bold">Payment Method</h6>
                    <p class="mb-0"><?php echo $order['payment']; ?></p>
                </div>

                <div class="mb-3">
                    <h6 class="font-weight-bold">Total Amount</h6>
                    <p class="mb-0 text-success font-weight-bold"><?php echo $settings['currency_symbol']; ?>
                        <?php echo number_format($order['total_amount']); ?>
                    </p>
                </div>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="status" class="form-label font-weight-bold">Update Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="pending" <?php echo strtolower($order['status']) == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="processing" <?php echo strtolower($order['status']) == 'processing' ? 'selected' : ''; ?>>Processing</option>
                            <option value="shipped" <?php echo strtolower($order['status']) == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                            <option value="delivered" <?php echo strtolower($order['status']) == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="cancelled" <?php echo strtolower($order['status']) == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Customer Information</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="font-weight-bold">Customer</h6>
                    <p class="mb-0"><?php echo $order['customer_name']; ?></p>
                    <p class="mb-0 text-muted"><?php echo $order['customer_email']; ?></p>
                </div>

                <div class="mb-3">
                    <h6 class="font-weight-bold">Shipping Address</h6>
                    <?php if (!empty($order['address'])): ?>
                        <p class="mb-3">
                            <?php echo nl2br($order['address']); ?><br>
                        </p>
                        <h6 class="font-weight-bold">Phone Number</h6>
                        <p class="mb-0">
                            <?php echo $order['cell_number']; ?>
                        </p>
                    <?php else: ?>
                        <p class="mb-0 text-muted">Shipping address not available.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Order Timeline</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Order Placed</h6>
                            <p class="timeline-date"><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?>
                            </p>
                        </div>
                    </div>

                    <?php
                    // Determine if the `updated_at` timestamp should be displayed
                    $show_updated_at_for_status = (strtotime($order['created_at']) < strtotime($order['updated_at']));
                    ?>

                    <?php if (strtolower($order['status']) != 'pending' && strtolower($order['status']) != 'cancelled'): ?>
                        <div class="timeline-item">
                            <div
                                class="timeline-marker <?php echo in_array(strtolower($order['status']), ['processing', 'shipped', 'delivered']) ? 'bg-success' : 'bg-secondary'; ?>">
                            </div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Processing</h6>
                                <p class="timeline-date">
                                    <?php echo $show_updated_at_for_status ? date('M d, Y', strtotime($order['updated_at'])) : ''; ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (strtolower($order['status']) == 'shipped' || strtolower($order['status']) == 'delivered'): ?>
                        <div class="timeline-item">
                            <div
                                class="timeline-marker <?php echo in_array(strtolower($order['status']), ['shipped', 'delivered']) ? 'bg-success' : 'bg-secondary'; ?>">
                            </div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Shipped</h6>
                                <p class="timeline-date">
                                    <?php echo $show_updated_at_for_status ? date('M d, Y', strtotime($order['updated_at'])) : ''; ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (strtolower($order['status']) == 'delivered'): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Delivered</h6>
                                <p class="timeline-date">
                                    <?php echo $show_updated_at_for_status ? date('M d, Y', strtotime($order['updated_at'])) : ''; ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (strtolower($order['status']) == 'cancelled'): ?>
                        <div class="timeline-item">
                            <div class="timeline-marker bg-danger"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Cancelled</h6>
                                <p class="timeline-date">
                                    <?php echo $show_updated_at_for_status ? date('M d, Y', strtotime($order['updated_at'])) : ''; ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4" data-aos="fade-up" data-aos-delay="300">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Order Items</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($item['product_image'])): ?>
                                        <img src="<?php echo UPLOAD_PATH . $item['product_image']; ?>"
                                            alt="<?php echo $item['product_name']; ?>" class="img-thumbnail mr-3"
                                            style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light mr-3"
                                            style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-box text-secondary"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <?php echo $item['product_name']; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo $settings['currency_symbol']; ?>     <?php echo number_format($item['price']); ?>
                            </td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td><?php echo $settings['currency_symbol']; ?>
                                <?php echo number_format($item['price'] * $item['quantity']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($order_items)): ?>
                        <tr>
                            <td colspan="4" class="text-center">No items found for this order</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-right">Total:</th>
                        <th><?php echo $settings['currency_symbol']; ?>
                            <?php echo number_format($order['total_amount']); ?>
                        </th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<style>
    /* Timeline Styles */
    .timeline {
        position: relative;
        padding-left: 30px;
    }

    .timeline::before {
        content: '';
        position: absolute;
        top: 0;
        left: 9px;
        height: 100%;
        width: 2px;
        background-color: #e3e6f0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 20px;
    }

    .timeline-marker {
        position: absolute;
        left: -30px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 0 0 2px #e3e6f0;
    }

    .timeline-content {
        padding-bottom: 10px;
    }

    .timeline-title {
        margin-bottom: 5px;
        font-weight: 600;
    }

    .timeline-date {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 0;
    }
</style>

<?php require_once '../../src/footer.php'; ?>