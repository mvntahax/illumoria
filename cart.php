<?php

require_once 'includes/header.php';

$success = $_SESSION['successMessage'] ?? '';
$error = $_SESSION['errorMessage'] ?? '';

// Cart Items Deletion
if (isset($_POST['delete_item'])) {
    $userId = $_SESSION['user']['id'];
    $productId = (int) $_POST['delete_item'];

    if (is_numeric($productId) && $productId > 0) {
        $productId = (int) $productId;
        $userId = (int) $userId;

        $sql = "DELETE FROM cart_items WHERE user_id = $userId AND product_id = $productId";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            setSuccessMessage("Product removed from cart successfully.");
        } else {
            setErrorMessage("Failed to remove product from cart.");
        }
        redirect('/cart.php');
        exit();
    } else {
        redirect('/cart.php');
        exit();
    }

}

// Cart Items Updation
if (isset($_POST['update_quantity'])) {
    $userId = $_SESSION['user']['id'];
    $productId = (int) $_POST['productId'];

    $stockResult = mysqli_query($conn, "SELECT quantity FROM products WHERE id = $productId");
    if ($stockResult && mysqli_num_rows($stockResult) > 0) {
        $stockRow = mysqli_fetch_assoc($stockResult);
        $availableStock = (int) $stockRow['quantity'];
    } else {
        redirect('/cart.php');
        exit();
    }

    $cartResult = mysqli_query($conn, "SELECT product_quantity FROM cart_items WHERE user_id = $userId AND product_id = $productId");

    if ($cartResult && mysqli_num_rows($cartResult) > 0) {
        $cartRow = mysqli_fetch_assoc($cartResult);
        $currentQty = (int) $cartRow['product_quantity'];
        $newQty = $currentQty;

        if ($_POST['update_quantity'] === 'increase') {
            if ($currentQty < $availableStock) {
                $newQty = $currentQty + 1;
            } else {
                setErrorMessage('You have reached the maximum available stock for this item.');
                redirect('/cart.php');
                exit();
            }
        } elseif ($_POST['update_quantity'] === 'decrease') {
            $newQty = max(1, $currentQty - 1);
        }
        if ($newQty !== $currentQty) {
            $updateQuery = "UPDATE cart_items SET product_quantity = $newQty WHERE user_id = $userId AND product_id = $productId";
            mysqli_query($conn, $updateQuery);
        }
    }
    redirect('/cart.php');
    exit();
}
?>

