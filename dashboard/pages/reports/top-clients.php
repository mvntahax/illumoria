<?php
require_once '../../src/header.php';

$topClients = [];
$sql_top_clients = "
    SELECT u.id, u.name, u.email, u.created_at,
           COUNT(o.id) AS order_count,
           SUM(o.total_amount) AS total_spent,
           MAX(o.created_at) AS last_order_date
    FROM users u
    LEFT JOIN orders o ON u.id = o.user_id
    WHERE u.role = 'user'
    GROUP BY u.id
    ORDER BY total_spent DESC
    LIMIT 10
";

$result = mysqli_query($conn, $sql_top_clients);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $topClients[] = $row;
    }
}

$months = [];
$newUsers = [];

$sql_monthly_users = "
    SELECT MONTH(created_at) AS month,
           YEAR(created_at) AS year,
           COUNT(*) AS count
    FROM users
    WHERE role = 'user'
      AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY YEAR(created_at), MONTH(created_at)
    ORDER BY YEAR(created_at), MONTH(created_at)
";

$result = mysqli_query($conn, $sql_monthly_users);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $monthName = date('M', mktime(0, 0, 0, $row['month'], 1));
        $months[] = $monthName . ' ' . $row['year'];
        $newUsers[] = $row['count'];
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
        $newUsers[] = 0;
    }
}
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4" data-aos="fade-up">
    <h1 class="h3 mb-0 text-gray-800">Top Clients Report</h1>
    <a href="<?php echo htmlspecialchars(SITE_URL); ?>/dashboard/index.php"
        class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Dashboard
    </a>
</div>

<div class="card shadow mb-4" data-aos="fade-up" data-aos-delay="200">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Top Spending Clients</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="topClientsTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined Date</th>
                        <th>Orders</th>
                        <th>Total Spent</th>
                        <th>Last Order</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topClients)): ?>
                        <tr>
                            <td colspan="8" class="text-center">No client data available</td>
                        </tr>
                    <?php else: ?>
                        <?php $rank = 1;
                        foreach ($topClients as $client): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($rank++); ?></td>
                                <td><?php echo htmlspecialchars($client['name']); ?></td>
                                <td><?php echo htmlspecialchars($client['email']); ?></td>
                                <td class="text-center">
                                    <?php echo htmlspecialchars(date('M d, Y', strtotime($client['created_at']))); ?>
                                </td>
                                <td><?php echo htmlspecialchars($client['order_count'] ?? 0); ?></td>
                                <td><?php echo htmlspecialchars($settings['currency_symbol']); ?>
                                    <?php echo htmlspecialchars(number_format($client['total_spent'] ?? 0)); ?>
                                </td>
                                <td class="text-center">
                                    <?php if (!empty($client['last_order_date'])): ?>
                                        <?php echo htmlspecialchars(date('M d, Y', strtotime($client['last_order_date']))); ?>
                                    <?php else: ?>
                                        No orders
                                    <?php endif; ?>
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
                <h6 class="m-0 font-weight-bold text-primary">New Customer Acquisition</h6>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height:400px;">
                    <canvas id="userAcquisitionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-5" data-aos="fade-up" data-aos-delay="400">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Top 10 Clients by Spending</h6>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height:400px;">
                    <canvas id="topClientsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Initialize DataTable
    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('topClientsTable')) {
            $('#topClientsTable').DataTable({
                order: [[5, 'desc']], // Sort by total spent by default
                pageLength: 10,
                responsive: true
            });
        }

        // Customer Acquisition Chart
        const acquisitionCtx = document.getElementById('userAcquisitionChart');
        if (acquisitionCtx) {
            const acquisitionData = {
                labels: [<?php echo !empty($months) ? "'" . implode("', '", array_map('htmlspecialchars', $months)) . "'" : ''; ?>],
                datasets: [{
                    label: 'New Customers',
                    data: [<?php echo !empty($newUsers) ? implode(', ', array_map('htmlspecialchars', $newUsers)) : ''; ?>],
                    backgroundColor: 'rgba(28, 200, 138, 0.2)',
                    borderColor: 'rgba(28, 200, 138, 1)',
                    borderWidth: 1,
                    tension: 0.4
                }]
            };

            new Chart(acquisitionCtx, {
                type: 'line',
                data: acquisitionData,
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'New Customers'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Month'
                            }
                        }
                    }
                }
            });
        }

        // Top 10 Clients Pie Chart
        const topClientsCtx = document.getElementById('topClientsChart');
        if (topClientsCtx) {
            const pieData = {
                labels: [<?php echo !empty($topClients) ? "'" . implode("', '", array_map(function ($c) {
                    return addslashes(htmlspecialchars($c['name']));
                }, array_slice($topClients, 0, 10))) . "'" : ''; ?>],
                datasets: [{
                    data: [<?php echo !empty($topClients) ? implode(', ', array_map(function ($c) {
                        return htmlspecialchars($c['total_spent'] ?? 0);
                    }, array_slice($topClients, 0, 10))) : ''; ?>],
                    backgroundColor: [
                        '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b',
                        '#858796', '#5a5c69', '#373a3c', '#2c3e50', '#7f8c8d'
                    ],
                    hoverBackgroundColor: [
                        '#2e59d9', '#17a673', '#2c9faf', '#dda20a', '#be2617',
                        '#6b6d7a', '#444654', '#202224', '#1f2d3d', '#6c7a7b'
                    ],
                    hoverBorderColor: "rgba(234, 236, 244, 1)",
                }]
            };

            new Chart(topClientsCtx, {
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
                                    return context.label + ': <?php echo htmlspecialchars($settings['currency_symbol']); ?> ' + context.raw.toFixed(2);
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