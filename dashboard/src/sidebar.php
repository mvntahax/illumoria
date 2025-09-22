<div class="sidebar" id="sidebar">
    <!-- Sidebar Brand -->
    <div class="sidebar-brand d-flex align-items-center justify-content-center py-4">
        <div class="sidebar-brand-icon">
            <i class="fas fa-store"></i>
        </div>
        <div style="font-family: 'Playfair Display';" class="sidebar-brand-text mx-3">Admin Panel</div>
    </div>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Dashboard -->
    <div class="nav-item">
        <a class="nav-link" href="/dashboard/index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </div>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Interface</div>

    <!-- Nav Item - Categories Collapse Menu -->
    <div class="nav-item">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseCategories"
            aria-expanded="false" aria-controls="collapseCategories">
            <i class="fas fa-fw fa-folder"></i>
            <span>Categories</span>
        </a>
        <div id="collapseCategories" class="collapse" aria-labelledby="headingCategories" data-bs-parent="#sidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Category Options:</h6>
                <a class="collapse-item" href="/dashboard/pages/main-categories/view.php">View
                    Main Categories</a>
                <a class="collapse-item" href="/dashboard/pages/main-categories/add.php">Add Main
                    Categories</a>
                <a class="collapse-item" href="/dashboard/pages/sub-categories/view.php">View Sub
                    Categories</a>
                <a class="collapse-item" href="/dashboard/pages/sub-categories/add.php">Add Sub
                    Category</a>
            </div>
        </div>
    </div>

    <!-- Nav Item - Products Collapse Menu -->
    <div class="nav-item">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProducts"
            aria-expanded="false" aria-controls="collapseProducts">
            <i class="fas fa-fw fa-box"></i>
            <span>Products</span>
        </a>
        <div id="collapseProducts" class="collapse" aria-labelledby="headingProducts" data-bs-parent="#sidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Product Options:</h6>
                <a class="collapse-item" href="/dashboard/pages/products/view.php">View
                    Products</a>
                <a class="collapse-item" href="/dashboard/pages/products/add.php">Add Product</a>
            </div>
        </div>
    </div>

    <!-- Nav Item - Users -->
    <div class="nav-item">
        <a class="nav-link" href="/dashboard/pages/users/view.php">
            <i class="fas fa-fw fa-users"></i>
            <span>Users</span>
        </a>
    </div>

    <!-- Nav Item - Orders -->
    <div class="nav-item">
        <a class="nav-link" href="/dashboard/pages/orders/view.php">
            <i class="fas fa-fw fa-shopping-cart"></i>
            <span>Orders</span>
        </a>
    </div>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Reports</div>

    <!-- Nav Item - Reports Collapse Menu -->
    <div class="nav-item">
        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseReports"
            aria-expanded="false" aria-controls="collapseReports">
            <i class="fas fa-fw fa-chart-area"></i>
            <span>Reports</span>
        </a>
        <div id="collapseReports" class="collapse" aria-labelledby="headingReports" data-bs-parent="#sidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Report Options:</h6>
                <a class="collapse-item" href="<?php echo SITE_URL; ?>/dashboard/pages/reports/top-products.php">Top
                    Products</a>
                <a class="collapse-item" href="<?php echo SITE_URL; ?>/dashboard/pages/reports/top-clients.php">Top
                    Clients</a>
            </div>
        </div>
    </div>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">
</div>

