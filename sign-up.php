<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/mail/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$success = $_SESSION['successMessage'] ?? '';
$error = $_SESSION['errorMessage'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sign-up'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm-password'];
    $role = 'user';

    if (empty($name) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } elseif ($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } else {
        try {
            $checkUserQuery = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
            $result = mysqli_fetch_assoc($checkUserQuery);

            if (mysqli_num_rows($checkUserQuery) > 0) {
                $error = "This email address is already registered.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $insertQuery = "INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$hashedPassword', '$role')";
                $result = mysqli_query($conn, $insertQuery);

                if ($result) {
                    // Welcome email
                    try {
                        $mail = new PHPMailer(true);
                        $settingsResult = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
                        $settings = [];

                        if ($settingsResult) {
                            while ($row = mysqli_fetch_assoc($settingsResult)) {
                                $settings[$row['setting_key']] = $row['setting_value'];
                            }
                        }

                        $mail->isSMTP();
                        $mail->Host = $settings['smtp_host'];
                        $mail->SMTPAuth = true;
                        $mail->Username = $settings['smtp_username'];
                        $mail->Password = $settings['smtp_password'];

                        if ($settings['smtp_encryption'] === 'tls') {
                            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        } elseif ($settings['smtp_encryption'] === 'ssl') {
                            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                        } else {
                            $mail->SMTPSecure = false;
                        }

                        $mail->Port = (int) $settings['smtp_port'];

                        // Recipients
                        $mail->setFrom('illumoriapk@gmail.com', 'Illumoria - Cosmetics & Jewellery');
                        $mail->addAddress($email, $name);
                        $mail->addReplyTo('no-reply@illumoria.com', 'No Reply');

                        // Content
                        $mail->isHTML(true);
                        $mail->Subject = "Welcome to Illumoria, " . $name . "! Your Journey to Beauty Starts Now!";
                        $mail->Body = "<!DOCTYPE html><html><head><meta charset=\"UTF-8\"><meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\"><title>Welcome to Illumoria!</title></head><body style=\"font-family:'Inter', Arial, sans-serif;line-height:1.6;color:#333333;margin:0;padding:0;background-color:#f4f4f4;\"><div style=\"max-width:600px;margin:20px auto;background:#ffffff;padding:30px;border-radius:8px;box-shadow:0 0 10px rgba(0,0,0,0.1);\"><div style=\"text-align:center;padding-bottom:20px;border-bottom:1px solid #eeeeee;margin-bottom:24px;\"><h1 style=\"color:#be185d;margin:0;font-size:28px;font-weight:bold;\">Welcome to Illumoria - Cosmetics &amp; Jewellery</h1></div><div class=\"content\"><p style=\"margin-bottom:16px;font-size:18px;\">Hi <strong style=\"color:#db2777;\">" . htmlspecialchars($name) . "</strong>!</p><p style=\"margin-bottom:16px;\">Welcome to the <strong style=\"color:#db2777;\">Illumoria family</strong>! We're absolutely thrilled to have you join us. Thank you for signing up and becoming a part of our community dedicated to <strong style=\"color:#db2777;\">beauty and elegance</strong>.</p><p style=\"margin-bottom:24px;\">At Illumoria, we believe that everyone deserves to feel confident and radiant. We've carefully curated a diverse collection of high-quality products designed to help you discover your best self.</p><h2 style=\"color:#be185d;font-size:22px;font-weight:600;margin-top:32px;margin-bottom:16px;border-bottom:1px solid #fbcfe8;padding-bottom:8px;\">What's Next?</h2><p style=\"margin-bottom:24px;\">Ready to explore? We invite you to dive into our exquisite collection and find your perfect match. Whether you're looking for luxurious skincare, captivating fragrances, or the latest in makeup trends, we have something special just for you.</p><p style=\"text-align:center;margin-top:32px;margin-bottom:32px;\"><a href=\"http://localhost/illumoria/shop.php\" style=\"display:inline-block;background-color:#db2777;color:#ffffff!important;padding:12px 24px;border-radius:100px;text-decoration:none;font-weight:bold;font-size:18px;box-shadow:0 4px 6px rgba(0,0,0,0.1);transition:background-color 0.3s ease-in-out;\">Shop Our Collection Now!</a></p><h2 style=\"color:#be185d;font-size:22px;font-weight:600;margin-top:32px;margin-bottom:16px;border-bottom:1px solid #fbcfe8;padding-bottom:8px;\">Start Your Exploration Here:</h2><ul style=\"list-style:none;padding:0;margin:0 0 24px 0;\"><li style=\"margin-bottom:12px;\"><strong style=\"color:#ec4899;\">Shop All Products:</strong><a href=\"http://localhost/illumoria/\" target=\"_blank\" style=\"color:#2563eb;text-decoration:none;\">www.illumoria.com/shop</a></li><li style=\"margin-bottom:12px;\"><strong style=\"color:#ec4899;\">New Arrivals:</strong><a href=\"http://localhost/illumoria/\" target=\"_blank\" style=\"color:#2563eb;text-decoration:none;\">www.illumoria.com/new-arrivals</a></li><li style=\"margin-bottom:12px;\"><strong style=\"color:#ec4899;\">Best Sellers:</strong><a href=\"http://localhost/illumoria/\" target=\"_blank\" style=\"color:#2563eb;text-decoration:none;\">www.illumoria.com/best-sellers</a></li></ul><h2 style=\"color:#be185d;font-size:22px;font-weight:600;margin-top:32px;margin-bottom:16px;border-bottom:1px solid #fbcfe8;padding-bottom:8px;\">Need a Little Inspiration?</h2><p style=\"margin-bottom:16px;\">Follow us on social media for your daily dose of beauty tips, exclusive offers, and sneak peeks of upcoming collections:</p><p style=\"text-align:center;margin-top:24px;\"><a href=\"#\" target=\"_blank\" style=\"display:inline-block;margin:0 8px;\"><img src=\"https://cdn-icons-png.flaticon.com/24/733/733579.png\" alt=\"Twitter\" style=\"width:32px;height:32px;border-radius:9999px;box-shadow:0 1px 2px rgba(0,0,0,0.05);vertical-align:middle;\"></a><a href=\"#\" target=\"_blank\" style=\"display:inline-block;margin:0 8px;\"><img src=\"https://cdn-icons-png.flaticon.com/512/220/220214.png\" alt=\"Pinterest\" style=\"width:32px;height:32px;border-radius:9999px;box-shadow:0 1px 2px rgba(0,0,0,0.05);vertical-align:middle;\"></a><a href=\"#\" target=\"_blank\" style=\"display:inline-block;margin:0 8px;\"><img src=\"https://cdn-icons-png.flaticon.com/24/2111/2111463.png\" alt=\"Instagram\" style=\"width:32px;height:32px;border-radius:9999px;box-shadow:0 1px 2px rgba(0,0,0,0.05);vertical-align:middle;\"></a><a href=\"#\" target=\"_blank\" style=\"display:inline-block;margin:0 8px;\"><img src=\"https://cdn-icons-png.flaticon.com/512/1384/1384060.png\" alt=\"Youtube\" style=\"width:32px;height:32px;border-radius:9999px;box-shadow:0 1px 2px rgba(0,0,0,0.05);vertical-align:middle;\"></a></p></div><div style=\"text-align:center;padding-top:24px;border-top:1px solid #eeeeee;margin-top:32px;font-size:14px;color:#666666;\"><p style=\"margin-bottom:8px;\">If you have any questions or need assistance, our friendly customer support team is always here to help. Simply reply to this email or <a href=\"http://localhost/illumoria/contact.php\" target=\"_blank\" style=\"color:#db2777;text-decoration:none;\">Contact Us</a>.</p><p style=\"margin-bottom:4px;\">Thank you once again for choosingria. We can't wait to see what beautiful discoveries you'll make!</p><p style=\"font-weight:600;color:#be185d;margin-top:16px;\">Warmly,<br>The Illumoria Team</p><p style=\"margin-top:8px;\"><a href=\"http://localhost/illumoria\" target=\"_blank\" style=\"color:#db2777;text-decoration:none;\">www.illumoria.com</a></p></div></div></div></body></html>";
                        $mail->send();
                    } catch (Exception $e) {
                        setErrorMessage("Registration successful, but the welcome email could not be sent. Mailer Error:{$mail->ErrorInfo}");
                    }
                    setSuccessMessage("Welcome to Illumoria! Your account has been created.");
                    redirect('/sign-in.php');
                } else {
                    setErrorMessage("Error: " . mysqli_error($conn));
                }
            }
        } catch (Exception $e) {
            setErrorMessage("An unexpected error occurred. Please try again later.");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="uploads/favicon.ico" type="image/x-icon">
    <title>Sign Up - <?php echo SITE_NAME; ?></title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <!-- Custom CSS -->
    <style>
        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .font-inter {
            font-family: 'Inter', sans-serif;
        }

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

        .input-focus {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .input-focus:focus {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px -5px rgba(236, 72, 153, 0.15);
            border-color: #db2777;
        }

        .input-focus:hover:not(:focus) {
            border-color: #f3e8ff;
            background-color: rgba(249, 250, 251, 0.8);
        }

        .hero-section {
            position: relative;
            background-image: url('/uploads/sign-up.webp');
            background-size: cover;
            background-position: center;
            background-attachment: scroll;
            min-height: 100vh;
        }

        .hero-overlay {
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.6) 0%, rgba(0, 0, 0, 0.4) 100%);
        }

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

        /* Password strength indicator */
        .password-strength {
            height: 4px;
            border-radius: 2px;
            margin-top: 8px;
            transition: all 0.3s ease;
        }

        .strength-weak {
            background-color: #ef4444;
            width: 33.33%;
        }

        .strength-medium {
            background-color: #f59e0b;
            width: 66.66%;
        }

        .strength-strong {
            background-color: #10b981;
            width: 100%;
        }

        /* Responsive improvements */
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
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .input-focus:valid:not(:placeholder-shown) {
            border-color: #10b981;
        }

        .input-focus:valid:not(:placeholder-shown)::after {
            content: '✓';
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #10b981;
            font-weight: bold;
        }

        /* Enhanced accessibility */
        .input-focus:focus-visible {
            outline: 2px solid #ec4899;
            outline-offset: 2px;
        }

        /* Loading state */
        .btn-loading {
            pointer-events: none;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.1);
            border-radius: inherit;
        }

        /* Terms checkbox styling */
        .checkbox-custom {
            appearance: none;
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid #d1d5db;
            border-radius: 0.375rem;
            position: relative;
            cursor: pointer;
            transition: all 0.2s;
        }

        .checkbox-custom:checked {
            background-color: #ec4899;
            border-color: #ec4899;
        }

        .checkbox-custom:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 0.875rem;
            font-weight: bold;
        }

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

        .toast-fade-out {
            opacity: 0;
            transform: translateY(-20px);
            transition: opacity 0.5s ease-out, transform 0.5s ease-out;
        }
    </style>
