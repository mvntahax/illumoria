<?php
require_once '../../src/header.php';
require_once __DIR__ . '/../../../config.php';

// Order status update and stock deduction
if (isset($_GET['update_status']) && !empty($_GET['update_status']) && isset($_GET['status']) && !empty($_GET['status'])) {
    $order_id = (int) $_GET['update_status'];
    $status = strtolower($_GET['status']);

    $valid_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    if (in_array($status, $valid_statuses)) {
        mysqli_begin_transaction($conn);
        $success = false;

        try {
            $update_sql = "UPDATE orders SET status = '$status', updated_at = NOW() WHERE id = $order_id";

            if (mysqli_query($conn, $update_sql)) {
                if (strtolower($status) == 'delivered') {
                    $items_sql = "SELECT product_id, quantity FROM order_items WHERE order_id = $order_id";
                    $items_result = mysqli_query($conn, $items_sql);

                    if ($items_result && mysqli_num_rows($items_result) > 0) {
                        while ($item = mysqli_fetch_assoc($items_result)) {
                            $product_id = (int) $item['product_id'];
                            $quantity_ordered = (int) $item['quantity'];

                            $stock_update_sql = "UPDATE products SET quantity = quantity - $quantity_ordered WHERE id = $product_id";

                            if (!mysqli_query($conn, $stock_update_sql)) {
                                throw new Exception("Failed to deduct stock for product ID: " . $product_id);
                            }
                        }
                    } else {
                        throw new Exception("No items found for this order. Stock not deducted.");
                    }
                }

                mysqli_commit($conn);
                $success = true;
            } else {
                throw new Exception("Failed to update order status.");
            }
        } catch (Exception $e) {
            mysqli_rollback($conn);
            createNotification('Error', 'Failed to update order: ' . $e->getMessage(), 'error');
        }

        if ($success) {
            createNotification('Order Status Updated', "Order #$order_id has been updated to $status.");
        }
    } else {
        createNotification('Error', 'Invalid order status provided.', 'error');
    }

    redirect('/dashboard/pages/orders/view.php');
}

$sql = "SELECT o.*, u.name as customer_name, u.email as customer_email 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.created_at DESC";
$result = mysqli_query($conn, $sql);
$orders = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Orders Management</h1>
</div>

<div class="card shadow mb-4" data-aos="fade-up" data-aos-delay="200">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">All Orders</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="ordersTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Payment Method</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td>
                                <div><?php echo $order['customer_name']; ?></div>
                                <small class="text-muted"><?php echo $order['customer_email']; ?></small>
                            </td>
                            <td><?php echo $settings['currency_symbol']; ?>
                                <?php echo number_format($order['total_amount']); ?>
                            </td>
                            <td class="text-center">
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
                                }
                                ?>
                                <span class="badge <?php echo $status_class; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td><?php echo $order['payment']; ?></td>
                            <td class="text-center"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                        id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="details.php?id=<?php echo $order['id']; ?>">View
                                                Details</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <h6 class="dropdown-header">Update Status</h6>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="?update_status=<?php echo $order['id']; ?>&status=pending">Pending</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="?update_status=<?php echo $order['id']; ?>&status=processing">Processing</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="?update_status=<?php echo $order['id']; ?>&status=shipped">Shipped</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="?update_status=<?php echo $order['id']; ?>&status=delivered">Delivered</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="?update_status=<?php echo $order['id']; ?>&status=cancelled">Cancelled</a>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No orders found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new DataTable('#ordersTable', {
            responsive: true,
            order: [[5, 'desc']]
        });
    });
</script>

<?php require_once '../../src/footer.php'; ?>