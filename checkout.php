<?php

require_once 'includes/header.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


require_once __DIR__ . '/mail/vendor/autoload.php';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$mail = new PHPMailer(true);

$success = $_SESSION['successMessage'] ?? '';
$error = $_SESSION['errorMessage'] ?? '';

if (isset($_POST['place-order'])) {
    mysqli_begin_transaction($conn);

    try {
        $user_id = (int) ($_SESSION['user']['id']);
        $total = (float) ($_SESSION['total']);
        $full_name = $_POST['fullname'];
        $address = $_POST['address'];
        $email = $_POST['email'];
        $work_phone_number = $_POST['workphonenumber'];
        $cell_number = $_POST['cellnumber'];
        $date_of_birth = $_POST['dateofbirth'];
        $category = $_POST['category'];
        $remarks = $_POST['remarks'];

        $insert_order_query = "INSERT INTO orders (user_id, total_amount) VALUES ('$user_id', '$total')";
        if (!mysqli_query($conn, $insert_order_query)) {
            throw new Exception("Error creating order record.");
        }

        $master_order_id = mysqli_insert_id($conn);

        $settingsResult = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings WHERE setting_key = 'order_prefix'");
        $settings = [];
        if ($settingsResult) {
            $row = mysqli_fetch_assoc($settingsResult);
            $settings['order_prefix'] = $row['setting_value'] ?? 'ORD';
        }

        $order_number_string = $settings['order_prefix'] . str_pad($master_order_id, 3, '0', STR_PAD_LEFT);
        $update_order_query = "UPDATE orders SET order_number = '$order_number_string' WHERE id = '$master_order_id'";
        if (!mysqli_query($conn, $update_order_query)) {
            throw new Exception("Error updating order number.");
        }

        $insert_user_details_query = "INSERT INTO checkout_information (user_id, order_id, name, address, email, work_phone_number, cell_number, date_of_birth, category, remarks) VALUES ('$user_id', '$master_order_id', '$full_name', '$address', '$email', '$work_phone_number', '$cell_number', '$date_of_birth', '$category', '$remarks')";
        if (!mysqli_query($conn, $insert_user_details_query)) {
            throw new Exception("Error inserting checkout information.");
        }

        $cart_query = "SELECT product_id, product_price, product_quantity FROM cart_items WHERE user_id = '$user_id'";
        $cart_result = mysqli_query($conn, $cart_query);
        if (!$cart_result) {
            throw new Exception("Error retrieving cart items.");
        }

        while ($item = mysqli_fetch_assoc($cart_result)) {
            $product_id = (int) $item['product_id'];
            $product_price = (float) $item['product_price'];
            $product_quantity = (int) $item['product_quantity'];
            $insert_items_query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$master_order_id', '$product_id', '$product_quantity', '$product_price')";
            if (!mysqli_query($conn, $insert_items_query)) {
                throw new Exception("Error inserting order items.");
            }
        }

        $delete_cart_query = "DELETE FROM cart_items WHERE user_id = '$user_id'";
        if (!mysqli_query($conn, $delete_cart_query)) {
            throw new Exception("Error clearing cart.");
        }

        mysqli_commit($conn);

        $products_in_order_email = '';
        $fetch_products_query = "SELECT oi.quantity, oi.price, p.name AS product_name 
                                 FROM order_items oi 
                                 JOIN products p ON oi.product_id = p.id 
                                 WHERE oi.order_id = '$master_order_id'";
        $fetch_products_result = mysqli_query($conn, $fetch_products_query);

        if ($fetch_products_result && mysqli_num_rows($fetch_products_result) > 0) {
            while ($item = mysqli_fetch_assoc($fetch_products_result)) {
                $product_name_from_db = htmlspecialchars($item['product_name']);
                $product_quantity = $item['quantity'];
                $product_price = $item['price'];
                $products_in_order_email .= '
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 8px 0; color: #555;">' . $product_name_from_db . '</td>
                        <td style="padding: 8px 0; text-align: center; color: #555;">' . $product_quantity . '</td>
                        <td style="padding: 8px 0; text-align: right; color: #555;">Rs. ' . number_format($product_price * $product_quantity) . '</td>
                    </tr>';
            }
        } else {
            $products_in_order_email = '<tr style="border-bottom: 1px solid #eee;"><td colspan="3" style="padding: 8px 0; text-align: center; color: #555;">No products found for this order.</td></tr>';
        }

        $settingsResult = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
        $settings = [];
        if ($settingsResult) {
            while ($row = mysqli_fetch_assoc($settingsResult)) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        }

        $order_subject = "Your Illumoria Order #" . $order_number_string . " Has Been Placed!";
        $order_message = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset=\"UTF-8\">
            <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
            <title>Your Illumoria Order Confirmation</title>
        </head>
        <body style=\"font-family: 'Inter', Arial, sans-serif; line-height: 1.6; color: #333333; margin: 0; padding: 0; background-color: #f4f4f4;\">
            <div style=\"max-width: 600px; margin: 20px auto; background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);\">
                <div style=\"text-align: center; padding-bottom: 20px; border-bottom: 1px solid #eeeeee; margin-bottom: 24px;\">
                    <h1 style=\"color: #be185d; margin: 0; font-size: 28px; font-weight: bold;\">Illumoria - Order Confirmation</h1>
                </div>

                <div class=\"content\">
                    <p style=\"margin-bottom: 16px; font-size: 18px;\">Hi <strong style=\"color: #db2777;\">" . htmlspecialchars($full_name) . "</strong>,</p>
                    <p style=\"margin-bottom: 16px;\">Thank you for your order! We're excited to confirm that your order #<strong style=\"color: #db2777;\">" . $order_number_string . "</strong> has been successfully placed and is now being processed.</p>
                    <p style=\"margin-bottom: 24px;\">Here are the details of your order:</p>

                    <table style=\"width: 100%; border-collapse: collapse; margin-bottom: 24px;\">
                        <thead style=\"background-color: #fbcfe8;\">
                            <tr>
                                <th style=\"padding: 12px 0; text-align: left; color: #be185d;\">Product</th>
                                <th style=\"padding: 12px 0; text-align: center; color: #be185d;\">Quantity</th>
                                <th style=\"padding: 12px 0; text-align: right; color: #be185d;\">Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            " . $products_in_order_email . "
                            <tr style=\"border-top: 2px solid #be185d; font-weight: bold;\">
                                <td colspan=\"2\" style=\"padding: 12px 0; text-align: right; color: #be185d;\">Total:</td>
                                <td style=\"padding: 12px 0; text-align: right; color: #be185d;\">Rs. " . number_format($total) . "</td>
                            </tr>
                        </tbody>
                    </table>

                    <h2 style=\"color: #be185d; font-size: 20px; font-weight: 600; margin-top: 32px; margin-bottom: 16px; border-bottom: 1px solid #fbcfe8; padding-bottom: 8px;\">Shipping Details:</h2>
                    <p style=\"margin-bottom: 8px;\"><strong>Name:</strong> " . htmlspecialchars($full_name) . "</p>
                    <p style=\"margin-bottom: 8px;\"><strong>Address:</strong> " . htmlspecialchars($address) . "</p>
                    <p style=\"margin-bottom: 8px;\"><strong>Email:</strong> " . htmlspecialchars($email) . "</p>
                    <p style=\"margin-bottom: 8px;\"><strong>Work Phone:</strong> " . htmlspecialchars($work_phone_number) . "</p>
                    <p style=\"margin-bottom: 24px;\"><strong>Cell Phone:</strong> " . htmlspecialchars($cell_number) . "</p>

                    <p style=\"margin-bottom: 24px;\">You can check your order status and tracking information here.</p>

                    <p style=\"text-align: center; margin-top: 32px; margin-bottom: 32px;\">
                        <a href=\"http://localhost/illumoria/orders.php\" style=\"display: inline-block; background-color: #db2777; color: #ffffff !important; padding: 12px 24px; border-radius: 100px; text-decoration: none; font-weight: bold; font-size: 18px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); transition: background-color 0.3s ease-in-out;\">
                            View Your Order
                        </a>
                    </p>
                </div>

                <div style=\"text-align: center; padding-top: 24px; border-top: 1px solid #eeeeee; margin-top: 32px; font-size: 14px; color: #666666;\">
                    <p style=\"margin-bottom: 8px;\">If you have any questions or need assistance, please reply to this email or <a href=\"http://localhost/illumoria/contact.php\" target=\"_blank\" style=\"color: #db2777; text-decoration: none;\">Contact Us</a>.</p>
                    <p style=\"margin-bottom: 4px;\">Thank you for shopping with Illumoria!</p>
                    <p style=\"font-weight: 600; color: #be185d; margin-top: 16px;\">Sincerely,<br>The Illumoria Team</p>
                    <p style=\"margin-top: 8px;\"><a href=\"https://www.illumoria.com\" target=\"_blank\" style=\"color: #db2777; text-decoration: none;\">www.illumoria.com</a></p>
                </div>
            </div>
        </body>
        </html>
        ";

        try {
            $mail->clearAllRecipients();
            $mail->isSMTP();
            $mail->Host = $settings['smtp_host'] ?? 'localhost';
            $mail->SMTPAuth = true;
            $mail->Username = $settings['smtp_username'] ?? 'root';
            $mail->Password = $settings['smtp_password'] ?? '';
            $mail->SMTPSecure = $settings['smtp_encryption'] === 'ssl' ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = (int) ($settings['smtp_port'] ?? 587);

            $mail->setFrom('illumoriapk@gmail.com', 'Illumoria - Order Confirmation');
            $mail->addAddress($email, $full_name);
            $mail->addReplyTo('illumoriapk@gmail.com', 'Illumoria Support');
            $mail->isHTML(true);
            $mail->Subject = $order_subject;
            $mail->Body = $order_message;

            $mail->send();
        } catch (Exception $e) {
            error_log("Order confirmation email could not be sent. Mailer Error: {$mail->ErrorInfo}");
        }

        setSuccessMessage("Your order '" . $order_number_string . "' has been placed successfully!");
        redirect('/checkout.php');
        exit();

    } catch (Exception $e) {
        mysqli_rollback($conn);
        setErrorMessage("Order placement failed: " . $e->getMessage());
        redirect('/checkout.php');
        exit();
    }
}
?>

