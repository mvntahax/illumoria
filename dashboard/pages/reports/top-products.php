<?php
require_once '../../src/header.php';

$topProducts = [];

$sql_top_products = "
    SELECT 
        p.id, 
        p.name, 
        p.image, 
        p.price, 
        p.quantity,
        mc.name AS main_category_name,
        sc.name AS sub_category_name,
        COUNT(DISTINCT oi.order_id) AS order_count,
        SUM(oi.quantity) AS total_quantity,
        SUM(oi.quantity * oi.price) AS total_revenue
    FROM products p
    INNER JOIN order_items oi ON p.id = oi.product_id
    LEFT JOIN sub_categories sc ON p.category_id = sc.id
    LEFT JOIN main_categories mc ON sc.main_category_id = mc.id
    GROUP BY p.id
    HAVING total_quantity > 0
    ORDER BY total_revenue DESC
    LIMIT 10
";

$result = mysqli_query($conn, $sql_top_products);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $topProducts[] = $row;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Top Products Report</h1>
    <a href="<?php echo SITE_URL; ?>/dashboard/index.php"
        class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Dashboard
    </a>
</div>

<div class="card shadow mb-4" data-aos="fade-up" data-aos-delay="200">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Top Selling Products</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="topProductsTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Current Stock</th>
                        <th>Orders</th>
                        <th>Units Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topProducts)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No product sales data available</td>
                        </tr>
                    <?php else: ?>
                        <?php $rank = 1;
                        foreach ($topProducts as $product): ?>
                            <tr>
                                <td><?php echo $rank++; ?></td>
                                <td>
                                    <?php if (!empty($product['image'])): ?>
                                        <img src="<?php echo SITE_URL . UPLOAD_PATH . $product['image']; ?>"
                                            alt="<?php echo $product['name']; ?>" class="img-thumbnail"
                                            style="width: 50px; height: 50px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                            style="width: 50px; height: 50px;">
                                            <i class="fas fa-image text-secondary"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $product['name']; ?></td>
                                <td><?php echo $product['main_category_name'] ?? 'N/A'; ?> &gt;
                                    <?php echo $product['sub_category_name'] ?? 'N/A'; ?>
                                </td>
                                <td><?php echo $settings['currency_symbol']; ?>         <?php echo number_format($product['price']); ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($product['quantity'] <= 0): ?>
                                        <span class="badge bg-danger">Out of Stock</span>
                                    <?php elseif ($product['quantity'] < 10): ?>
                                        <span class="badge bg-warning text-dark"><?php echo $product['quantity']; ?> left</span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?php echo $product['quantity']; ?> in quantity</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $product['order_count'] ?? 0; ?></td>
                                <td><?php echo $product['total_quantity'] ?? 0; ?></td>
                                <td><?php echo $settings['currency_symbol']; ?>
                                    <?php echo number_format($product['total_revenue']) ?? 0; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7" data-aos="fade-up" data-aos-delay="300">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Sales Distribution</h6>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height:400px;">
                    <canvas id="salesDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5" data-aos="fade-up" data-aos-delay="400">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Top 10 Products</h6>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height:400px;">
                    <canvas id="topProductsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Initialize DataTable
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('topProductsTable')) {
            $('#topProductsTable').DataTable({
                order: [[7, 'desc']], // Sort by units sold by default
                pageLength: 10,
                responsive: true
            });
        }

        // Sales Distribution Chart (Bar Chart)
        const salesCtx = document.getElementById('salesDistributionChart');
        if (salesCtx) {
            const salesData = {
                labels: [<?php echo !empty($topProducts) ? "'" . implode("', '", array_map(function ($p) {
                    return addslashes($p['name']);
                }, array_slice($topProducts, 0, 10))) . "'" : ''; ?>],
                datasets: [{
                    label: 'Units Sold',
                    data: [<?php echo !empty($topProducts) ? implode(', ', array_map(function ($p) {
                        return $p['total_quantity'] ?? 0;
                    }, array_slice($topProducts, 0, 10))) : ''; ?>],
                    backgroundColor: 'rgba(78, 115, 223, 0.2)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 1
                }]
            };

            new Chart(salesCtx, {
                type: 'bar',
                data: salesData,
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Units Sold'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Products'
                            }
                        }
                    }
                }
            });
        }

        // Top 10 Products Pie Chart
        const topProductsCtx = document.getElementById('topProductsChart');
        if (topProductsCtx) {
            const pieData = {
                labels: [<?php echo !empty($topProducts) ? "'" . implode("', '", array_map(function ($p) {
                    return addslashes($p['name']);
                }, array_slice($topProducts, 0, 10))) . "'" : ''; ?>],
                datasets: [{
                    data: [<?php echo !empty($topProducts) ? implode(', ', array_map(function ($p) {
                        return $p['total_revenue'] ?? 0;
                    }, array_slice($topProducts, 0, 10))) : ''; ?>],
                    backgroundColor: [
                        '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
                        '#858796', '#5a5c69', '#f8f9fc', '#dddfeb', '#c9d2e2'
                    ],
                    hoverBackgroundColor: [
                        '#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617',
                        '#646675', '#454751', '#e9ebf2', '#c2c4db', '#a3b1c6'
                    ],
                    hoverBorderColor: "rgba(234, 236, 244, 1)",
                }]
            };

            new Chart(topProductsCtx, {
                type: 'doughnut',
                data: pieData,
                options: {
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    return context.label + ': <?php echo $settings['currency_symbol']; ?> ' + context.raw.toFixed(2);
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>

<?php require_once '../../src/footer.php'; ?>