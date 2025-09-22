<?php
require_once 'includes/header.php';

$success = $_SESSION['successMessage'] ?? '';
$error = $_SESSION['errorMessage'] ?? '';

$settingsResult = mysqli_query($conn, "SELECT setting_key, setting_value FROM settings");
$settings = [];
if ($settingsResult) {
    while ($row = mysqli_fetch_assoc($settingsResult)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
}
?>

<style>
    .bg-gradient-custom {
        background: linear-gradient(135deg, #fdf2f8 0%, #fef7f0 50%, #f6f7f6 100%);
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .text-gradient {
        background: linear-gradient(135deg, #ec4899, #f472b6, #f9a8d4);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        color: transparent;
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

    #scrollRightBtn,
    #scrollLeftBtn {
        transition: all 0.2s ease;
    }

    #scrollRightBtn:hover,
    #scrollLeftBtn:hover {
        transform: scale(1.1);
    }

    .toast-fade-out {
        opacity: 0;
        transform: translateY(-20px);
        transition: opacity 0.5s ease-out, transform 0.5s ease-out;
    }

    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>

<!-- Success Toast -->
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
    <?php unset($_SESSION['successMessage']);
endif; ?>

<!-- Hero Section -->
<section id="home" class="py-8 pt-24 bg-gradient-custom">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="animate-fade-in-up">
                <h1 class="text-5xl lg:text-7xl font-bold mb-6">
                    <span class="font-playfair text-gradient">Illuminate</span><br>
                    <span class="font-playfair text-gray-800">Your Beauty</span>
                </h1>
                <p class="text-xl text-gray-600 mb-8 leading-relaxed">Premium cosmetics and elegant jewelry crafted to
                    enhance your natural radiance. Experience luxury that feels as good as it looks.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/shop.php"
                        class="bg-primary-500 text-white px-4 py-3 rounded-full hover:bg-primary-600 transition-all font-semibold">Shop
                        Collection</a>
                    <a href="/about.php"
                        class="border border-primary-300 text-primary-600 px-4 py-3 rounded-full hover:bg-primary-100 transition-all font-semibold">Read
                        Story</a>
                </div>
            </div>
            <div class="animate-slide-in-right">
                <div class="relative">
                    <div
                        class="w-full h-96 bg-gradient-to-br from-primary-100 to-blush-100 rounded-3xl flex items-center justify-center animate-float">
                        <div class="text-center">
                            <div
                                class="w-32 h-32 mx-auto mb-4 bg-gradient-to-br from-primary-300 to-primary-500 rounded-full flex items-center justify-center">
                                <img src="/uploads/lips.png" alt="">
                            </div>
                            <p class="text-primary-600 font-medium">Featured Product</p>
                        </div>
                    </div>
                    <div class="absolute -top-4 -right-4 w-24 h-24 bg-blush-200 rounded-full animate-bounce-gentle">
                    </div>
                    <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-sage-200 rounded-full animate-bounce-gentle"
                        style="animation-delay: 1s;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Carousel Section -->
<section id="categories" class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16 animate-fade-in-up">
            <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Because You Are the
                Muse</span>
            <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Shop by Category</h2>
            <p class="font-light text-gray-600 text-base sm:text-lg max-w-2xl mx-auto">
                Explore our curated collections designed for your unique style!
            </p>
        </div>

        <div class="flex items-center justify-center mx-auto relative max-w-7xl">
            <button id="scrollLeftBtn"
                class="flex-shrink-0 p-3 bg-white rounded-full shadow-md z-10 hover:bg-gray-100 transition-all focus:outline-none focus:ring-2 focus:ring-primary-500 mr-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                    stroke="currentColor" class="w-6 h-6 text-gray-700">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </button>

            <div id="categories-carousel-items"
                class="flex overflow-x-scroll scroll-smooth hide-scrollbar flex-shrink rounded-3xl">
                <?php
                $subCategories = mysqli_query($conn, "SELECT * FROM sub_categories WHERE status = 1 LIMIT 12");

                if ($subCategories) {
                    foreach ($subCategories as $subCategory) { ?>
                        <div class="inline-block px-4 py-6 text-center group flex-shrink-0 w-40">
                            <a href="shop.php?category_id=<?php echo $subCategory['id'] ?>"
                                class="w-28 h-28 mx-auto mb-4 rounded-full flex items-center justify-center bg-gray-100 transition-all transform hover:scale-105 shadow-md overflow-hidden">
                                <img src="<?php echo UPLOAD_PATH . $subCategory['image']; ?>"
                                    alt="<?php echo $subCategory['name']; ?>" class="w-full h-full object-cover rounded-full">
                            </a>
                            <h3 class="text-lg font-semibold text-gray-800 group-hover:text-primary-600 transition-all">
                                <?php echo $subCategory['name']; ?>
                            </h3>
                        </div>
                    <?php }
                }
                ?>
            </div>

            <button id="scrollRightBtn"
                class="flex-shrink-0 p-3 bg-white rounded-full shadow-md z-10 hover:bg-gray-100 transition-all focus:outline-none focus:ring-2 focus:ring-primary-500 ml-4">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5"
                    stroke="currentColor" class="w-6 h-6 text-gray-700">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </button>
        </div>
    </div>
</section>

<!-- Products Section -->
<section id="shop" class="py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-6 animate-fade-in-up">
            <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Handpicked Just for
                You</span>
            <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Our Top Picks</h2>
            <p class="text-gray-600 font-light text-base sm:text-lg max-w-2xl mx-auto">
                Discover must-have pieces that inspire your look and elevate your everyday style.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php
            $productsQuery = mysqli_query($conn, "SELECT * FROM products WHERE status = 1 ORDER BY RAND() LIMIT 12");
            $products = mysqli_fetch_all($productsQuery, MYSQLI_ASSOC);

            if (count($products) > 0) {
                foreach ($products as $product) { ?>
                    <form action="" method="POST">
                        <div
                            class="relative product-card bg-white rounded-xl shadow-md transform hover:scale-103 transition-all duration-300 animate-fade-in-up h-full flex flex-col">
                            <a href="detail.php?id=<?php echo $product['id'] ?>">
                                <div
                                    class="aspect-square overflow-hidden rounded-t-xl bg-gray-100 flex items-center justify-center">
                                    <img src="<?php echo UPLOAD_PATH . $product['image']; ?>"
                                        alt="<?php echo $product['name']; ?>"
                                        class="w-full h-full object-cover transition-transform duration-300 hover:scale-105">
                                </div>
                            </a>
                            <div class="p-6 flex flex-col flex-grow">
                                <h3 class="font-playfair font-semibold text-xl text-gray-800 mb-2">
                                    <?php echo $product['name']; ?>
                                </h3>
                                <p class="text-gray-600 mb-4 line-clamp-2 flex-grow"><?php echo $product['description']; ?></p>
                                <span
                                    class="text-primary-700 font-bold text-lg mt-auto"><?php echo $settings['currency_symbol']; ?>
                                    <?php echo number_format($product['price']); ?></span>
                            </div>
                        </div>
                    </form>
                <?php }
            } else {
                echo '
                        <div class="col-span-full flex flex-col items-center justify-center py-16 px-4">
                            <i class="fa-solid fa-box-open fa-5x text-gray-300 mb-6"></i>
                            <p class="text-center text-gray-600 text-2xl font-semibold mb-2">No products found in this category.</p>
                            <p class="text-center text-gray-500 text-lg">Please try another category or browse all products.</p>
                            <a href="shop.php?category_id=0" class="mt-8 btn-primary">Browse All Products</a>
                        </div>
                        ';
            } ?>
        </div>
    </div>
</section>

<!-- Featured Quote -->
<section class="py-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-gradient-to-br from-primary-50 via-white to-blush-50 text-center animate-fade-in-up">
            <div class="glass-effect max-w-4xl mx-auto p-12 rounded-3xl">
                <svg class="w-16 h-16 text-primary-300 mx-auto mb-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983z" />
                    <path
                        d="M0 21v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                </svg>
                <blockquote class="font-playfair text-3xl font-medium text-gray-700 mb-6 leading-relaxed">
                    "Beauty is not about being perfect. It's about being confident, authentic, and letting your inner
                    light shine through."
                </blockquote>
                <div class="text-primary-500 font-semibold">
                    — The Illumoria Philosophy
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const carousel = document.getElementById('categories-carousel-items');
        const scrollLeftBtn = document.getElementById('scrollLeftBtn');
        const scrollRightBtn = document.getElementById('scrollRightBtn');
        const carouselContainer = carousel.parentElement;

        const scrollAmount = 160;

        const checkOverflow = () => {
            if (carousel.scrollWidth > carousel.clientWidth) {
                carouselContainer.classList.add('justify-between');
                carouselContainer.classList.remove('justify-center');
                scrollLeftBtn.classList.remove('hidden');
                scrollRightBtn.classList.remove('hidden');
            } else {
                carouselContainer.classList.add('justify-center');
                carouselContainer.classList.remove('justify-between');
                scrollLeftBtn.classList.add('hidden');
                scrollRightBtn.classList.add('hidden');
            }
        };

        checkOverflow();
        window.addEventListener('resize', checkOverflow);

        scrollLeftBtn.addEventListener('click', () => {
            carousel.scrollBy({
                left: -scrollAmount,
                behavior: 'smooth'
            });
        });

        scrollRightBtn.addEventListener('click', () => {
            carousel.scrollBy({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });

        function hideToast(toastElement) {
            if (toastElement) {
                toastElement.classList.add('toast-fade-out');

                setTimeout(() => {
                    toastElement.style.display = 'none';
                }, 500);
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

<?php
require_once 'includes/footer.php';
?>