<?php
// Require necessary configuration and function files.
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/functions.php';

// Redirect to dashboard if an admin session is active.
if (isset($_SESSION['admin']) && isAdmin()) {
    redirect('/dashboard/index.php');
    exit;
}

// Initialize product count for the shopping cart.
$productCount = 0;
if (isset($_SESSION['user'])) {
    $user = $_SESSION['user']['id'];
    // Query to get the count of products in the user's cart.
    $cartProducts = mysqli_query($conn, "SELECT COUNT(*) AS product_count FROM cart_items WHERE user_id = '" . $user . "'");
    if ($cartProducts) {
        $cartProduct = mysqli_fetch_assoc($cartProducts);
        // Check if the product count is set and assign it.
        if ($cartProduct && isset($cartProduct['product_count'])) {
            $productCount = (int) $cartProduct['product_count'];
        } else {
            $productCount = 0;
        }
    } else {
        $productCount = 0;
    }
} else {
    $productCount = 0;
}

// Retrieve general settings from the database.
$settingsResult = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
$settings = [];
if ($settingsResult) {
    // Populate settings array with key-value pairs.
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
    <link rel="icon" href="uploads/favicon.ico" type="image/x-icon">
    <title><?php echo SITE_NAME; ?> - Cosmetics &amp; Jewellery | Made by @mvntahax</title>
    <!-- External CSS & JS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/heroicons@2.0.18/24/outline/index.js" type="module"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Tailwind CSS Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#fdf2f8', 100: '#fce7f3', 200: '#fbcfe8', 300: '#f9a8d4',
                            400: '#f472b6', 500: '#ec4899', 600: '#db2777', 700: '#be185d',
                            800: '#9d174d', 900: '#831843',
                        },
                        blush: {
                            50: '#fef7f0', 100: '#fdeee0', 200: '#fad4b6', 300: '#f6ba8c',
                            400: '#f2a062', 500: '#ee8638', 600: '#d4711e', 700: '#a15817',
                            800: '#6e3f10', 900: '#3b2609',
                        },
                        sage: {
                            50: '#f6f7f6', 100: '#e3e8e3', 200: '#c7d2c7', 300: '#9fb19f',
                            400: '#7a917a', 500: '#5d755d', 600: '#4a5e4a', 700: '#3d4e3d',
                            800: '#333f33', 900: '#2d362d',
                        },
                        gold: {
                            50: '#fffbeb', 100: '#fef3c7', 200: '#fde68a', 300: '#fcd34d',
                            400: '#fbbf24', 500: '#f59e0b', 600: '#d97706', 700: '#b45309',
                            800: '#92400e', 900: '#78350f',
                        },
                    },
                    fontFamily: {
                        'playfair': ['Playfair Display', 'serif'],
                        'inter': ['Inter', 'sans-serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 1s ease-out',
                        'fade-in-up': 'fadeInUp 1s ease-out',
                        'slide-in-right': 'slideInRight 0.8s ease-out',
                        'slide-in-left': 'slideInLeft 0.8s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'shimmer': 'shimmer 2.5s linear infinite',
                        'glow': 'glow 2s ease-in-out infinite alternate',
                        'pulse-glow': 'pulseGlow 2s ease-in-out infinite',
                        'rotate-slow': 'rotateSlow 20s linear infinite',
                        'sparkle': 'sparkle 1.5s linear infinite',
                        'scale-in': 'scaleIn 1.5s ease-out',
                        'scale-hover': 'scaleHover 0.3s ease-in-out',
                        'pulse-soft': 'pulseSoft 2s ease-in-out infinite',
                        'gradientShift': 'gradientShift 15s ease infinite',
                        'spin-slow': 'spin 3s linear infinite',
                    },
                    keyframes: {
                        fadeIn: { '0%': { opacity: '0' }, '100%': { opacity: '1' } },
                        fadeInUp: { '0%': { opacity: '0', transform: 'translateY(40px)' }, '100%': { opacity: '1', transform: 'translateY(0)' } },
                        slideInRight: { '0%': { opacity: '0', transform: 'translateX(50px)' }, '100%': { opacity: '1', transform: 'translateX(0)' } },
                        slideInLeft: { '0%': { opacity: '0', transform: 'translateX(-50px)' }, '100%': { opacity: '1', transform: 'translateX(0)' } },
                        bounceGentle: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
                        float: { '0%, 100%': { transform: 'translateY(0px)' }, '50%': { transform: 'translateY(-20px)' } },
                        shimmer: {
                            '0%': { 'background-position': '-200% center', 'text-shadow': '0 0 10px rgba(219, 39, 119, 0.3)' },
                            '100%': { 'background-position': '200% center', 'text-shadow': '0 0 20px rgba(219, 39, 119, 0.8), 0 0 40px rgba(219, 39, 119, 0.4)' }
                        },
                        glow: { '0%': { boxShadow: '0 0 20px rgba(236, 72, 153, 0.3)' }, '100%': { boxShadow: '0 0 40px rgba(236, 72, 153, 0.6)' } },
                        pulseGlow: { '0%, 100%': { boxShadow: '0 0 20px rgba(236, 72, 153, 0.4)' }, '50%': { boxShadow: '0 0 40px rgba(236, 72, 153, 0.8)' } },
                        rotateSlow: { '0%': { transform: 'rotate(0deg)' }, '100%': { transform: 'rotate(360deg)' } },
                        sparkle: { '0%, 100%': { opacity: 0, transform: 'scale(0)' }, '50%': { opacity: 1, transform: 'scale(1)' } },
                        scaleIn: { '0%': { transform: 'scale(0.8)', opacity: 0 }, '100%': { transform: 'scale(1)', opacity: 1 } },
                        scaleHover: { '0%': { transform: 'scale(1)' }, '100%': { transform: 'scale(1.05)' } },
                        pulseSoft: { '0%, 100%': { opacity: '0.8' }, '50%': { opacity: '1' } },
                        gradientShift: { '0%': { backgroundPosition: '0% 50%' }, '50%': { backgroundPosition: '100% 50%' }, '100%': { backgroundPosition: '0% 50%' }, },
                        spin: { 'from': { transform: 'rotate(0deg)' }, 'to': { transform: 'rotate(360deg)' }, }
                    },
                    backgroundImage: {
                        'gradient-cosmic': 'linear-gradient(135deg, #fdf2f8 0%, #f0f9ff 25%, #fef7f0 50%, #f6f7f6 75%, #fdf2f8 100%)',
                        'gradient-shimmer': 'linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent)',
                    }
                }
            }
        };
    </script>
    <!-- Custom CSS Styles -->
    <style>
        :root {
            --color-primary-100: #fff0f5;
            --color-primary-200: #fde2e8;
            --color-primary-300: #fcc7da;
            --color-primary-400: #fa9dc2;
            --color-primary-500: #f772aa;
            --color-primary-600: #e84a8e;
            --color-primary-700: #d42273;
            --color-gray-50: #f9fafb;
            --color-gray-100: #f3f4f6;
            --color-gray-200: #e5e7eb;
            --color-gray-300: #d1d5db;
            --color-gray-400: #9ca3af;
            --color-gray-500: #6b7280;
            --color-gray-600: #4b5563;
            --color-gray-700: #374151;
            --color-gray-800: #1f2937;
            --color-gray-900: #111827;
        }

        /* Reset and basic box-sizing */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Text gradient for branding */
        .text-gradient {
            background: linear-gradient(135deg, #ec4899, #f472b6, #f9a8d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
        }

        /* General transition for interactive elements */
        .transition-all-ease {
            transition: all 0.3s ease-in-out;
        }

        /* Product card hover effects */
        .product-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-2px) scale(1.02);
        }

        /* Category card hover effects */
        .category-card {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .category-card:hover {
            transform: scale(1.01);
        }

        /* Shimmer effect for cards on hover */
        .category-card::before,
        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s ease;
        }

        .category-card:hover::before,
        .product-card:hover::before {
            left: 100%;
        }

        /* Placeholder shimmer effect for loading states (if applicable) */
        .shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }

        /* Keyframe animations for various effects */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        /* Menu item hover underline effect */
        .menu-item {
            transition: all 0.2s ease;
            position: relative;
        }

        .menu-item::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 50%;
            background-color: #ec4899;
            transition: all 0.3s ease;
        }

        .menu-item:hover::after {
            width: 100%;
            left: 0;
        }

        /* Smooth transitions for buttons and links */
        button,
        a,
        .quantity-btn {
            transition: all 0.3s ease !important;
        }

        /* Focus style for input fields */
        input:focus {
            border-color: var(--color-primary-500);
            outline: none;
        }

        /* Responsive styling for form containers */
        .form-container-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-grow: 1;
            padding: 1.5rem;
        }

        @media (min-width: 640px) {
            .form-container-wrapper {
                padding: 2rem;
            }
        }

        .form-card {
            flex-shrink: 0;
            margin: auto;
        }

        /* Adjustments for smaller screens and specific height/width combinations */
        @media (max-width: 767px),
        (max-height: 700px) and (min-width: 768px) {
            .form-card {
                padding: 1.5rem;
            }

            .form-card h2 {
                font-size: 2rem;
                margin-bottom: 0.5rem;
            }

            .form-card p {
                margin-bottom: 1.5rem;
            }

            .form-card .space-y-4>div {
                margin-bottom: 0.75rem;
            }

            .form-card .py-2\.5 {
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }

            .form-card .py-3 {
                padding-top: 0.65rem;
                padding-bottom: 0.65rem;
            }

            .form-card .mt-6 {
                margin-top: 1rem;
            }
        }

        /* Ensure vertical scrolling on small screens */
        @media (max-width: 767px) {
            body {
                overflow-y: auto;
            }
        }

        /* Custom scrollbar styling */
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

        /* Mobile menu display and animation */
        #mobileMenu.show {
            display: block;
            animation: slideInDown 0.3s ease-out forwards;
        }

        @keyframes slideInDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body class="font-inter min-h-screen overflow-x-hidden">

    <!-- Navbar Section -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 ease-in-out">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo and Site Name -->
                <div class="flex items-center">
                    <div class="flex items-center space-x-2">
                        <!-- SVG Logo with Gradients -->
                        <svg class="w-10 h-10" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="20" cy="20" r="18" fill="url(#gradient1)" stroke="url(#gradient2)"
                                stroke-width="2" />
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
                        <span class="text-2xl font-playfair font-bold text-gradient"><?php echo SITE_NAME; ?></span>
                    </div>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/index.php"
                        class="menu-item text-gray-700 hover:text-primary-600 transition-colors font-medium">Home</a>
                    <a href="/shop.php"
                        class="menu-item text-gray-700 hover:text-primary-600 transition-colors font-medium">Shop</a>

                    <!-- Categories Dropdown -->
                    <div class="relative group">
                        <button
                            class="text-gray-700 hover:text-primary-600 transition-colors font-medium flex items-center">
                            Categories
                            <svg class="w-4 h-4 ml-1 transition-transform group-hover:rotate-180" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div
                            class="absolute left-0 mt-0 w-48 bg-white rounded-lg shadow-md hidden group-hover:block transition-all duration-300 transform translate-y-2 group-hover:translate-y-0 z-50">
                            <div class="py-2">
                                <?php
                                $mainCategories = mysqli_query($conn, "SELECT * FROM main_categories WHERE status = 1");
                                if ($mainCategories) {
                                    foreach ($mainCategories as $mainCategory) {
                                        $subCategories = mysqli_query($conn, "SELECT * FROM sub_categories WHERE main_category_id = " . $mainCategory['id'] . " AND status = 1");
                                        ?>
                                        <div class="relative group/item">
                                            <a href="#"
                                                class="block px-4 py-2 text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors flex justify-between items-center cursor-default">
                                                <?php echo htmlspecialchars($mainCategory['name']); ?>
                                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 5l7 7-7 7" />
                                                </svg>
                                            </a>
                                            <div
                                                class="absolute py-2 top-0 left-full mt-0 ml-1 w-48 bg-white rounded-lg shadow-md hidden group-hover/item:block transition-all duration-300 z-50">
                                                <?php
                                                if ($subCategories) {
                                                    foreach ($subCategories as $subCategory) {
                                                        ?>
                                                        <a href="<?php echo '/shop.php?category_id=' . htmlspecialchars($subCategory['id']); ?>"
                                                            class="navbar-category-link block px-4 py-2 text-gray-700 hover:bg-primary-50 hover:text-primary-600"
                                                            data-category-id="<?php echo htmlspecialchars($subCategory['id']); ?>">
                                                            <?php echo htmlspecialchars($subCategory['name']); ?>
                                                        </a>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <a href="/about.php"
                        class="menu-item text-gray-700 hover:text-primary-600 transition-colors font-medium">About
                        Us</a>
                    <a href="/contact.php"
                        class="menu-item text-gray-700 hover:text-primary-600 transition-colors font-medium">Contact</a>
                </div>

                <!-- Right-aligned Icons and Buttons -->
                <div class="flex items-center space-x-4">
                    <!-- Search Input (Desktop) -->
                    <div class="relative hidden sm:block">
                        <form action="shop.php" method="POST">
                            <input type="text" name="search_query" placeholder="Search products..."
                                value="<?php echo isset($_POST['search_query']) ? htmlspecialchars($_POST['search_query']) : ''; ?>"
                                class="pl-10 pr-4 py-2 w-64 rounded-full bg-white bg-opacity-50 border border-pink-300 focus:outline-none focus:ring-2 focus:ring-primary-300 transition-all"
                                pattern="[A-Za-z\s]{3,}" title="Please enter at least 3 letters.">
                            <button type="submit" class="absolute left-3 top-2.5 text-gray-400"
                                style="background: none; border: none; padding: 0; cursor: pointer;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </button>
                        </form>
                    </div>

                    <!-- User Authentication Links (Desktop) -->
                    <?php if (isset($_SESSION['user'])) { ?>
                        <a href="/sign-out.php"
                            class="text-gray-700 hover:text-primary-600 transition-colors font-medium hidden sm:block">Sign
                            Out</a>
                        <a href="/orders.php" class="relative p-2 text-gray-700 hover:text-primary-600 transition-colors"
                            title="Order History">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 11a4 4 0 100-8 4 4 0 000 8zM12 14c-4.418 0-8 1.79-8 4v2h16v-2c0-2.21-3.582-4-8-4z" />
                            </svg>
                        </a>
                    <?php } else { ?>
                        <a href="/sign-in.php"
                            class="text-gray-700 hover:text-primary-600 transition-colors font-medium hidden sm:block">Sign
                            In</a>
                        <a href="/sign-up.php"
                            class="bg-primary-500 text-white px-4 py-2 rounded-full hover:bg-primary-600 transition-colors font-medium hidden sm:block">Sign
                            Up</a>
                    <?php } ?>

                    <!-- Shopping Cart Icon -->
                    <a href="/cart.php" id="cartBtn"
                        class="relative p-2 text-gray-700 hover:text-primary-600 transition-colors"
                        title="Shopping Cart">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4m2.6 8L6 6H3m3 7l1 4h10m0-4L12 2"></path>
                        </svg>
                        <span
                            class="absolute -top-1 -right-1 bg-primary-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"><?php echo $productCount; ?></span>
                    </a>

                    <!-- Mobile Menu Toggle Button -->
                    <button class="md:hidden p-2 text-gray-700" onclick="toggleMobileMenu()">
                        <svg class="w-6 h-6" id="menuIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default, shown with JS) -->
        <div id="mobileMenu"
            class="md:hidden hidden bg-white bg-opacity-95 backdrop-blur-lg border-t border-white border-opacity-30">
            <div class="px-4 py-4 space-y-2">
                <!-- Search Input (Mobile) -->
                <div class="relative w-full mb-4">
                    <form action="shop.php" method="POST">
                        <input type="text" name="search_query" placeholder="Search products..."
                            value="<?php echo isset($_POST['search_query']) ? htmlspecialchars($_POST['search_query']) : ''; ?>"
                            class="w-full pl-10 pr-4 py-2 rounded-full bg-gray-100 border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-300 transition-all"
                            pattern="[A-Za-z\s]{3,}" title="Please enter at least 3 letters.">
                        <button type="submit" class="absolute left-3 top-2.5 text-gray-400"
                            style="background: none; border: none; padding: 0; cursor: pointer;">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Mobile Navigation Links -->
                <a href="/index.php"
                    class="block py-2 text-gray-700 hover:text-primary-600 transition-colors font-medium">Home</a>
                <a href="/shop.php"
                    class="block py-2 text-gray-700 hover:text-primary-600 transition-colors font-medium">Shop</a>

                <!-- Mobile Categories Dropdown with Alpine.js -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="flex justify-between items-center w-full py-2 text-gray-700 hover:text-primary-600 transition-colors font-medium">
                        Categories
                        <svg class="w-4 h-4 transform transition-transform" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100"
                        x-transition:leave="transition ease-in duration-200"
                        x-transition:leave-start="opacity-100 scale-y-100" x-transition:leave-end="opacity-0 scale-y-0"
                        class="origin-top mt-2 pl-4 space-y-2">
                        <?php
                        $mainCategories = mysqli_query($conn, "SELECT * FROM main_categories WHERE status = 1");
                        if ($mainCategories) {
                            foreach ($mainCategories as $mainCategory) {
                                $subCategories = mysqli_query($conn, "SELECT * FROM sub_categories WHERE main_category_id = " . $mainCategory['id'] . " AND status = 1");
                                echo '<div x-data="{ subOpen: false }">';
                                echo '<button @click="subOpen = !subOpen" class="flex justify-between items-center w-full py-2 text-gray-700 hover:text-primary-600 transition-colors">';
                                echo '<span>' . htmlspecialchars($mainCategory['name']) . '</span>';
                                echo '<svg class="w-4 h-4 transform transition-transform" :class="{ \'rotate-180\': subOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>';
                                echo '</button>';
                                echo '<div x-show="subOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-y-100" x-transition:leave-end="opacity-0 scale-y-0" class="origin-top mt-2 pl-4 space-y-2">';
                                if ($subCategories) {
                                    foreach ($subCategories as $subCategory) {
                                        echo '<a href="shop.php?category_id=' . (int) $subCategory['id'] . '" class="block py-2 text-gray-600 hover:text-primary-500 transition-colors font-normal">' . htmlspecialchars($subCategory['name']) . '</a>';
                                    }
                                }
                                echo '</div>';
                                echo '</div>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <a href="/about.php"
                    class="block py-2 text-gray-700 hover:text-primary-600 transition-colors font-medium">About Us</a>
                <a href="/contact.php"
                    class="block py-2 text-gray-700 hover:text-primary-600 transition-colors font-medium">Contact</a>

                <!-- Mobile User Authentication Links -->
                <div class="pt-4 border-t border-gray-200 space-y-2">
                    <?php if (isset($_SESSION['user'])) { ?>
                        <a href="/sign-out.php"
                            class="block py-2 text-gray-700 hover:text-primary-600 transition-colors font-medium">Sign
                            Out</a>
                        <a href="/orders.php"
                            class="block py-2 text-gray-700 hover:text-primary-600 transition-colors font-medium">My
                            Profile</a>
                    <?php } else { ?>
                        <a href="/sign-in.php"
                            class="block py-2 text-gray-700 hover:text-primary-600 transition-colors font-medium">Sign
                            In</a>
                        <a href="/sign-up.php"
                            class="block py-2 bg-primary-500 text-white text-center rounded-full hover:bg-primary-600 transition-colors font-medium">Sign
                            Up</a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </nav>
    <!-- JavaScript for Navbar functionality and AOS -->
    <script>
        // Initialize AOS (Animate On Scroll) library.
        AOS.init();

        /**
         * Toggles the visibility of the mobile menu and changes the menu icon.
         */
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            const menuIcon = document.getElementById('menuIcon');
            const isOpen = mobileMenu.classList.contains('show');

            if (isOpen) {
                // If menu is open, hide it and set icon to 'hamburger'.
                mobileMenu.classList.remove('show');
                menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>`;
            } else {
                // If menu is closed, show it and set icon to 'close'.
                mobileMenu.classList.add('show');
                menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>`;
            }
        }

        const navbar = document.getElementById('navbar');
        /**
         * Handles the scroll event to add or remove styles from the navbar.
         * Adds blur and border when scrolled down, removes them when at the top.
         */
        const handleScroll = () => {
            if (window.scrollY > 25) {
                navbar.classList.add('backdrop-blur-md', 'bg-white/80', 'border-b', 'border-black/20');
            } else {
                navbar.classList.remove('backdrop-blur-md', 'bg-white/80', 'border-b', 'border-black/20');
            }
        };

        // Attach the scroll event listener to the window.
        window.addEventListener('scroll', handleScroll);
    </script>
    <!-- Alpine.js for interactive elements (e.g., mobile categories dropdown) -->
    <script src="//unpkg.com/alpinejs" defer></script>