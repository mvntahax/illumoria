<?php
require_once 'includes/header.php';
?>

<style>
    .btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: white;
        background: linear-gradient(135deg, #ec4899, #f472b6);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        font-weight: 600;
        text-align: center;
        white-space: nowrap;
        text-decoration: none;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.5s;
    }

    .btn-primary:hover::before {
        left: 100%;
    }
</style>

<?php
// Check if the user is logged in
if (isset($_SESSION['user'])) {
    // Get the user ID from the session.
    $userId = $_SESSION['user']['id'];

    // Get the status filter from the URL, or default to 'All'.
    $statusFilter = isset($_GET['status']) ? $_GET['status'] : 'All';

    // Retrieve order counts for each status.
    $allOrdersCount = mysqli_query($conn, "SELECT COUNT(*) AS count FROM orders WHERE user_id = $userId")->fetch_assoc()['count'];
    $pendingOrdersCount = mysqli_query($conn, "SELECT COUNT(*) AS count FROM orders WHERE user_id = $userId AND status = 'Pending'")->fetch_assoc()['count'];
    $processedOrdersCount = mysqli_query($conn, "SELECT COUNT(*) AS count FROM orders WHERE user_id = $userId AND status = 'Processing'")->fetch_assoc()['count'];
    $shippedOrdersCount = mysqli_query($conn, "SELECT COUNT(*) AS count FROM orders WHERE user_id = $userId AND status = 'Shipped'")->fetch_assoc()['count'];
    $deliveredOrdersCount = mysqli_query($conn, "SELECT COUNT(*) AS count FROM orders WHERE user_id = $userId AND status = 'Delivered'")->fetch_assoc()['count'];
    $cancelledOrdersCount = mysqli_query($conn, "SELECT COUNT(*) AS count FROM orders WHERE user_id = $userId AND status = 'Cancelled'")->fetch_assoc()['count'];

    // Build the main SQL query for orders, applying the status filter.
    $ordersSql = "SELECT * FROM orders WHERE user_id = $userId";
    if ($statusFilter !== 'All') {
        $ordersSql .= " AND status = '$statusFilter'";
    }
    $ordersSql .= " ORDER BY created_at DESC";
    $ordersResult = mysqli_query($conn, $ordersSql);
    ?>

    <section class="py-8 pt-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6 animate-fade-in-up">
                <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Your Account</span>
                <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Order History</h2>
                <p class="text-gray-600 font-light text-base sm:text-lg max-w-2xl mx-auto">
                    Review your recent orders, their status, and manage all your purchases in one convenient place.
                </p>
            </div>

            <div class="flex flex-wrap items-center justify-center mb-10 animate-fade-in-up">
                <nav class="flex flex-wrap justify-center gap-4 sm:gap-6 text-gray-600 text-lg font-medium">
                    <a href="?status=All"
                        class="whitespace-nowrap pb-1 <?= $statusFilter === 'All' ? 'text-primary-600 border-b-2 border-primary-500' : 'hover:text-primary-500 text-gray-600' ?>">All(<?= $allOrdersCount ?>)</a>
                    <a href="?status=Pending"
                        class="whitespace-nowrap pb-1 <?= $statusFilter === 'Pending' ? 'text-primary-600 border-b-2 border-primary-500' : 'hover:text-primary-500 text-gray-600' ?>">Pending(<?= $pendingOrdersCount ?>)</a>
                    <a href="?status=Processing"
                        class="whitespace-nowrap pb-1 <?= $statusFilter === 'Processing' ? 'text-primary-600 border-b-2 border-primary-500' : 'hover:text-primary-500 text-gray-600' ?>">Processing(<?= $processedOrdersCount ?>)</a>
                    <a href="?status=Shipped"
                        class="whitespace-nowrap pb-1 <?= $statusFilter === 'Shipped' ? 'text-primary-600 border-b-2 border-primary-500' : 'hover:text-primary-500 text-gray-600' ?>">Shipped(<?= $shippedOrdersCount ?>)</a>
                    <a href="?status=Delivered"
                        class="whitespace-nowrap pb-1 <?= $statusFilter === 'Delivered' ? 'text-primary-600 border-b-2 border-primary-500' : 'hover:text-primary-500 text-gray-600' ?>">Delivered(<?= $deliveredOrdersCount ?>)</a>
                    <a href="?status=Cancelled"
                        class="whitespace-nowrap pb-1 <?= $statusFilter === 'Cancelled' ? 'text-primary-600 border-b-2 border-primary-500' : 'hover:text-primary-500 text-gray-600' ?>">Cancelled(<?= $cancelledOrdersCount ?>)</a>
                </nav>
            </div>

            <div class="overflow-x-auto rounded-xl shadow-md animate-fade-in-up">
                <table class="w-full text-sm text-left text-gray-600">
                    <thead class="text-xs text-gray-700 uppercase bg-primary-50">
                        <tr>
                            <th scope="col" class="px-6 py-4">
                                <div class="flex items-center">
                                    Id
                                </div>
                            </th>
                            <th scope="col" class="px-6 py-4">Product Name</th>
                            <th scope="col" class="px-6 py-4">Payment</th>
                            <th scope="col" class="px-6 py-4">Status</th>
                            <th scope="col" class="px-6 py-4">Total</th>
                            <th scope="col" class="px-6 py-4">Ordered At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($ordersResult && mysqli_num_rows($ordersResult) > 0): ?>
                            <?php while ($order = mysqli_fetch_assoc($ordersResult)): ?>
                                <tr class="bg-white border-b border-primary-100 hover:bg-primary-50/50">
                                    <td class="px-6 py-4 font-medium text-gray-900">#<?= $order['order_number']; ?></td>
                                    <td class="px-6 py-4">
                                        <?php
                                        $orderId = $order['id'];
                                        $itemsSql = "SELECT products.name, products.image, order_items.quantity FROM order_items INNER JOIN products ON products.id = order_items.product_id WHERE order_items.order_id = $orderId";
                                        $itemResult = mysqli_query($conn, $itemsSql);
                                        ?>

                                        <div class="flex flex-col space-y-4">
                                            <?php if ($itemResult && mysqli_num_rows($itemResult) > 0): ?>
                                                <?php while ($item = mysqli_fetch_assoc($itemResult)): ?>
                                                    <div class="flex items-center space-x-4">
                                                        <img class="h-16 w-16 rounded-lg object-cover border border-gray-200"
                                                            src="<?= UPLOAD_PATH . $item['image']; ?>" alt="<?= $item['name']; ?>">

                                                        <div class="flex flex-col">
                                                            <h3 class="font-medium text-gray-900"><?= $item['name']; ?></h3>
                                                            <p class="text-sm text-gray-500">x<?= $item['quantity']; ?></p>
                                                        </div>
                                                    </div>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <div class="flex items-center space-x-4">
                                                    <span>No products found.</span>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4"><?= $order['payment']; ?></td>
                                    <td class="px-6 py-4">
                                        <?php
                                        $status = $order['status'];
                                        $statusClass = '';
                                        switch (strtolower($status)) {
                                            case 'pending':
                                                $statusClass = 'bg-gold-100 text-gold-800';
                                                break;
                                            case 'processing':
                                                $statusClass = 'bg-blush-100 text-blush-800';
                                                break;
                                            case 'shipped':
                                                $statusClass = 'bg-primary-100 text-primary-800';
                                                break;
                                            case 'delivered':
                                                $statusClass = 'bg-sage-100 text-sage-800';
                                                break;
                                            case 'cancelled':
                                                $statusClass = 'bg-gray-200 text-gray-700';
                                                break;
                                            default:
                                                $statusClass = 'bg-gray-100 text-gray-800';
                                        }
                                        ?>
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full <?= $statusClass; ?>"><?= ucfirst($status); ?></span>
                                    </td>
                                    <td class="px-6 py-4 font-semibold text-gray-800"><?= $settings['currency_symbol']; ?>
                                        <?= $order['total_amount']; ?></td>
                                    <td class="px-6 py-4 font-semibold text-gray-800">
                                        <?= date('Y-m-d', strtotime($order['created_at'])); ?>
                                        <br>
                                        <?= date('H:i:s', strtotime($order['created_at'])); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-8 text-gray-500">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <?php
    // This is the HTML that will be displayed if the user is NOT logged in.
} else {
    ?>
    <div id="empty-cart-message" class="text-center py-16">
        <div class="mb-8">
            <i class="fas fa-user-lock text-4xl md:text-6xl text-gray-300 mb-4 animate-bounce-gentle"></i>
        </div>
        <h3 class="font-playfair text-xl md:text-2xl font-semibold text-gray-700 mb-4">Please sign in to view your orders
        </h3>
        <p class="font-light text-gray-600 text-base md:text-lg mb-8 max-w-md mx-auto px-4">
            You need to be logged in to access the orders page. Please sign in or create an account.
        </p>
        <a href="/sign-in.php"
            class="inline-flex items-center btn-primary text-white px-6 md:px-8 py-3 md:py-4 rounded-full transition-all duration-300 font-semibold text-base md:text-lg shadow-md">
            <i class="fas fa-sign-in-alt mr-3"></i>
            Sign In
        </a>
    </div>
    <?php
}
require_once 'includes/footer.php';
?>