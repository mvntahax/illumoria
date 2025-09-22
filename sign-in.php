<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$success = $_SESSION['successMessage'] ?? '';
$error = $_SESSION['errorMessage'] ?? '';

if (isset($_SESSION['admin']) && isAdmin()) {
    redirect('dashboard/index.php');
    exit;
}

if (isLoggedIn()) {
    $redirect_url = '/index.php';
    if (isAdmin()) {
        $redirect_url = 'dashboard/index.php';
    }
    redirect($redirect_url);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sign-in'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        setErrorMessage('Please enter both email and password.');
        redirect('/sign-in.php');
    }

    $validateQuery = mysqli_query($conn, "SELECT id, name, email, password, role FROM users WHERE email = '$email'");

    if ($validateQuery && mysqli_num_rows($validateQuery) > 0) {
        $user = mysqli_fetch_assoc($validateQuery);

        if (password_verify($password, $user['password'])) {
            setSuccessMessage('Login successful! Welcome back, ' . $user['name'] . '.');

            if ($user['role'] === 'admin') {
                $_SESSION['admin'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                ];
                redirect('dashboard/index.php');
            } else {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                ];
                redirect('/index.php');
            }
        } else {
            setErrorMessage('Incorrect password. Please try again.');
            redirect('/sign-in.php');
        }
    } else {
        setErrorMessage('No account found with that email.');
        redirect('/sign-in.php');
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="uploads/favicon.ico" type="image/x-icon">
    <title>Sign In - <?php echo htmlspecialchars(SITE_NAME); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Base typography */
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap');

        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .font-inter {
            font-family: 'Inter', sans-serif;
        }

        /* Custom gradients and colors */
        .bg-gradient-custom {
            background: linear-gradient(135deg, #fdf2f8 0%, #fef7f0 50%, #f6f7f6 100%);
        }

        .text-primary-500 {
            color: #ec4899;
        }

        .text-primary-600 {
            color: #db2777;
        }

        .focus\:ring-primary-500:focus {
            --tw-ring-color: rgba(236, 72, 153, 0.5);
            --tw-ring-opacity: 1;
            box-shadow: var(--tw-ring-inset) 0 0 0 calc(2px + var(--tw-ring-offset-width)) var(--tw-ring-color);
        }

        /* Primary button styling with hover effect */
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

        /* Form container and card styling */
        .form-container-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 2rem 1rem;
        }

        .form-card {
            max-width: 95%;
            width: 100%;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        /* Input field focus and hover states */
        .input-focus {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-focus:focus {
            transform: translateY(-1px);
            border-color: #ec4899;
        }

        .input-focus:hover:not(:focus) {
            border-color: #f3e8ff;
            background-color: rgba(249, 250, 251, 0.8);
        }

        /* Hero section styling */
        .hero-section {
            position: relative;
            background-image: url('uploads/sign-in.webp');
            background-size: cover;
            background-position: center;
            background-attachment: scroll;
            min-height: 100vh;
        }

        .hero-overlay {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.4) 100%);
        }

        /* Animations */
        .hero-content {
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-animate {
            animation: slideInRight 0.8s ease-out;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive CSS */
        @media (max-width: 768px) {
            .hero-section {
                min-height: 60vh;
                background-attachment: scroll;
            }

            .form-container-wrapper {
                min-height: auto;
                padding: 1rem;
            }

            .form-card {
                margin-top: -2rem;
                position: relative;
                z-index: 10;
            }
        }

        @media (max-width: 640px) {
            .hero-section {
                min-height: 50vh;
            }

            .form-card {
                padding: 1.5rem !important;
                margin: 0 0.5rem;
            }
        }

        /* Input validation styles */
        .input-focus:invalid:not(:placeholder-shown) {
            border-color: #ef4444;
        }

        .input-focus:valid:not(:placeholder-shown) {
            border-color: #10b981;
        }

        .input-focus:focus-visible {
            outline: 1px solid #ec4899;
            outline-offset: 2px;
        }

        @media (hover: none) and (pointer: coarse) {

            .input-focus,
            .btn-primary {
                min-height: 48px;
            }
        }

        /* Toast notification animation */
        .toast-fade-out {
            opacity: 0;
            transform: translateY(-20px);
            transition: opacity 0.5s ease-out, transform 0.5s ease-out;
        }

        /* Scrollbar styling */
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

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-gradient-custom font-inter antialiased">

    <!-- Success Toast Notification -->
    <?php if (!empty($success) && !isAdmin()): ?>
        <div id="successToast" class="fixed top-4 right-4 z-50 transition-all duration-500 ease-in-out">
            <div class="flex items-center p-3 text-green-700 bg-green-50 border border-green-200 rounded-lg shadow-md">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1 text-sm font-medium">
                    <?php echo htmlspecialchars($success); ?>
                </div>
                <button type="button" onclick="this.parentElement.remove()"
                    class="ml-4 text-green-500 hover:text-green-700 p-1 rounded-md" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
        <?php unset($_SESSION['successMessage']); endif; ?>

    <!-- Error Toast Notification -->
    <?php if (!empty($error) && !isAdmin()): ?>
        <div id="errorToast" class="fixed top-4 right-4 z-50 transition-all duration-500 ease-in-out">
            <div class="flex items-center p-3 text-red-700 bg-red-100 border border-red-200 rounded-lg shadow-md">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1 text-sm font-medium">
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <button type="button" onclick="this.parentElement.remove()"
                    class="ml-4 text-red-500 hover:text-red-700 p-1 rounded-md" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>
        </div>
        <?php unset($_SESSION['errorMessage']); endif; ?>

    <div class="flex flex-col lg:flex-row min-h-screen">
        <!-- Hero Section -->
        <div class="hero-section w-full lg:w-1/2 flex items-center justify-center relative">
            <div class="hero-overlay absolute inset-0"></div>
            <div class="hero-content relative z-10 text-white text-center px-4 sm:px-6 lg:px-8">
                <div class="max-w-lg mx-auto">
                    <h1 class="font-playfair text-4xl sm:text-5xl lg:text-6xl font-bold mb-4 sm:mb-6 drop-shadow-2xl">
                        Illumoria
                    </h1>
                    <p class="text-lg sm:text-xl lg:text-2xl font-light drop-shadow-md opacity-90">
                        Unveil the Radiance Within.
                    </p>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="w-full lg:w-1/2 form-container-wrapper bg-gradient-custom">
            <div
                class="form-card form-animate bg-white/95 p-6 sm:p-8 lg:p-10 rounded-2xl shadow-md border border-white/20">
                <div class="text-center mb-8">
                    <h2 class="font-playfair text-2xl sm:text-3xl lg:text-4xl font-semibold text-primary-500 mb-3">
                        Welcome Back!
                    </h2>
                    <p class="text-gray-600 text-sm sm:text-base lg:text-lg leading-relaxed max-w-md mx-auto">
                        Sign in to access your account and continue your journey.
                    </p>
                </div>

                <form action="sign-in.php" method="POST" class="space-y-5 sm:space-y-6">
                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            <i class="fas fa-envelope text-primary-500 mr-2"></i>
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" required
                            class="input-focus w-full px-4 py-3 sm:py-3.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-800 placeholder-gray-400 text-base sm:text-lg bg-gray-50/50">
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            <i class="fas fa-lock text-primary-500 mr-2"></i>
                            Password
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="Your password" required
                                class="input-focus w-full px-4 py-3 sm:py-3.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-800 placeholder-gray-400 text-base sm:text-lg bg-gray-50/50 pr-12">
                            <button type="button" onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-primary-500 transition-colors duration-200"
                                aria-label="Toggle password visibility">
                                <i class="fas fa-eye" id="password-toggle-icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" name="sign-in" id="sign-in"
                        class="w-full btn-primary py-3 sm:py-4 rounded-full font-semibold text-lg sm:text-xl shadow-md focus:outline-none transition-all duration-300">
                        <span class="flex items-center justify-center">
                            Sign In
                        </span>
                    </button>
                </form>

                <!-- Sign Up Link -->
                <p class="text-center text-gray-600 mt-6 text-sm sm:text-base">
                    Don't have an account?
                    <a href="/sign-up.php"
                        class="text-primary-500 font-medium hover:text-primary-600 transition-colors duration-200 hover:underline">
                        Sign up here
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Toggles the visibility of the password field
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('password-toggle-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Handles the sign-in button click and loading animation
        const form = document.querySelector('form');
        const signInButton = document.getElementById('sign-in');

        if (form && signInButton) {
            form.addEventListener('submit', function (e) {
                // Only proceed with the loading state if the form is valid
                if (form.checkValidity()) {
                    const originalText = signInButton.innerHTML;
                    signInButton.innerHTML = '<span class="flex items-center justify-center"><svg class="animate-spin h-5 w-5 mr-3 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Signing In...</span>';
                    signInButton.style.transform = 'scale(0.98)';

                    setTimeout(() => {
                        signInButton.style.transform = 'scale(1)';
                        signInButton.innerHTML = originalText;
                    }, 1000);
                }
            });
        }

        // Sets up toast notifications to disappear automatically
        document.addEventListener('DOMContentLoaded', function () {
            function hideToast(toastElement) {
                if (toastElement) {
                    toastElement.classList.add('toast-fade-out');

                    setTimeout(() => {
                        toastElement.style.display = 'none';
                    }, 3000);
                }
            }

            function setupToast(toastId) {
                const toastElement = document.getElementById(toastId);
                if (toastElement) {
                    setTimeout(() => {
                        hideToast(toastElement);
                    }, 3000);
                    const closeButton = toastElement.querySelector('button');
                    if (closeButton) {
                        closeButton.addEventListener('click', () => {
                            hideToast(toastElement);
                        });
                    }
                }
            }

            setupToast('successToast');
            setupToast('errorToast');
        });
    </script>
</body>

</html>