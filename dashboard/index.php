<?php

require_once 'src/header.php';

$counts = [
    'products' => 0,
    'sub_categories' => 0,
    'users' => 0,
    'orders' => 0,
    'main_categories' => 0,
    'contacts' => 0,
    'total_revenue' => 0,
    'notifications' => 0
];

// Get product count
$sql = "SELECT COUNT(*) as count FROM products";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $counts['products'] = $row['count'];
}

// Get sub-category count
$sql = "SELECT COUNT(*) as count FROM sub_categories";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $counts['sub_categories'] = $row['count'];
}

// Get user count
$sql = "SELECT COUNT(*) as count FROM users WHERE role = 'user'";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $counts['users'] = $row['count'];
}

// Get order count
$sql = "SELECT COUNT(*) as count FROM orders";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $counts['orders'] = $row['count'];
}

// Get main category count
$sql = "SELECT COUNT(*) as count FROM main_categories";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $counts['main_categories'] = $row['count'];
}

// Get contacts count
$sql = "SELECT COUNT(*) as count FROM contact_messages";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $counts['contacts'] = $row['count'];
}

// Get total revenue
$sql = "SELECT SUM(total_amount) as total FROM orders WHERE status = 'Delivered'";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $counts['total_revenue'] = number_format($row['total'] ?? 0);
}

// Get notifications count
$sql = "SELECT COUNT(*) as count FROM notifications WHERE is_read = 0";
$result = mysqli_query($conn, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $counts['notifications'] = $row['count'];
}

// Get monthly sales data for chart
$months = [];
$sales = [];

$sql = "SELECT 
        MONTH(created_at) AS month, 
        YEAR(created_at) AS year, 
        SUM(total_amount) AS total 
    FROM orders 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH) 
    AND status = 'delivered'
    GROUP BY YEAR(created_at), MONTH(created_at) 
    ORDER BY YEAR(created_at), MONTH(created_at);
    ";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $monthName = date('M', mktime(0, 0, 0, $row['month'], 1));
        $months[] = $monthName . ' ' . $row['year'];
        $sales[] = $row['total'];
    }
}

if (empty($months)) {
    $currentMonth = date('n');
    $currentYear = date('Y');

    for ($i = 5; $i >= 0; $i--) {
        $month = $currentMonth - $i;
        $year = $currentYear;

        if ($month <= 0) {
            $month += 12;
            $year -= 1;
        }

        $monthName = date('M', mktime(0, 0, 0, $month, 1));
        $months[] = $monthName . ' ' . $year;
        $sales[] = 0;
    }
}

// Get top products
$topProducts = [];
$sql = "SELECT p.id, p.name, p.image, COUNT(oi.id) as order_count, SUM(oi.quantity) as total_quantity 
        FROM products p 
        LEFT JOIN order_items oi ON p.id = oi.product_id 
        GROUP BY p.id 
        ORDER BY total_quantity DESC 
        LIMIT 5";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $topProducts[] = $row;
    }
}

// Get top clients
$topClients = [];
$sql = "SELECT u.id, u.name, u.email, COUNT(o.id) as order_count, SUM(o.total_amount) as total_spent 
        FROM users u 
        LEFT JOIN orders o ON u.id = o.user_id 
        WHERE u.role = 'user' 
        GROUP BY u.id 
        ORDER BY total_spent DESC 
        LIMIT 5";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $topClients[] = $row;
    }
}

?>