<style>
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

    .input-icon {
        color: #ec4899;
        transition: all 0.3s ease;
    }

    select.input-focus {
        background-image: none;
    }

    @media (max-width: 640px) {
        .input-focus {
            font-size: 16px;
        }

        .submit-button {
            padding: 1rem 2rem;
            font-size: 1.125rem;
        }
    }

    @media (max-width: 480px) {
        .grid-cols-1.md\\:grid-cols-2 {
            gap: 1rem;
        }
    }

    .input-focus:valid:not(:placeholder-shown) {
        border-color: #10b981;
    }

    @media (hover: none) and (pointer: coarse) {

        .input-focus,
        .submit-button,
        {
        min-height: 48px;
    }
    }

    .toast-fade-out {
        opacity: 0;
        transform: translateY(-20px);
        transition: opacity 0.5s ease-out, transform 0.5s ease-out;
    }
</style>

<!-- Success -->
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
    <?php unset($_SESSION['successMessage']); endif; ?>

<!-- Error -->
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
<?php endif; ?>

<!--- Checkout Section --->
<section id="checkout" class="py-8 pt-20 flex items-center justify-center min-h-[calc(100vh-120px)] bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="animate-fade-in-up">
            <?php
            if (isset($_SESSION['user']) && isset($_SESSION['user']['id'])) {
                $userId = intval($_SESSION['user']['id']);
                $cartResult = mysqli_query($conn, "SELECT * FROM cart_items WHERE user_id = $userId");

                if ($cartResult && mysqli_num_rows($cartResult) > 0) {
                    ?>
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-8 sm:mb-10">
                    <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Final Step to
                        Fabulous</span>
                    <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Checkout information</h2>
                    <p class="text-gray-600 font-light text-base sm:text-lg max-w-2xl mx-auto">
                        Complete your purchase with our secure checkout
                    </p>
                </div>
                <form action="" method="POST" class="space-y-5 sm:space-y-6">
                    <div class="space-y-2">
                        <label for="name" class="flex items-center text-gray-700 font-medium text-base sm:text-lg">
                            <i class="fas fa-user text-pink-500 mr-2"></i>
                            Full Name
                        </label>
                        <input type="text" id="name" name="fullname"
                            class="input-focus w-full px-4 py-3 sm:py-4 bg-gray-50/60 border border-gray-200 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent placeholder-gray-400 text-gray-700 text-base sm:text-lg"
                            placeholder="Full Name" pattern="[A-Za-z\s]{3,}" title="Please enter at least 3 letters."
                            required>
                    </div>

                    <div class="space-y-2">
                        <label for="address" class="flex items-center text-gray-700 font-medium text-base sm:text-lg">
                            <i class="fas fa-map-marker-alt text-pink-500 mr-2"></i>
                            Complete Address
                        </label>
                        <input type="text" id="address" name="address"
                            class="input-focus w-full px-4 py-3 sm:py-4 bg-gray-50/60 border border-gray-200 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent placeholder-gray-400 text-gray-700 text-base sm:text-lg"
                            placeholder="Complete Address" pattern="[A-Za-z\s]{3,}"
                            title="Please enter at least 3 letters." required>
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="flex items-center text-gray-700 font-medium text-base sm:text-lg">
                            <i class="fas fa-envelope text-pink-500 mr-2"></i>
                            Email Address
                        </label>
                        <input type="email" id="email" name="email"
                            class="input-focus w-full px-4 py-3 sm:py-4 bg-gray-50/60 border border-gray-200 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent placeholder-gray-400 text-gray-700 text-base sm:text-lg"
                            placeholder="Email Address" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                        <div class="space-y-2">
                            <label for="work-phone"
                                class="flex items-center text-gray-700 font-medium text-base sm:text-lg">
                                <i class="fas fa-phone-alt text-pink-500 mr-2"></i>
                                Work Phone
                            </label>
                            <input type="tel" id="work-phone" name="workphonenumber"
                                class="input-focus w-full px-4 py-3 sm:py-4 bg-gray-50/60 border border-gray-200 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent placeholder-gray-400 text-gray-700 text-base sm:text-lg"
                                placeholder="Work Phone (Optional)" pattern="[0-9]{11}"
                                title="Please enter at least 11 numbers.">
                        </div>

                        <div class="space-y-2">
                            <label for="cell-phone"
                                class="flex items-center text-gray-700 font-medium text-base sm:text-lg">
                                <i class="fas fa-mobile-alt text-pink-500 mr-2"></i>
                                Cell Phone
                            </label>
                            <div>
                                <input type="tel" id="cell-phone" name="cellnumber"
                                    class="input-focus w-full px-4 py-3 sm:py-4 bg-gray-50/60 border border-gray-200 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent placeholder-gray-400 text-gray-700 text-base sm:text-lg"
                                    placeholder="Cell Phone" pattern="[0-9]{11}"
                                    title="Please enter at least 11 numbers." required>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="dob" class="flex items-center text-gray-700 font-medium text-base sm:text-lg">
                            <i class="fas fa-calendar-alt text-pink-500 mr-2"></i>
                            Date of Birth
                        </label>
                        <div>
                            <input type="date" id="dob" name="dateofbirth"
                                class="input-focus w-full px-4 py-3 sm:py-4 bg-gray-50/60 border border-gray-200 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent text-gray-700 text-base sm:text-lg"
                                required>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="category" class="flex items-center text-gray-700 font-medium text-base sm:text-lg">
                            <i class="fas fa-tags text-pink-500 mr-2"></i>
                            Order Category
                        </label>
                        <div class="relative">
                            <select id="category" name="category"
                                class="input-focus w-full pr-10 sm:pr-12 px-4 py-3 sm:py-4 bg-gray-50/60 border border-gray-200 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent text-gray-700 text-base sm:text-lg appearance-none cursor-pointer"
                                required>
                                <option value="" disabled selected>Select Category</option>
                                <option value="personal">Personal Use</option>
                                <option value="gift">Gift Order</option>
                                <option value="bulk">Bulk Purchase</option>
                                <option value="subscription">Subscribe & Save</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3 sm:pr-4 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down input-icon text-sm"></i>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="remarks" class="flex items-center text-gray-700 font-medium text-base sm:text-lg">
                            <i class="fas fa-comment-alt text-pink-500 mr-2"></i>
                            Special Instructions
                        </label>
                        <div>
                            <textarea id="remarks" name="remarks" rows="4"
                                class="input-focus w-full px-4 py-3 sm:py-4 bg-gray-50/60 border border-gray-200 rounded-xl sm:rounded-2xl focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-transparent placeholder-gray-400 text-gray-700 text-base sm:text-lg resize-none"
                                placeholder="Special instructions or remarks (optional)"></textarea>
                        </div>
                    </div>

                    <div class="pt-4 sm:pt-6">
                        <button type="submit" name="place-order" id="place-order"
                            class="submit-button btn-primary w-full py-3 sm:py-3 px-6 sm:px-8 text-white font-semibold text-lg sm:text-xl rounded-full focus:outline-none focus:ring-4 focus:ring-pink-300 focus:ring-opacity-50 transition-all duration-300">
                            <span class="flex items-center justify-center">
                                Place Order
                            </span>
                        </button>
                    </div>
                </form>
            </div>
            <?php
                } else {
                    ?>
            <!-- Empty Cart State -->
                    <div class="text-center py-16">
                        <div class="mb-8">
                            <i class="fas fa-clipboard-list text-4xl md:text-6xl text-gray-300 mb-4 animate-bounce-gentle"></i>
                        </div>
                        <h3 class="font-playfair text-xl md:text-2xl font-semibold text-gray-700 mb-4">Your cart is empty</h3>
                        <p class="text-gray-600 text-base md:text-lg mb-8 mx-auto px-4">
                            It looks like you haven't added anything to your cart yet.<br>Please add some products to proceed
                            with the checkout.
                        </p>
                        <a href="shop.php"
                            class="btn-primary inline-flex items-center text-white px-6 md:px-8 py-3 md:py-4 rounded-full transition-all duration-300 font-semibold text-base md:text-lg shadow-md">
                            <i class="fas fa-shopping-bag mr-3"></i>
                            Start Shopping
                        </a>
                    </div>
                    <?php
                }
            } else {
                // Handle case where user is not logged in or session is not set
                ?>
                <!-- Login Required State -->
                <div id="empty-cart-message" class="text-center py-16">
                    <div class="mb-8">
                        <i class="fas fa-user-lock text-4xl md:text-6xl text-gray-300 mb-4 animate-bounce-gentle"></i>
                    </div>
                    <h3 class="font-playfair text-xl md:text-2xl font-semibold text-gray-700 mb-4">Please sign in to
                        checkout</h3>
                    <p class="font-light text-gray-600 text-base md:text-lg mb-8 max-w-md mx-auto px-4">
                        You need to be logged in to access the checkout page. Please sign in or create an account.
                    </p>
                    <a href="/sign-in.php"
                        class="inline-flex items-center btn-primary text-white px-6 md:px-8 py-3 md:py-4 rounded-full hover:bg-primary-600 transition-all duration-300 font-semibold text-base md:text-lg shadow-md">
                        <i class="fas fa-sign-in-alt mr-3"></i>
                        Sign In
                    </a>
                </div>
                <?php
            }
            ?>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('form');
        const placeOrderButton = document.getElementById('place-order');
        const requiredInputs = document.querySelectorAll('input[required], select[required]');

        // Function to check form validity and toggle button state
        function checkFormValidity() {
            const isFormValid = form.checkValidity();
            placeOrderButton.disabled = !isFormValid;
            if (isFormValid) {
                placeOrderButton.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                placeOrderButton.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        // Initially disable the button on page load
        checkFormValidity();

        // Listen for input and change events on all required fields to check validity dynamically
        requiredInputs.forEach(input => {
            input.addEventListener('input', checkFormValidity);
            input.addEventListener('change', checkFormValidity); // For select elements
        });

        // Add focus/blur classes for styling
        const allInputs = document.querySelectorAll('input, select, textarea');
        allInputs.forEach(input => {
            input.addEventListener('focus', function () {
                this.classList.add('input-focused-state');
            });
            input.addEventListener('blur', function () {
                this.classList.remove('input-focused-state');
            });
        });

        // Handles button loading state and form submission
        if (form && placeOrderButton) {
            form.addEventListener('submit', function (e) {
                // The checkFormValidity function already ensures the button is disabled
                // if the form is invalid, but this is a final check.
                if (!this.checkValidity()) {
                    e.preventDefault();
                    return;
                }

                // Show spinner and disable the button upon valid submission
                const originalText = placeOrderButton.innerHTML;

                // Disabling the button is essential here to prevent double-clicks
                placeOrderButton.disabled = true;
                placeOrderButton.classList.add('cursor-not-allowed');

                placeOrderButton.innerHTML = '<span class="flex items-center justify-center"><svg class="animate-spin h-5 w-5 mr-3 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Placing Order...</span>';
                placeOrderButton.style.transform = 'scale(0.98)';
            });
        }
    });

    // Toast notifications script
    document.addEventListener('DOMContentLoaded', function () {
        function hideToast(toastElement) {
            if (toastElement) {
                toastElement.classList.add('toast-fade-out');
                setTimeout(() => {
                    toastElement.remove();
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

<?php require_once 'includes/footer.php'; ?>