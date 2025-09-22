<?php
require_once 'includes/header.php';

$success = $_SESSION['successMessage'] ?? '';
$error = $_SESSION['errorMessage'] ?? '';

if (isset($_POST['add-to-cart'])) {
    if (!isset($_SESSION['user'])) {
        setErrorMessage("You must be signed in to add to cart.");
        redirect("/sign-in.php");
        exit();
    }

    $userId = $_SESSION['user']['id'];
    $productId = $_POST['productId'];
    $productPrice = $_POST['productPrice'];
    $productQuantity = $_POST['productQuantity'];

    $checkCart = mysqli_query($conn, "SELECT id, product_quantity FROM cart_items WHERE user_id = '$userId' AND product_id = '$productId'");

    if ($checkCart && mysqli_num_rows($checkCart) > 0) {
        $row = mysqli_fetch_assoc($checkCart);
        $cartItemId = $row['id'];
        $currentQuantity = $row['product_quantity'];
        $newQuantity = $currentQuantity + $productQuantity;

        $updateCart = mysqli_query($conn, "UPDATE cart_items SET product_quantity = '$newQuantity' WHERE id = '$cartItemId'");

        if ($updateCart) {
            setSuccessMessage("Product quantity updated in cart successfully!");
        } else {
            setErrorMessage("Failed to update product quantity in cart!");
        }
    } else {
        $addToCart = mysqli_query($conn, "INSERT INTO cart_items (user_id, product_id, product_price, product_quantity)
            VALUES ('$userId', '$productId', '$productPrice', '$productQuantity')");

        if ($addToCart) {
            setSuccessMessage("Product added to cart successfully!");
            redirect("/detail.php?id=" . $productId);
        } else {
            setErrorMessage("Failed to add product to cart!");
        }
    }

    header("Location: detail.php?id=" . $productId);
    exit();
}
?>

<style>
    .quantity-btn {
        transition: all 0.2s ease;
    }

    .quantity-btn:hover {
        transform: scale(1.1);
        border-color: #db2777 !important;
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

    .product-image-container {
        overflow: hidden;
    }

    .product-image-container img {
        transition: transform 0.3s ease-in-out;
    }

    .product-image-container:hover img {
        transform: scale(1.05);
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
            <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="flex-1 text-sm font-medium">
                <?php echo $success; ?>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="ml-4 text-green-500 hover:text-green-700 p-1 rounded-md" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
    <?php unset($_SESSION['successMessage']); endif; ?>

<?php if (!empty($error) && !isAdmin()): ?>
    <div id="errorToast" class="fixed top-4 right-4 z-50 transition-all duration-500 ease-in-out">
        <div class="flex items-center p-3 text-red-700 bg-red-100 border border-red-200 rounded-lg shadow-md">
            <svg class="w-6 h-6 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="flex-1 text-sm font-medium">
                <?php echo $error; ?>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="ml-4 text-red-500 hover:text-red-700 p-1 rounded-md" aria-label="Close">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
    <?php unset($_SESSION['errorMessage']); endif; ?>

<!-- Product Detail Section -->
<section class="py-8 pt-16 bg-white">
    <?php
    if (isset($_GET['id'])) {
        $productId = $_GET['id'];
        $products_query = mysqli_query($conn, "SELECT p.*, sc.name AS sub_category_name, mc.name AS main_category_name FROM products p INNER JOIN sub_categories sc ON p.category_id = sc.id INNER JOIN main_categories mc ON sc.main_category_id = mc.id WHERE p.id = '" . $productId . "'");
        $product = mysqli_fetch_assoc($products_query);

        if ($product) {
            ?>
            <form action="" method="POST" class="flex-grow">
                <input type="hidden" name="productId" value="<?php echo $product['id']; ?>">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="animate-fade-in-up">
                        <div class="grid lg:grid-cols-2 gap-12 mt-6 items-stretch">
                            <div class="flex flex-col items-center">
                                <div class="w-full max-w-xl bg-gray-100 aspect-square rounded-2xl shadow-md border border-gray-200 product-image-container h-full">
                                    <img src="<?php echo UPLOAD_PATH . $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="w-full h-full object-contain">
                                </div>
                            </div>

                            <div class="flex flex-col justify-between product-details-content">
                                <div>
                                    <span class="text-sm text-gray-500 font-medium uppercase tracking-wider mb-2">
                                        <?php echo $product['sub_category_name']; ?> in <?php echo $product['main_category_name']; ?>
                                    </span>
                                    <h1 class="font-playfair text-4xl sm:text-5xl font-bold text-gray-800 mb-4 leading-tight"><?php echo $product['name']; ?></h1>
                                    <div class="mb-6">
                                        <p class="text-4xl font-bold text-primary-600"><?php echo $settings['currency_symbol']; ?> <?php echo number_format($product['price']); ?></p>
                                        <input type="hidden" name="productPrice" value="<?php echo $product['price']; ?>">
                                    </div>
                                    <div class="mb-8">
                                        <h3 class="text-lg font-semibold text-gray-800 mb-1">Product Description</h3>
                                        <p class="text-gray-700 leading-relaxed text-base"><?php echo $product['description']; ?></p>
                                    </div>
                                    <div class="mb-8">
                                        <h3 class="text-lg font-semibold text-gray-800 mb-1">Stock Availability</h3>
                                        <p class="text-gray-700 leading-relaxed text-base">
                                            <?php if ($product['quantity'] > 0) { ?>
                                                <span class='text-green-600 font-semibold'>In Stock: <?php echo $product['quantity']; ?> units available</span>
                                            <?php } else { ?>
                                                <span class='text-red-500 font-semibold'>Out of Stock</span>
                                            <?php } ?>
                                        </p>
                                    </div>
                                </div>

                                <div>
                                    <div class="mb-8">
                                        <div class="flex items-center space-x-3">
                                            <button type="button" id="decrease-quantity" class="quantity-btn w-10 h-10 bg-white border-[1.5px] border-gray-100 rounded-full flex items-center justify-center transition-colors">
                                                <i class="fas fa-minus text-gray-700"></i>
                                            </button>
                                            <span id="quantity" class="text-xl font-semibold w-12 text-center text-gray-800">1</span>
                                            <button type="button" id="increase-quantity" class="quantity-btn w-10 h-10 bg-white border-[1.5px] border-gray-100 rounded-full flex items-center justify-center transition-colors">
                                                <i class="fas fa-plus text-gray-700"></i>
                                            </button>
                                            <input type="hidden" id="productQuantityInput" name="productQuantity" value="1">
                                        </div>
                                    </div>

                                    <div class="space-y-4">
                                        <?php if (isset($_SESSION['user'])) { ?>
                                            <button type="submit" name="add-to-cart"
                                                <?= ($product['quantity'] <= 0) ? 'disabled' : ''; ?>
                                                class="w-full btn-primary text-white py-3 rounded-full font-semibold text-lg transition-colors shadow-md
                                                <?= ($product['quantity'] <= 0) ? 'opacity-50 cursor-not-allowed' : ''; ?>">
                                                <i class="fas fa-shopping-cart text-lg mr-2"></i>
                                                Add to Cart
                                            </button>
                                        <?php } else { ?>
                                            <a href="/sign-in.php" class="w-full btn-primary py-3 rounded-full font-semibold text-lg flex items-center justify-center">
                                                Sign In to Purchase
                                            </a>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <?php
        } else {
            echo '
            <div class="flex-grow py-20 flex items-center justify-center text-center">
                <div class="max-w-md mx-auto px-4">
                    <h2 class="font-playfair text-5xl font-bold text-gray-800 mb-4 animate-fade-in">Product Not Found</h2>
                    <p class="text-xl text-gray-600 mb-8 animate-fade-in-up">The product you are looking for does not exist or has been removed.</p>
                    <a href="shop.php" class="btn-primary animate-bounce-gentle">
                        <i class="fas fa-arrow-left mr-2"></i> Back to Shop
                    </a>
                </div>
            </div>';
        }
    } else {
        echo '
        <div class="flex-grow py-20 flex items-center justify-center text-center">
            <div class="max-w-md mx-auto px-4">
                <h2 class="font-playfair text-5xl font-bold text-gray-800 mb-4 animate-fade-in">Invalid Product Request</h2>
                <p class="text-xl text-gray-600 mb-8 animate-fade-in-up">Please select a product from our shop to view its details.</p>
                <a href="shop.php" class="btn-primary animate-bounce-gentle">
                    <i class="fas fa-shopping-bag mr-2"></i> Browse All Products
                </a>
            </div>
        </div>';
    }
    ?>
</section>

<script>
    const quantityDisplay = document.getElementById('quantity');
    const quantityInput = document.getElementById('productQuantityInput');
    const increaseBtn = document.getElementById('increase-quantity');
    const decreaseBtn = document.getElementById('decrease-quantity');

    let quantity = 1;
    const maxQuantity = <?= isset($product['quantity']) ? (int)$product['quantity'] : 0; ?>;

    const addToCartButton = document.querySelector('button[name="add-to-cart"]');
    if (maxQuantity === 0 && addToCartButton) {
        addToCartButton.disabled = true;
        addToCartButton.classList.add('opacity-50', 'cursor-not-allowed');
    }

    increaseBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (quantity < maxQuantity) {
            quantity++;
            quantityDisplay.textContent = quantity;
            quantityInput.value = quantity;
        }
    });

    decreaseBtn.addEventListener('click', (e) => {
        e.preventDefault();
        if (quantity > 1) {
            quantity--;
            quantityDisplay.textContent = quantity;
            quantityInput.value = quantity;
        }
    });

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