<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/functions.php';

if (!isAdmin()) {
    redirect('/sign-in.php');
}

$notificationCount = getUnreadNotificationsCount();
$notifications = getUnreadNotifications();

if (isset($_GET['mark_read']) && !empty($_GET['mark_read'])) {
    $notification_id = (int) $_GET['mark_read'];
    markNotificationAsRead($notification_id);
    redirect('/dashboard/index.php');
}

$settingsResult = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
$settings = [];

if ($settingsResult) {
    while ($row = mysqli_fetch_assoc($settingsResult)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../../uploads/favicon.ico" type="image/x-icon">
    <title><?php echo SITE_NAME; ?> - Admin | Made by @mvntahax</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Datatables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css" />

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Datatables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Heroicons -->
    <script src="https://unpkg.com/heroicons@2.0.18/24/outline/index.js" type="module"></script>
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Custom CSS -->
    <style>
        body {
            background: linear-gradient(135deg, rgba(236, 72, 153, 0.05) 0%, rgba(251, 207, 232, 0.1) 50%, rgba(253, 230, 240, 0.05) 100%),
                radial-gradient(circle at 20% 80%, rgba(238, 134, 56, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(245, 158, 11, 0.05) 0%, transparent 50%);
        }

        .text-primary {
            color: #db2777 !important;
        }

        .sidebar-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            /* bg-black/50 */
            z-index: 1015;
            display: none;
            opacity: 0;
            transition: opacity var(--transition-speed) ease;
        }

        .sidebar-backdrop.show {
            display: block;
            opacity: 1;
        }

        @media (min-width: 768px) {
            .sidebar-backdrop {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand navbar-light bg-white">
        <!-- Sidebar Toggle -->
        <button class="btn" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>

        <!-- Brand -->
        <div class="d-flex align-items-center ms-1 me-1">
            <div class="d-flex align-items-center me-1">
                <svg style="width: 28px; height: 28px;" viewBox="0 0 40 40" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <circle cx="20" cy="20" r="18" fill="url(#gradient1)" stroke="url(#gradient2)" stroke-width="2" />
                    <circle cx="15" cy="15" r="4" fill="rgba(255,255,255,0.8)" />
                    <circle cx="25" cy="18" r="3" fill="rgba(255,255,255,0.6)" />
                    <circle cx="20" cy="26" r="2" fill="rgba(255,255,255,0.9)" />
                    <defs>
                        <linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#ec4899" />
                            <stop offset="50%" stop-color="#f472b6" />
                            <stop offset="100%" stop-color="#f9a8d4" />
                        </linearGradient>
                        <linearGradient id="gradient2" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#db2777" />
                            <stop offset="100%" stop-color="#ec4899" />
                        </linearGradient>
                    </defs>
                </svg>
                <h4 class="ms-1 mt-2"
                    style="font-weight: 700; font-family: 'Playfair Display'; color: transparent; background-clip: text; background-image: linear-gradient(135deg, #ec4899, #f472b6, #f9a8d4);">
                    <?php echo $settings['site_name'] ?>
                </h4>
            </div>
        </div>

        <!-- Navbar Right Side -->
        <ul class="navbar-nav ms-auto">
            <!-- Notifications -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownNotifications" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-bell fa-fw"></i>
                    <?php if ($notificationCount > 0): ?>
                        <span class="bg-primary notification-badge"><?php echo $notificationCount; ?></span>
                    <?php endif; ?>
                </a>
                <div class="dropdown-menu dropdown-menu-end notification-dropdown"
                    aria-labelledby="navbarDropdownNotifications">
                    <h6 class="dropdown-header">Notifications</h6>
                    <?php if (count($notifications) > 0): ?>
                        <?php foreach ($notifications as $notification): ?>
                            <a class="dropdown-item notification-item unread"
                                href="?mark_read=<?php echo $notification['id']; ?>">
                                <div class="small text-gray-500">
                                    <?php echo date('F d, Y H:i', strtotime($notification['created_at'])); ?>
                                </div>
                                <div class="fw-bold"><?php echo $notification['title']; ?></div>
                                <div class="text-truncate"><?php echo $notification['message']; ?></div>
                            </a>
                        <?php endforeach; ?>
                        <a class="dropdown-item text-center small text-gray-500" href="#">Show All Notifications</a>
                    <?php else: ?>
                        <div class="dropdown-item text-center">No new notifications</div>
                    <?php endif; ?>
                </div>
            </li>

            <!-- User Information -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownUser" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="d-none d-md-inline me-1"><?php echo $_SESSION['admin']['name'] ?? 'Admin'; ?></span>
                    <i class="fas fa-user-circle fa-fw"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdownUser">
                    <a class="nav-link" href="/dashboard/pages/profile/index.php">
                        <i class="fas fa-fw fa-user"></i>
                        <span>Profile</span>
                    </a>
                    <a class="nav-link" href="/dashboard/pages/settings/index.php">
                        <i class="fas fa-fw fa-cog"></i>
                        <span>Settings</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="/sign-out.php">
                        <i class="fas fa-sign-out-alt fa-sm fa-fw me-2 text-gray-400"></i>
                        Sign out
                    </a>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <?php include_once __DIR__ . '/sidebar.php'; ?>

    <!-- Content -->
    <div class="content" id="content">
        <!-- Add this right after the sidebar include -->
        <div id="sidebarBackdrop" class="sidebar-backdrop"></div>