<style>
    .bg-gradient-cosmic {
        background-size: 400% 400%;
        animation: gradientShift 15s ease infinite;
    }

    @keyframes gradientShift {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .glass-morphism {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .cart-item-card {
        transition: all 0.3s ease;
        border-radius: 16px;
        border: 1px solid rgba(229, 231, 235, 0.5);
    }

    .cart-item-card:hover {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(252, 231, 243, 0.3) 100%);
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(236, 72, 153, 0.1);
        border-color: rgba(236, 72, 153, 0.2);
    }

    .cart-item-row {
        transition: all 0.3s ease;
        border-radius: 16px;
    }

    .cart-item-row:hover {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.98) 0%, rgba(252, 231, 243, 0.3) 100%);
        transform: translateY(-3px);
        box-shadow: 0 15px 35px rgba(236, 72, 153, 0.12);
    }

    .quantity-input-group {
        display: flex;
        align-items: center;
        border: 1px solid #e5e7eb;
        border-radius: 9999px;
        overflow: hidden;
        background: white;
    }

    .quantity-input-group button {
        padding: 0.5rem 0.75rem;
        background-color: #f9fafb;
        border: none;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.15s ease;
        color: #374151;
        font-weight: 600;
    }

    .quantity-input-group button:hover {
        background-color: #f3f4f6;
        color: #ec4899;
    }

    .quantity-input-group button:active {
        transform: scale(0.95);
    }

    .quantity-input-group input {
        width: 3rem;
        text-align: center;
        border: none;
        background-color: transparent;
        font-weight: 600;
        color: #1f2937;
        -moz-appearance: textfield;
    }

    .quantity-input-group input::-webkit-outer-spin-button,
    .quantity-input-group input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .remove-btn:hover {
        color: #ec4899;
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

    @media (max-width: 768px) {
        .cart-table {
            display: none;
        }

        .cart-mobile {
            display: block;
        }

        .quantity-input-group {
            transform: scale(0.9);
        }
    }

    @media (min-width: 769px) {
        .cart-table {
            display: block;
        }

        .cart-mobile {
            display: none;
        }
    }

    .sticky-summary {
        position: sticky;
        top: 2rem;
    }

    @media (max-width: 1024px) {
        .sticky-summary {
            position: relative;
            top: 0;
        }
    }

    .quantity-btn {
        transition: all 0.2s ease;
    }

    .quantity-btn:hover {
        transform: scale(1.1);
        border-color: #db2777 !important;
    }

    .toast-fade-out {
        opacity: 0;
        transform: translateY(-20px);
        transition: opacity 0.5s ease-out, transform 0.5s ease-out;
    }
</style>

<?php if (!empty($success) && !isAdmin()): ?>
    <div id="successToast" class="fixed top-4 right-4 z-50 transition-all duration-500 ease-in-out">
        <div class="flex items-center p-3 text-green-700 bg-green-50 border border-green-200 rounded-lg shadow-md">
            <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="flex-1 text-sm font-medium">
                <?php echo $success; ?>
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

<?php if (!empty($error) && !isAdmin()): ?>
    <div id="errorToast" class="fixed top-4 right-4 z-50 transition-all duration-500 ease-in-out">
        <div class="flex items-center p-3 text-red-700 bg-red-100 border border-red-200 rounded-lg shadow-md">
            <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="flex-1 text-sm font-medium">
                <?php echo $error; ?>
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
    <?php unset($_SESSION['errorMessage']); endif; ?>

<section class="py-8 pt-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php
        $subTotal = 0;
        $_SESSION['total'] = 0;
        $shippingCost = $settings['shipping_fee'] ?? 0;
        $taxRate = $settings['tax_rate'] ?? 0;

        if (isset($_SESSION['user'])) {
            $userId = $_SESSION['user']['id'];
            $cartItems = [];

            $userId = (int) $_SESSION['user']['id'];

            $sql = "SELECT products.*, cart_items.product_quantity AS cart_quantity 
                        FROM products 
                        INNER JOIN cart_items 
                        ON products.id = cart_items.product_id 
                        WHERE cart_items.user_id = $userId";

            $cartItemsResult = mysqli_query($conn, $sql);

            if ($cartItemsResult) {
                if (mysqli_num_rows($cartItemsResult) > 0) {
                    $cartItems = mysqli_fetch_all($cartItemsResult, MYSQLI_ASSOC);
                    ?>
                    <div class="text-center mb-6 animate-fade-in-up">
                        <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Shopping Cart</span>
                        <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Your Cart</h2>
                        <p class="text-gray-600 font-light text-base sm:text-lg max-w-2xl mx-auto">
                            Review your selected items and proceed to checkout.
                        </p>
                    </div>
                    <div class="grid lg:grid-cols-3 gap-8">
                        <div class="lg:col-span-2">
                            <div class="cart-table overflow-x-auto rounded-xl shadow-md animate-fade-in-up">
                                <table class="w-full text-sm text-left text-gray-600">
                                    <thead class="text-xs text-gray-700 uppercase bg-primary-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-4">Product</th>
                                            <th scope="col" class="px-6 py-4">Price</th>
                                            <th scope="col" class="px-6 py-4">Quantity</th>
                                            <th scope="col" class="px-6 py-4">Total</th>
                                            <th scope="col" class="px-6 py-4">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($cartItems as $item) {
                                            $itemTotal = $item['price'] * $item['cart_quantity'];
                                            $subTotal += $itemTotal; ?>
                                            <tr class="bg-white border-b border-primary-100 hover:bg-primary-50/50">
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center space-x-3">
                                                        <img class="h-16 w-16 rounded-lg object-cover border border-gray-200"
                                                            src="<?php echo UPLOAD_PATH . $item['image']; ?>"
                                                            alt="<?php echo $item['name']; ?>">
                                                        <div>
                                                            <h3 class="font-medium text-gray-900"><?php echo $item['name']; ?></h3>
                                                            <p class="text-sm text-gray-500">In Stock: <?php echo $item['quantity']; ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 font-semibold text-gray-800">
                                                    <?php echo $settings['currency_symbol']; ?>
                                                    <?php echo number_format($item['price']); ?>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <form action="" method="POST" class="flex items-center">
                                                        <input type="hidden" name="productId" value="<?= $item['id']; ?>">
                                                        <button type="submit" name="update_quantity" value="decrease"
                                                            class="quantity-btn w-10 h-10 border-[1.5px] border-gray-100 bg-white rounded-full flex items-center justify-center transition-all">
                                                            <i class="fas fa-minus text-gray-700"></i>
                                                        </button>
                                                        <span
                                                            class="w-12 text-center font-medium"><?php echo $item['cart_quantity']; ?></span>
                                                        <button type="submit" name="update_quantity" value="increase"
                                                            class="quantity-btn w-10 h-10 border-[1.5px] border-gray-100 bg-white rounded-full flex items-center justify-center transition-all">
                                                            <i class="fas fa-plus text-gray-700"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                                <td class="px-6 py-4 font-semibold text-gray-800">
                                                    <?= $settings['currency_symbol']; ?>                 <?php echo $itemTotal; ?>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <form action="" method="POST" class="inline-block">
                                                        <button type="submit" name="delete_item" value="<?= $item['id']; ?>"
                                                            class="text-primary-600 hover:text-primary-800 font-medium text-sm transition-colors remove-btn"
                                                            onclick="return confirm('Are you sure you want to remove this item?')">
                                                            Remove
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="cart-mobile space-y-4 animate-fade-in-up">
                                <?php foreach ($cartItems as $item) {
                                    $itemTotal = $item['price'] * $item['cart_quantity'];
                                    ?>
                                    <div class="cart-item-card p-4 flex items-center gap-4 bg-white shadow-sm border border-gray-100">
                                        <img class="h-24 w-24 object-cover rounded-lg" src="<?php echo UPLOAD_PATH . $item['image']; ?>"
                                            alt="<?php echo $item['name']; ?>">
                                        <div class="flex-1">
                                            <h3 class="font-semibold text-gray-900 text-lg mb-1"><?php echo $item['name']; ?></h3>
                                            <p class="text-sm text-gray-500">Price: <span
                                                    class="font-medium text-gray-700"><?php echo $settings['currency_symbol']; ?>
                                                    <?php echo number_format($item['price']); ?></span></p>
                                            <p class="text-sm text-gray-500 mb-2">Total: <span
                                                    class="font-medium text-gray-700"><?= $settings['currency_symbol']; ?>
                                                    <?php echo number_format($itemTotal); ?></span></p>

                                            <div class="flex items-center justify-between">
                                                <form action="" method="POST" class="flex items-center">
                                                    <input type="hidden" name="productId" value="<?= $item['id']; ?>">
                                                    <button type="submit" name="update_quantity" value="decrease"
                                                        class="quantity-btn w-8 h-8 border-[1.5px] border-gray-100 bg-white rounded-full flex items-center justify-center">
                                                        <i class="fas fa-minus text-gray-700 text-xs"></i>
                                                    </button>
                                                    <span
                                                        class="w-8 text-center font-medium text-sm"><?php echo $item['cart_quantity']; ?></span>
                                                    <button type="submit" name="update_quantity" value="increase"
                                                        class="quantity-btn w-8 h-8 border-[1.5px] border-gray-100 bg-white rounded-full flex items-center justify-center">
                                                        <i class="fas fa-plus text-gray-700 text-xs"></i>
                                                    </button>
                                                </form>
                                                <form action="" method="POST" class="inline-block">
                                                    <button type="submit" name="delete_item" value="<?= $item['id']; ?>"
                                                        class="text-primary-500 hover:text-primary-700 text-sm transition-colors remove-btn"
                                                        onclick="return confirm('Are you sure you want to remove this item?')">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="lg:col-span-1 animate-fade-in-up">
                            <div class="bg-primary-50 rounded-xl p-6 sticky top-8 shadow-md">
                                <h3 class="font-playfair text-2xl font-bold text-gray-800 mb-6">Order Summary</h3>

                                <div class="space-y-4">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Subtotal</span>
                                        <span class="font-medium"><?php echo $settings['currency_symbol']; ?>
                                            <?php echo number_format($subTotal); ?></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Shipping</span>
                                        <span class="font-medium"><?php echo $settings['currency_symbol']; ?>
                                            <?php echo number_format($shippingCost); ?></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Tax</span>
                                        <span class="font-medium"><?php echo $settings['currency_symbol']; ?>
                                            <?php echo number_format($taxRate); ?></span>
                                    </div>
                                    <div class="border-t border-primary-200 pt-4">
                                        <?php $_SESSION['total'] = $subTotal + $shippingCost + $taxRate; ?>
                                        <div class="flex justify-between">
                                            <span class="text-xl font-bold text-gray-800">Total</span>
                                            <span
                                                class="text-xl font-bold text-gray-800"><?php echo $settings['currency_symbol']; ?>
                                                <?php echo number_format($_SESSION['total']); ?></span>
                                        </div>
                                    </div>
                                </div>

                                <a href="checkout.php" class="block w-full mt-6">
                                    <button id="checkout-btn"
                                        class="w-full btn-primary text-white py-3 rounded-full font-semibold transition-colors duration-200">
                                        Proceed to Checkout
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php
                } else { ?>
                    <div class="text-center py-16">
                        <div class="mb-8">
                            <i class="fas fa-shopping-bag text-4xl md:text-6xl text-gray-300 mb-4 animate-bounce-gentle"></i>
                        </div>
                        <h3 class="font-playfair text-xl md:text-2xl font-semibold text-gray-700 mb-4">Your cart is empty</h3>
                        <p class="font-light text-gray-600 text-base md:text-lg mb-8 max-w-md mx-auto px-4">
                            Discover our exquisite collection of jewelry and find the perfect piece for you
                        </p>
                        <a href="shop.php"
                            class="btn-primary inline-flex items-center text-white px-6 md:px-8 py-3 md:py-3 rounded-full transition-all duration-300 font-semibold text-base md:text-lg shadow-md">
                            <i class="fas fa-compass mr-3"></i>
                            Explore Collection
                        </a>
                    </div>
                    <?php
                }
            } else {
                echo "<div class='glass-morphism p-8 rounded-3xl shadow-md text-center'><p class='text-red-500 text-lg md:text-xl'>Error fetching cart items: " . mysqli_error($conn) . "</p></div>";
            }
        } else {
            ?>
            <div id="empty-cart-message" class="text-center py-16">
                <div class="mb-8">
                    <i class="fas fa-user-lock text-4xl md:text-6xl text-gray-300 mb-4 animate-bounce-gentle"></i>
                </div>
                <h3 class="font-playfair text-xl md:text-2xl font-semibold text-gray-700 mb-4">Please sign in to view your
                    cart</h3>
                <p class="font-light text-gray-600 text-base md:text-lg mb-8 max-w-md mx-auto px-4">
                    Sign in or register to start shopping and see your cart items.
                </p>
                <a href="/sign-in.php"
                    class="inline-flex items-center btn-primary text-white px-6 md:px-8 py-3 md:py-3 rounded-full hover:bg-primary-600 transition-all duration-300 font-semibold text-base md:text-lg shadow-md">
                    <i class="fas fa-sign-in-alt mr-3"></i>
                    Sign In
                </a>
            </div>
        <?php } ?>
    </div>
</section>

<script>
    // document.addEventListener('DOMContentLoaded', function() {
    //     document.querySelectorAll('.remove-btn').forEach(button => {
    //         button.addEventListener('click', function(e) {
    //             if (!confirm('Are you sure you want to remove this item from your cart?')) {
    //                 e.preventDefault();
    //                 return false;
    //             }
    //         });
    //     });

    const checkoutButton = document.getElementById('checkout-btn');
    if (checkoutButton) {
        checkoutButton.addEventListener('click', function (e) {
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="flex items-center justify-center"><svg class="animate-spin h-5 w-5 mr-3 text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Proceeding...</span>';
            this.style.transform = 'scale(0.98)';

            setTimeout(() => {
                this.style.transform = 'scale(1)';
                this.innerHTML = originalText;
            }, 200);
        });
    }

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

<?php require_once 'includes/footer.php'; ?>