</head>

<body class="bg-gradient-custom font-inter antialiased">
    <!-- Error Toast -->
    <?php if (!empty($error) && !isAdmin()): ?>
        <div id="errorToast" class="fixed top-4 right-4 z-50 transition-all duration-500 ease-in-out">
            <div class="flex items-center p-3 text-red-700 bg-red-100 border border-red-200 rounded-lg shadow-md">
                <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="flex-1 text-sm font-medium"><?php echo $error; ?></div>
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
                        <?php echo SITE_NAME; ?>
                    </h1>
                    <p class="text-lg sm:text-xl lg:text-2xl font-light drop-shadow-md opacity-90">Illuminate Your
                        Beauty.</p>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="w-full lg:w-1/2 form-container-wrapper bg-gradient-custom">
            <div
                class="form-card form-animate bg-white/95 backdrop-blur-sm p-6 sm:p-8 lg:p-10 rounded-2xl shadow-md border border-white/20">
                <div class="text-center mb-8">
                    <h2 class="font-playfair text-2xl sm:text-3xl lg:text-4xl font-semibold text-primary-500 mb-3">
                        Create Your Account</h2>
                    <p class="text-gray-600 text-sm sm:text-base lg:text-lg leading-relaxed max-w-md mx-auto">Sign up to
                        explore luxury, beauty, and exclusive offers from Illumoria's Collection.</p>
                </div>

                <form action="" method="POST" class="space-y-5 sm:space-y-6" id="signupForm">
                    <!-- Name Field -->
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-medium text-gray-700">
                            <i class="fas fa-user text-primary-500 mr-2"></i>Full Name
                        </label>
                        <input type="text" id="name" name="name" placeholder="Enter your full name" required
                            minlength="2"
                            class="input-focus w-full px-4 py-3 sm:py-3.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-800 placeholder-gray-400 text-base sm:text-lg bg-gray-50/50">
                        <div class="text-xs text-gray-500 mt-1">Minimum 2 characters required</div>
                    </div>

                    <!-- Email Field -->
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            <i class="fas fa-envelope text-primary-500 mr-2"></i>Email Address
                        </label>
                        <input type="email" id="email" name="email" placeholder="you@example.com" required
                            class="input-focus w-full px-4 py-3 sm:py-3.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-800 placeholder-gray-400 text-base sm:text-lg bg-gray-50/50">
                        <div class="text-xs text-gray-500 mt-1">We'll never share your email</div>
                    </div>

                    <!-- Password Field -->
                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            <i class="fas fa-lock text-primary-500 mr-2"></i>Password
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" placeholder="At least 8 characters"
                                required minlength="8"
                                class="input-focus w-full px-4 py-3 sm:py-3.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-800 placeholder-gray-400 text-base sm:text-lg bg-gray-50/50 pr-12">
                            <button type="button" onclick="togglePassword('password')"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-primary-500 transition-colors duration-200">
                                <i class="fas fa-eye" id="password-toggle-icon"></i>
                            </button>
                        </div>
                        <!-- Password Strength Indicator -->
                        <div class="bg-gray-200 rounded-full h-1 mt-2">
                            <div class="password-strength bg-gray-200" id="password-strength"></div>
                        </div>
                        <div class="text-xs text-gray-500 mt-1" id="password-feedback">Password must contain at least 8
                            characters</div>
                    </div>

                    <!-- Confirm Password Field -->
                    <div class="space-y-2">
                        <label for="confirm-password" class="block text-sm font-medium text-gray-700">
                            <i class="fas fa-lock text-primary-500 mr-2"></i>Confirm Password
                        </label>
                        <div class="relative">
                            <input type="password" id="confirm-password" name="confirm-password"
                                placeholder="Confirm your password" required
                                class="input-focus w-full px-4 py-3 sm:py-3.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-gray-800 placeholder-gray-400 text-base sm:text-lg bg-gray-50/50 pr-12">
                            <button type="button" onclick="togglePassword('confirm-password')"
                                class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-primary-500 transition-colors duration-200">
                                <i class="fas fa-eye" id="confirm-password-toggle-icon"></i>
                            </button>
                        </div>
                        <div class="text-xs mt-1" id="password-match-feedback"></div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="flex items-start space-x-3">
                        <input type="checkbox" id="terms" name="terms" required
                            class="checkbox-custom mt-1 flex-shrink-0">
                        <label for="terms" class="text-sm text-gray-600 leading-relaxed cursor-pointer">I agree to the
                            <a href="#"
                                class="text-primary-500 hover:text-primary-600 font-medium hover:underline">Terms of
                                Service</a> and
                            <a href="#"
                                class="text-primary-500 hover:text-primary-600 font-medium hover:underline">Privacy
                                Policy</a>
                        </label>
                    </div>

                    <!-- Marketing Emails Checkbox -->
                    <div class="flex items-start space-x-3">
                        <input type="checkbox" id="marketing" name="marketing"
                            class="checkbox-custom mt-1 flex-shrink-0">
                        <label for="marketing" class="text-sm text-gray-600 leading-relaxed cursor-pointer">I'd like to
                            receive exclusive offers and beauty tips via email</label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" name="sign-up"
                        class="w-full btn-primary py-3 sm:py-4 rounded-full font-semibold text-lg sm:text-xl shadow-md focus:outline-none focus:ring-4 focus:ring-primary-500/30 transition-all duration-300"
                        id="submitBtn">
                        <span class="flex items-center justify-center">Create Account</span>
                    </button>
                </form>

                <!-- Sign In Link -->
                <p class="text-center text-gray-600 mt-6 text-sm sm:text-base">
                    Already have an account?
                    <a href="/sign-in.php"
                        class="text-primary-500 font-medium hover:text-primary-600 transition-colors duration-200 hover:underline">Sign
                        in here</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        /**
         * Toggles the visibility of a password field and changes the eye icon.
         * @param {string} fieldId The ID of the password input field.
         */
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleIcon = document.getElementById(fieldId + '-toggle-icon');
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

        /**
         * Checks the strength of the password and updates the UI.
         * @param {string} password The password string to check.
         */
        function checkPasswordStrength(password) {
            let strength = 0;
            let feedback = 'Password must contain at least 8 characters';
            let feedbackColorClass = 'text-gray-500';

            // Check length
            if (password.length >= 8) {
                strength += 1;
            }

            // Check for different character types
            if (password.match(/[a-z]+/)) strength += 1;
            if (password.match(/[A-Z]+/)) strength += 1;
            if (password.match(/[0-9]+/)) strength += 1;
            if (password.match(/[^A-Za-z0-9]+/)) strength += 1;

            const strengthBar = document.getElementById('password-strength');
            const feedbackEl = document.getElementById('password-feedback');
            strengthBar.className = 'password-strength';

            if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                feedback = 'Weak. Add uppercase, numbers, and symbols.';
                feedbackColorClass = 'text-red-500';
            } else if (strength <= 4) {
                strengthBar.classList.add('strength-medium');
                feedback = 'Medium strength. Consider adding more variety.';
                feedbackColorClass = 'text-yellow-600';
            } else {
                strengthBar.classList.add('strength-strong');
                feedback = 'Strong password!';
                feedbackColorClass = 'text-green-600';
            }

            feedbackEl.textContent = feedback;
            feedbackEl.className = `text-xs mt-1 ${feedbackColorClass}`;
        }

        /**
         * Checks if the passwords in both fields match.
         */
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            const feedback = document.getElementById('password-match-feedback');

            if (confirmPassword === '') {
                feedback.textContent = '';
                return;
            }

            if (password === confirmPassword) {
                feedback.textContent = 'Passwords match!';
                feedback.className = 'text-xs mt-1 text-green-600';
            } else {
                feedback.textContent = 'Passwords do not match';
                feedback.className = 'text-xs mt-1 text-red-500';
            }
        }

        document.getElementById('password').addEventListener('input', function () {
            checkPasswordStrength(this.value);
            checkPasswordMatch();
        });

        document.getElementById('confirm-password').addEventListener('input', function () {
            checkPasswordMatch();
        });

        document.getElementById('signupForm').addEventListener('submit', function (e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            const terms = document.getElementById('terms').checked;
            const submitBtn = document.getElementById('submitBtn');

            // Client-side check for password match
            if (password !== confirmPassword) {
                e.preventDefault();
                document.getElementById('password-match-feedback').textContent = 'Passwords do not match';
                document.getElementById('password-match-feedback').className = 'text-xs mt-1 text-red-500';
                return;
            }

            // Client-side check for terms and conditions
            if (!terms) {
                e.preventDefault();
                // You could add a visual cue here to alert the user
                return;
            }

            // Show loading state on button submit
            submitBtn.classList.add('btn-loading');
            submitBtn.innerHTML = '<span class="flex items-center justify-center"><svg class="animate-spin h-5 w-5 mr-3 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Creating Account...</span>';
        });

        document.addEventListener('DOMContentLoaded', function () {
            /**
             * Hides a toast notification with a fade-out effect.
             * @param {HTMLElement} toastElement The toast element to hide.
             */
            function hideToast(toastElement) {
                if (toastElement) {
                    toastElement.classList.add('toast-fade-out');
                    setTimeout(() => {
                        toastElement.style.display = 'none';
                    }, 3000);
                }
            }

            /**
             * Sets up a toast notification to auto-hide and respond to a close button.
             * @param {string} toastId The ID of the toast element.
             */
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