<style>
    /* Dashboard Card Styles */
    .dashboard-card {
        border-radius: var(--card-border-radius);
        transition: all var(--transition-speed) ease;
        overflow: hidden;
        border-left: none !important;
    }

    .dashboard-card .card-title {
        font-size: 0.8rem;
        letter-spacing: 0.05em;
        color: #6b7280;
    }

    .dashboard-card .counter {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-top: 0.5rem;
    }

    .icon-circle {
        height: 40px;
        width: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    /* Chart Styles */
    .chart-area {
        position: relative;
        height: 350px;
        margin: 0 -10px;
    }

    .card-header .dropdown-menu {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        padding: 1rem 0;
        min-width: 12rem;
        animation: dropdown-animation 0.3s ease forwards;
        transform-origin: top right;
    }

    .card-header .dropdown-header {
        padding: 0.5rem 1.5rem;
        font-weight: 600;
        color: var(--dark-color);
        border-bottom: 1px solid #e2e8f0;
    }

    .card-header .dropdown-item {
        padding: 0.75rem 1.5rem;
        color: #6b7280;
        font-weight: 500;
        transition: all var(--transition-speed) ease;
    }

    .card-header .dropdown-item:hover {
        background-color: rgba(99, 102, 241, 0.08);
        color: var(--primary-color);
    }

    .card-header .dropdown-divider {
        margin: 0.5rem 0;
        border-top-color: #e2e8f0;
    }

    /* Table Styles */
    .table {
        border-collapse: separate;
        border-spacing: 0 0.5rem;
    }

    .table thead th {
        border-bottom: none;
        color: #6b7280;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 1rem 1.5rem;
        background: rgba(236, 72, 153, 0.05);
    }

    .table tbody tr {
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        transition: all var(--transition-speed) ease;
    }

    .table tbody tr:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    .table tbody td {
        padding: 1rem 1.5rem;
        vertical-align: middle;
        border-top: none;
    }

    .table tbody tr td:first-child {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }

    .table tbody tr td:last-child {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }

    .product-info h6,
    .client-info h6 {
        font-weight: 600;
        color: var(--dark-color);
    }

    .text-muted {
        color: #94a3b8 !important;
    }

    /* Animation for counter */
    @keyframes count-up {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .counter {
        animation: count-up 1s ease-out forwards;
    }
</style>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <div>
        <h1 class="mb-0 text-gray-800">Admin Panel</h1>
        <p class="mt-2 text-gray-600">Welcome, <?php echo $_SESSION['admin']['name'] ?? 'Admin'; ?>! Here's your
            dashboard overview.</p>
    </div>
</div>

<div class="row">
    <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card dashboard-card border-0 shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 card-title">Products</div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800 counter"><?php echo $counts['products']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-primary text-white">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 progress-container">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card dashboard-card border-0 shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 card-title">Main Categories</div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800 counter">
                            <?php echo $counts['main_categories']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-warning text-white">
                            <i class="fas fa-folder"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 progress-container">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card dashboard-card border-0 shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 card-title">Contacts</div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800 counter"><?php echo $counts['contacts']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-info text-white">
                            <i class="fas fa-phone"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 progress-container">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="400">
        <div class="card dashboard-card border-0 shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 card-title">Total Revenue</div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800 counter">
                            <?php echo $settings['currency_symbol'];
                            echo $counts['total_revenue']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-success text-white">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 progress-container">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="500">
        <div class="card dashboard-card border-0 shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 card-title">Notifications</div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800 counter">
                            <?php echo $counts['notifications']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-success text-white">
                            <i class="fas fa-bell"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 progress-container">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="600">
        <div class="card dashboard-card border-0 shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 card-title">Sub Categories</div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800 counter">
                            <?php echo $counts['sub_categories']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-info text-white">
                            <i class="fas fa-sitemap"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 progress-container">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="700">
        <div class="card dashboard-card border-0 shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 card-title">Users</div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800 counter"><?php echo $counts['users']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-warning text-white">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 progress-container">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="800">
        <div class="card dashboard-card border-0 shadow h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-uppercase mb-1 card-title">Orders</div>
                        <div class="h2 mb-0 font-weight-bold text-gray-800 counter"><?php echo $counts['orders']; ?>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="icon-circle bg-primary text-white">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-3 progress-container">
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12" data-aos="fade-up" data-aos-delay="500">
        <div class="card shadow mb-4 border-0">
            <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-transparent border-bottom-0">
                <h6 class="m-0 font-weight-bold text-primary">Monthly Sales</h6>
            </div>
            <div class="card-body">
                <div class="chart-area">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="600">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-transparent border-bottom-0">
                <h6 class="m-0 font-weight-bold text-primary">Top Products</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Orders</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($topProducts) > 0): ?>
                                <?php foreach ($topProducts as $index => $product): ?>
                                    <tr class="product-row" data-aos="fade-up"
                                        data-aos-delay="<?php echo 650 + ($index * 50); ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if (!empty($product['image'])): ?>
                                                    <div class="product-img me-3">
                                                        <img src="<?php echo UPLOAD_PATH . $product['image']; ?>"
                                                            alt="<?php echo $product['name']; ?>" width="40" height="40"
                                                            class="rounded">
                                                    </div>
                                                <?php else: ?>
                                                    <div class="product-icon me-3 bg-primary text-white rounded p-2">
                                                        <i class="fas fa-box"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="product-info">
                                                    <h6 class="mb-0"><?php echo $product['name']; ?></h6>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $product['order_count'] ?? 0; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="me-2"><?php echo $product['total_quantity'] ?? 0; ?></span>
                                                <div class="progress" style="height: 5px; width: 60px;">
                                                    <div class="progress-bar bg-profile" role="progressbar"
                                                        style="width: <?php echo min(100, (($product['total_quantity'] ?? 0) > 0 ? ($product['total_quantity'] / array_column($topProducts, 'total_quantity')[0]) * 100 : 0)); ?>%"
                                                        aria-valuenow="<?php echo $product['total_quantity'] ?? 0; ?>"
                                                        aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">No products found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="700">
        <div class="card shadow mb-4 border-0">
            <div class="card-header py-3 bg-transparent border-bottom-0">
                <h6 class="m-0 font-weight-bold text-primary">Top Clients</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($topClients) > 0): ?>
                                <?php foreach ($topClients as $index => $client): ?>
                                    <tr class="client-row" data-aos="fade-up"
                                        data-aos-delay="<?php echo 750 + ($index * 50); ?>">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="client-icon me-3 bg-profile text-white rounded-circle p-2"
                                                    style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div class="client-info">
                                                    <h6 class="mb-0"><?php echo $client['name']; ?></h6>
                                                    <small class="text-muted"><?php echo $client['email']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo $client['order_count'] ?? 0; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="me-2"><?php echo $settings['currency_symbol']; ?>
                                                    <?php echo number_format($client['total_spent'] ?? 0); ?></span>
                                                <div class="progress" style="height: 5px; width: 60px;">
                                                    <div class="progress-bar bg-profile" role="progressbar"
                                                        style="width: <?php echo min(100, (($client['total_spent'] ?? 0) > 0 ? ($client['total_spent'] / array_column($topClients, 'total_spent')[0]) * 100 : 0)); ?>%"
                                                        aria-valuenow="<?php echo $client['total_spent'] ?? 0; ?>"
                                                        aria-valuemin="0" aria-valuemax="1000"></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center">No clients found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Sales Chart with enhanced styling
        var ctx = document.getElementById('salesChart').getContext('2d');

        // Create gradient
        var gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgb(236,72,153)');
        gradient.addColorStop(1, 'rgb(219, 39, 119)');

        var salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    label: 'Sales',
                    lineTension: 0.4,
                    backgroundColor: gradient,
                    borderColor: 'rgb(219, 39, 119)',
                    pointRadius: 4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: 'rgb(236,72,153)',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#ffffff',
                    pointHoverBorderColor: 'rgb(236,72,153)',
                    pointHoverBorderWidth: 3,
                    pointHitRadius: 10,
                    data: <?php echo json_encode($sales); ?>,
                }],
            },
            options: {
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        left: 10,
                        right: 25,
                        top: 25,
                        bottom: 0
                    }
                },
                scales: {
                    xAxes: [{
                        time: {
                            unit: 'month'
                        },
                        gridLines: {
                            display: false,
                            drawBorder: false
                        },
                        ticks: {
                            maxTicksLimit: 6
                        }
                    }],
                    yAxes: [{
                        ticks: {
                            maxTicksLimit: 5,
                            padding: 10,
                            callback: function (value, index, values) {
                                return '$' + value;
                            }
                        },
                        gridLines: {
                            color: 'rgb(234, 236, 244)',
                            zeroLineColor: 'rgb(234, 236, 244)',
                            drawBorder: false,
                            borderDash: [2],
                            zeroLineBorderDash: [2]
                        }
                    }],
                },
                legend: {
                    display: false
                },
                tooltips: {
                    backgroundColor: 'rgb(255,255,255)',
                    bodyFontColor: '#858796',
                    titleMarginBottom: 10,
                    titleFontColor: '#6e707e',
                    titleFontSize: 14,
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    xPadding: 15,
                    yPadding: 15,
                    displayColors: false,
                    intersect: false,
                    mode: 'index',
                    caretPadding: 10,
                    callbacks: {
                        label: function (tooltipItem, chart) {
                            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                            return datasetLabel + ': $' + tooltipItem.yLabel;
                        }
                    }
                }
            }
        });
    });
</script>

<?php require_once __DIR__ . '/src/footer.php'; ?>