<style>
    /* Enhanced Sidebar Styles */
    :root {
        /* Tailwind-inspired Color Palette - Updated to match theme */
        --primary-50: #fdf2f8;
        --primary-100: #fce7f3;
        --primary-200: #fbcfe8;
        --primary-300: #f9a8d4;
        --primary-400: #f472b6;
        --primary-500: #ec4899;
        /* Our new primary from theme */
        --primary-600: #db2777;
        --primary-700: #be185d;
        --primary-800: #9d174d;
        --primary-900: #831843;

        /* Blush Palette from theme */
        --blush-50: #fef7f0;
        --blush-100: #fdeee0;
        --blush-200: #fad4b6;
        --blush-300: #f6ba8c;
        --blush-400: #f2a062;
        --blush-500: #ee8638;
        --blush-600: #d4711e;
        --blush-700: #a15817;
        --blush-800: #6e3f10;
        --blush-900: #3b2609;

        /* Sage Palette from theme */
        --sage-50: #f6f7f6;
        --sage-100: #e3e8e3;
        --sage-200: #c7d2c7;
        --sage-300: #9fb19f;
        --sage-400: #7a917a;
        --sage-500: #5d755d;
        --sage-600: #4a5e4a;
        --sage-700: #3d4e3d;
        --sage-800: #333f33;
        --sage-900: #2d362d;

        /* Gold Palette from theme */
        --gold-50: #fffbeb;
        --gold-100: #fef3c7;
        --gold-200: #fde68a;
        --gold-300: #fcd34d;
        --gold-400: #fbbf24;
        --gold-500: #f59e0b;
        --gold-600: #d97706;
        --gold-700: #b45309;
        --gold-800: #92400e;
        --gold-900: #78350f;

        --gray-50: #f9fafb;
        --gray-100: #f3f4f6;
        --gray-200: #e5e7eb;
        --gray-300: #d1d5db;
        --gray-400: #9ca3af;
        --gray-500: #6b7280;
        /* Secondary color */
        --gray-600: #4b5563;
        --gray-700: #374151;
        --gray-800: #1f2937;
        --gray-900: #111827;
        /* Dark color */
        --gray-950: #030712;

        --green-500: #22c55e;
        /* Success color */
        --cyan-500: #06b6d4;
        /* Info color */
        --yellow-500: #eab308;
        /* Warning color */
        --red-500: #ef4444;
        /* Danger color */

        /* Layout Variables - Kept as is for structural integrity */
        --sidebar-width: 280px;
        --sidebar-collapsed-width: 70px;
        --header-height: 70px;

        /* Global Styling Variables */
        --card-border-radius: 0.75rem;
        /* 12px -> rounded-xl */
        --transition-speed: 0.3s;
        --default-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        /* shadow-md */
        --lg-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        /* shadow-lg */
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', sans-serif;
        /* Changed to Inter from theme */
        color: var(--gray-700);
        /* text-gray-700 */
        padding-top: var(--header-height);
        overflow-x: hidden;
        transition: background-color var(--transition-speed) ease;
    }

    a {
        text-decoration: none;
    }

    h1,
    h2,
    h3,
    h4,
    h5,
    h6 {
        font-weight: 600;
        font-family: 'Playfair Display', sans-serif;
    }

    .text-danger {
        color: var(--primary-600) !important;
        /* text-red-500 */
    }

    .text-success {
        color: var(--sage-600) !important;
        /* text-green-500 */
    }

    .text-warning {
        color: var(--gold-600) !important;
        /* text-yellow-500 */
    }

    .text-info {
        color: var(--blush-600) !important;
        /* text-gray-500 */
    }

    .text-primary {
        color: var(--gray-600) !important;
        /* text-primary-500 */
    }

    .alert-info {
        background-color: var(--primary-100) !important;
        /* bg-gray-500 */
        color: var(--primary-800) !important;
        /* text-gray-700 */
        border-color: var(--primary-300) !important;
        /* border-gray-300 */
    }

    .bg-profile {
        background: linear-gradient(135deg, var(--primary-500), var(--primary-300));
        /* Tailwind-like gradient */
    }

    .bg-primary {
        background-color: var(--primary-100) !important;
        /* bg-primary-500 */
        color: var(--primary-800) !important;
        /* text-primary-700 */
    }

    .bg-success {
        background-color: var(--sage-100) !important;
        /* bg-green-500 */
        color: var(--sage-800) !important;
        /* text-green-700 */
    }

    .bg-danger {
        background-color: var(--gray-200) !important;
        color: var(--gray-700) !important;
    }

    .bg-warning {
        background-color: var(--gold-100) !important;
        /* bg-yellow-500 */
        color: var(--gold-800) !important;
        /* text-yellow-700 */
    }

    .bg-info {
        background-color: var(--blush-100) !important;
        /* bg-gray-500 */
        color: var(--blush-800) !important;
        /* text-gray-700 */
    }

    input:focus,
    textarea:focus,
    select:focus {
        border-color: var(--primary-500) !important;
        outline: none !important;
        box-shadow: 0 0 0 1px var(--primary-500) !important;
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 5px;
        height: 5px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    ::-webkit-scrollbar-thumb {
        background: #ec4899;
        border-radius: 3px;
    }

    .form-check-input:checked {
        background-color: #ec4899;
        border-color: #ec4899;
    }

    .form-check-input:checked::after {
        content: '✓';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 0.875rem;
        font-weight: bold;
    }

    /* Header Styles */
    .navbar {
        height: var(--header-height);
        background-color: white;
        /* bg-white */
        box-shadow: var(--default-shadow);
        /* shadow-md */
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        transition: all var(--transition-speed);
        padding: 0 1.5rem;
    }

    .navbar-brand {
        font-weight: 700;
        /* font-bold */
        font-size: 1.5rem;
        /* text-2xl */
        color: var(--primary-600);
        /* text-primary-600 */
        display: flex;
        align-items: center;
        transition: all var(--transition-speed);
    }

    .navbar-brand:hover {
        color: var(--primary-700);
        /* text-primary-700 */
        transform: translateY(-2px);
        /* -translate-y-0.5 */
    }

    .navbar-brand i {
        font-size: 1.75rem;
        /* text-3xl */
        margin-right: 0.75rem;
        /* mr-3 */
        background: linear-gradient(45deg, var(--primary-600), var(--primary-400));
        /* Tailwind-like gradient */
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .navbar .dropdown-menu {
        position: absolute;
        right: 0;
        left: auto;
        border: none;
        border-radius: var(--card-border-radius);
        /* rounded-xl */
        box-shadow: var(--lg-shadow);
        /* shadow-lg */
        padding: 1rem 0;
        /* py-4 */
        min-width: 15rem;
        /* min-w-60 */
        animation: fadeIn 0.3s ease-out;
        /* Changed to use theme's fadeIn */
    }

    .navbar .nav-link {
        color: var(--gray-600);
        /* text-gray-600 */
        font-weight: 500;
        /* font-medium */
        padding: 0.5rem 1rem;
        /* py-2 px-4 */
        border-radius: 0.5rem;
        /* rounded-lg */
        transition: all var(--transition-speed);
        position: relative;
    }

    .navbar .nav-link:hover {
        color: var(--primary-600);
        /* text-primary-600 */
        background-color: var(--primary-50);
        /* bg-primary-50 */
    }

    /* Sidebar Styles */
    .sidebar {
        width: var(--sidebar-width);
        background: linear-gradient(135deg, var(--primary-700) 0%, var(--primary-500) 100%);
        /* Adjusted gradient to new primary */
        background-size: cover;
        /* Ensured cover for consistency */
        position: fixed;
        top: var(--header-height);
        left: 0;
        bottom: 0;
        z-index: 1020;
        transition: all var(--transition-speed) ease;
        overflow-y: auto;
        box-shadow: var(--lg-shadow);
        /* shadow-lg */
    }

    .sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }

    .sidebar.hidden {
        /* For desktop complete hide */
        width: 0;
        transform: translateX(-100%);
        opacity: 0;
        visibility: hidden;
    }

    .sidebar-brand {
        padding: 1.5rem;
        /* p-6 */
        color: white;
        /* text-white */
        font-weight: 700;
        /* font-bold */
    }

    .sidebar-brand-icon {
        font-size: 1.75rem;
        /* text-3xl */
        display: flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        /* h-10 */
        width: 40px;
        /* w-10 */
        background: rgba(255, 255, 255, 0.2);
        /* bg-white/20 */
        border-radius: 0.625rem;
        /* rounded-xl (slightly less than card for iconography) */
        margin-right: 1rem;
        /* mr-4 */
        transition: all var(--transition-speed);
    }

    .sidebar-brand-icon i {
        font-size: 2rem;
        /* text-4xl */
        /* Kept larger icon size */
        color: white;
        /* text-white */
    }

    .sidebar-brand-text {
        font-weight: 700;
        /* font-bold */
        font-size: 1.25rem;
        /* text-xl */
        margin-left: 0.5rem;
        /* ml-2 */
        transition: opacity var(--transition-speed);
    }

    .sidebar.collapsed .sidebar-brand-text {
        opacity: 0;
        width: 0;
        overflow: hidden;
        display: none;
        /* Hide completely */
    }

    .sidebar .nav-item {
        position: relative;
        margin: 0.25rem 1rem;
        /* my-1 mx-4 */
    }

    .sidebar .nav-link {
        color: rgba(255, 255, 255, 0.85);
        /* text-white/85 */
        padding: 0.75rem 1.5rem;
        /* py-3 px-6 */
        font-weight: 500;
        /* font-medium */
        font-size: 0.9rem;
        /* text-base (slightly smaller) */
        border-radius: 0.5rem;
        /* rounded-lg */
        display: flex;
        align-items: center;
        transition: all var(--transition-speed) ease;
        position: relative;
        overflow: hidden;
    }

    .sidebar .nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        /* w-1 */
        height: 100%;
        /* h-full */
        background-color: white;
        /* bg-white */
        transform: translateX(-4px);
        /* -translate-x-1 */
        transition: transform var(--transition-speed);
    }

    .sidebar .nav-link:hover {
        color: white;
        /* text-white */
        background-color: rgba(255, 255, 255, 0.15);
        /* bg-white/15 */
        transform: translateX(5px);
        /* translate-x-1.5 */
    }

    .sidebar .nav-link.active {
        color: white;
        /* text-white */
        background-color: rgba(255, 255, 255, 0.25);
        /* bg-white/25 */
        box-shadow: var(--default-shadow);
        /* shadow-md */
    }

    .sidebar .nav-link.active::before {
        transform: translateX(0);
    }

    .sidebar .nav-link i:not(.dropdown-indicator) {
        margin-right: 0.75rem;
        /* mr-3 */
        width: 1.25rem;
        /* w-5 */
        text-align: center;
        font-size: 1rem;
        /* text-base */
        transition: all var(--transition-speed) ease;
    }

    .sidebar.collapsed .nav-link span,
    .sidebar.collapsed .sidebar-heading,
    .sidebar.collapsed .dropdown-indicator {
        /* consolidated for collapsed sidebar */
        display: none;
    }

    .sidebar.collapsed .nav-link {
        justify-content: center;
        /* Center icon when collapsed */
        padding: 0.875rem;
        /* p-3.5 */
        margin: 0.25rem 0.5rem;
        /* Adjusted margin for collapsed state */
    }

    .sidebar.collapsed .nav-link i {
        margin-right: 0;
        font-size: 1.25rem;
        /* text-xl */
    }

    .sidebar.collapsed .sidebar-brand {
        justify-content: center;
    }

    .sidebar-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        /* border-t border-white/20 */
        margin: 1rem 1.5rem;
        /* my-4 mx-6 */
    }

    .sidebar-heading {
        color: rgba(255, 255, 255, 0.7);
        /* text-white/70 */
        font-size: 0.75rem;
        /* text-xs */
        font-weight: 700;
        /* font-bold */
        /* Changed to 700 from 600 */
        text-transform: uppercase;
        letter-spacing: 0.05em;
        /* tracking-wider */
        padding: 0.75rem 1.5rem;
        /* py-3 px-6 */
        margin-top: 0.5rem;
        /* mt-2 */
        transition: opacity var(--transition-speed);
    }

    /* Dropdown Animation - using theme's fadeIn for consistency */
    .sidebar .collapse {
        animation: fadeIn 0.3s ease-out;
        /* Changed to use theme's fadeIn */
    }

    .sidebar .collapse-inner {
        border-radius: 0.5rem;
        /* rounded-lg */
        /* Slightly adjusted from 0.625rem for consistency */
        margin: 0 1rem 1rem 3rem;
        /* mr-4 mb-4 ml-12 */
        box-shadow: var(--default-shadow);
        /* shadow-md */
        overflow: hidden;
        background-color: white;
        /* bg-white */
    }

    .sidebar.collapsed .collapse-inner {
        margin-left: 0.5rem;
        /* ml-2 */
        /* Adjusted for collapsed state */
    }

    .sidebar .collapse-header {
        color: var(--gray-600);
        /* text-gray-600 */
        font-size: 0.75rem;
        /* text-xs */
        font-weight: 700;
        /* font-bold */
        /* Changed to 700 from 600 */
        text-transform: uppercase;
        padding: 0.75rem 1rem;
        /* py-3 px-4 */
        background-color: var(--gray-50);
        /* bg-gray-50 */
        border-bottom: 1px solid var(--gray-200);
        /* border-b border-gray-200 */
    }

    .sidebar .collapse-item {
        display: block;
        color: var(--gray-600);
        /* text-gray-600 */
        /* Changed from gray-800 to gray-600 for consistency with other text */
        font-size: 0.85rem;
        /* text-sm (slightly smaller) */
        padding: 0.75rem 1rem;
        /* py-3 px-4 */
        transition: all var(--transition-speed) ease;
    }

    .sidebar .collapse-item:hover {
        color: var(--primary-600);
        /* text-primary-600 */
        background-color: var(--primary-50);
        /* bg-primary-50 */
        text-decoration: none;
    }

    /* Content Styles */
    .content {
        margin-left: var(--sidebar-width);
        padding: 1.5rem;
        /* p-6 */
        transition: all var(--transition-speed);
    }

    .content.expanded {
        margin-left: var(--sidebar-collapsed-width);
    }

    .content.full-width {
        /* When sidebar is completely hidden */
        margin-left: 0 !important;
    }

    @media (max-width: 767.98px) {

        /* Consolidated media query for mobile */
        .sidebar {
            width: 0;
            transform: translateX(-100%);
            box-shadow: none;
        }

        .sidebar.mobile-show {
            width: var(--sidebar-width);
            transform: translateX(0);
            box-shadow: var(--lg-shadow);
            /* shadow-lg */
        }

        .content {
            margin-left: 0;
        }

        .content.expanded {
            /* Redundant on mobile due to above */
            margin-left: 0;
        }

        .sidebar.mobile-show::after {
            /* Add overlay when sidebar is shown on mobile */
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            /* bg-black/50 */
            z-index: -1;
        }
    }

    /* Card Styles */
    .card {
        border: none;
        border-radius: var(--card-border-radius);
        /* rounded-xl */
        box-shadow: var(--default-shadow);
        /* shadow-md */
        margin-bottom: 1.5rem;
        /* mb-6 */
        transition: all var(--transition-speed);
        overflow: hidden;
        background-color: white;
        /* bg-white */
    }

    .card:hover {
        transform: translateY(-5px);
        /* -translate-y-1 */
        box-shadow: var(--lg-shadow);
        /* shadow-lg */
    }

    .card-header {
        background-color: white;
        /* bg-white */
        border-bottom: 1px solid var(--gray-100);
        /* border-b border-gray-100 */
        padding: 1.25rem 1.5rem;
        /* py-5 px-6 */
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .card-header h6 {
        font-weight: 600;
        /* font-semibold */
        font-size: 1.1rem;
        /* text-lg */
        margin: 0;
        color: var(--gray-800);
        /* text-gray-800 */
    }

    .badge {
        padding: 0.25rem 0.75rem;
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 9999px;
        display: inline-block;
        color: #fff;
        background-color: #ec4899;
    }

    /* Notification Styles */
    .notification-badge {
        background-color: var(--primary-600) !important;
        /* bg-primary-500 */
        position: absolute;
        top: 0.25rem;
        /* top-1 */
        right: 0.25rem;
        /* right-1 */
        font-size: 0.65rem;
        /* text-xs (slightly smaller) */
        height: 18px;
        /* h-4.5 */
        width: 18px;
        /* w-4.5 */
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        /* rounded-full */
        animation: pulseGlow 2s ease-in-out infinite;
        /* Changed to pulseGlow from theme */
        color: white !important;
        /* text-white */
    }

    .notification-dropdown {
        min-width: 22rem;
        /* min-w-88 */
        padding: 0;
        border-radius: var(--card-border-radius);
        /* rounded-xl */
        overflow: hidden;
    }

    .notification-item {
        white-space: normal;
        padding: 1rem;
        /* p-4 */
        border-bottom: 1px solid var(--gray-100);
        /* border-b border-gray-100 */
        transition: all var(--transition-speed);
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item:hover {
        background-color: var(--primary-50);
        /* bg-primary-50 */
    }

    .notification-item.unread {
        background-color: var(--primary-100);
        /* bg-primary-100 */
        position: relative;
    }

    .notification-item.unread::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 4px;
        /* w-1 */
        background-color: var(--primary-500);
        /* bg-primary-500 */
    }

    /* Timeline Styles */
    .timeline {
        position: relative;
        padding-left: 1.5rem;
        /* pl-6 */
        /* Adjusted from 30px/pl-7.5 to 1.5rem/pl-6 for consistency */
    }

    .timeline::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0.75rem;
        /* left-3 */
        /* Adjusted from 9px/left-2.25 to 0.75rem/left-3 for consistency */
        height: 100%;
        width: 1px;
        /* w-px */
        /* Adjusted from 2px/w-0.5 to 1px/w-px for consistency */
        background-color: var(--gray-200);
        /* bg-gray-200 */
    }

    .timeline-item {
        position: relative;
        margin-bottom: 1.25rem;
        /* mb-5 */
        /* Adjusted from 20px/mb-5 to 1.25rem/mb-5 */
    }

    .timeline-marker {
        position: absolute;
        left: -0.75rem;
        /* -left-3 */
        /* Adjusted from -30px/-left-7.5 to -0.75rem/-left-3 for consistency */
        width: 20px;
        /* w-5 */
        height: 20px;
        /* h-5 */
        border-radius: 9999px;
        /* rounded-full */
        border: 2px solid white;
        /* border-2 border-white */
        box-shadow: 0 0 0 2px var(--gray-200);
        /* shadow-gray-200 */
    }

    .timeline-content {
        padding-bottom: 0.625rem;
        /* pb-2.5 */
        /* Adjusted from 10px/pb-2.5 to 0.625rem/pb-2.5 */
    }

    .timeline-title {
        margin-bottom: 0.3125rem;
        /* mb-1.25 */
        /* Adjusted from 5px/mb-1.25 to 0.3125rem/mb-1.25 */
        font-weight: 600;
        /* font-semibold */
        color: var(--gray-800);
        /* text-gray-800 */
    }

    .timeline-date {
        font-size: 0.8rem;
        /* text-sm (slightly smaller) */
        color: var(--gray-500);
        /* text-gray-500 */
        margin-bottom: 0;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ec4899, #f472b6);
        background-color: var(--primary-500);
        border-color: var(--primary-500);
        color: white;
        font-size: 1rem;
        /* text-base */
        font-weight: 500;
        border-radius: 0.2rem;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        outline: none;
        box-shadow: none;
        display: inline-block;
        text-align: center;
        vertical-align: middle;
        user-select: none;
        border: 1px solid transparent;
        line-height: 1.5;
        padding: 0.25rem 0.5rem;
    }

    /* Hide by default like .d-none */
    .btn-primary.hide-sm {
        display: none !important;
    }

    /* Show as inline-block on small+ like .d-sm-inline-block */
    @media (min-width: 576px) {
        .btn-primary.hide-sm {
            display: inline-block !important;
        }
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

    .btn-primary:focus,
    .btn-primary:active,
    .btn-primary:hover {
        outline: none !important;
        box-shadow: none !important;
    }

    /* Toggle Button Animation */
    #sidebarToggle {
        background: none;
        border: none;
        color: var(--gray-600);
        /* text-gray-600 */
        font-size: 1.25rem;
        /* text-xl */
        width: 40px;
        /* w-10 */
        height: 40px;
        /* h-10 */
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        /* rounded-lg */
        transition: all var(--transition-speed);
        cursor: pointer;
    }

    #sidebarToggle:hover {
        color: var(--primary-600);
        /* text-primary-600 */
        background-color: var(--primary-50);
        /* bg-primary-50 */
        transform: rotate(90deg);
        /* rotate-90 */
    }

    #sidebarToggleBtn {
        background-color: rgba(255, 255, 255, 0.2);
        /* bg-white/20 */
        color: white;
        /* text-white */
        width: 40px;
        /* w-10 */
        height: 40px;
        /* h-10 */
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all var(--transition-speed) ease;
        border-radius: 9999px;
        /* rounded-full */
    }

    #sidebarToggleBtn:hover {
        background-color: rgba(255, 255, 255, 0.3);
        /* bg-white/30 */
    }

    #sidebarToggleBtn i {
        transition: transform var(--transition-speed) ease;
    }

    .sidebar.collapsed #sidebarToggleBtn i {
        transform: rotate(180deg);
    }

    .dropdown-indicator {
        margin-left: auto;
        transition: transform var(--transition-speed) ease;
    }

    .nav-link:not(.collapsed) .dropdown-indicator {
        transform: rotate(180deg);
    }

    .text-gradient {
        background: linear-gradient(135deg, #ec4899, #f472b6, #f9a8d4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        color: transparent;
        /* Fallback for browsers that don't support background-clip: text */
    }
</style>