<?php
require_once 'includes/header.php';

// Search Functionality

$searchTerm = isset($_POST['search_query']) ? trim($_POST['search_query']) : '';
$filter_category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : 0;

$search_products = [];
$no_matches = false;

if (!empty($searchTerm)) {
    $like_search = "%" . $searchTerm . "%";

    $search_query = "SELECT * FROM products WHERE (name LIKE '$like_search' OR description LIKE '$like_search') AND status = 1";
    if ($filter_category_id > 0) {
        $search_query .= " AND category_id = $filter_category_id";
    }

    $search_result = mysqli_query($conn, $search_query);

    if ($search_result && mysqli_num_rows($search_result) > 0) {
        $search_products = mysqli_fetch_all($search_result, MYSQLI_ASSOC);
    } else {
        $no_matches = true;
    }
}
?>

<style>
    .bg-gradient-custom {
        background: linear-gradient(135deg, #fdf2f8 0%, #fef7f0 50%, #f6f7f6 100%);
    }

    .text-gradient {
        background: linear-gradient(to right, #ec4899, #f472b6);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .product-card {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }

    .product-card:hover {
        transform: translateY(-2px) scale(1.02);
    }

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

    .product-card:hover::before {
        left: 100%;
    }
</style>

<!-- Products Section -->
<section id="shop" class="py-8 pt-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-6 animate-fade-in-up">
            <span class="text-primary-500 font-semibold text-sm tracking-widest uppercase">Curated for You</span>
            <h2 class="font-playfair text-5xl font-bold text-gray-800 mt-2 mb-6">Our Collection</h2>
            <p class="text-gray-600 font-light text-base sm:text-lg max-w-2xl mx-auto">
                Discover our latest and most popular items, crafted to enhance your beauty and style!
            </p>
        </div>

        <div class="flex flex-wrap items-center justify-center mb-10 animate-fade-in-up">
            <div class="flex flex-wrap justify-center gap-4 sm:gap-6 text-gray-600 text-lg font-medium">
                <a href="?category_id=0"
                    class="<?php echo $filter_category_id == 0 ? 'text-primary-600 border-b-2 border-primary-500' : 'hover:text-primary-500'; ?> pb-1 whitespace-nowrap">All</a>
                <?php
                $categories = mysqli_query($conn, "SELECT * FROM sub_categories WHERE status = 1");
                foreach ($categories as $category) { ?>
                    <a href="?category_id=<?php echo $category['id'] ?>"
                        class="<?php echo $filter_category_id == $category['id'] ? 'text-primary-600 border-b-2 border-primary-500' : 'hover:text-primary-500'; ?> pb-1 whitespace-nowrap"><?php echo $category['name'] ?></a>
                <?php } ?>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-<?php echo $settings['products_per_row'] ?> gap-6">
            <?php
            if (!empty($searchTerm) && $no_matches) {
                echo '
                    <div class="col-span-full flex flex-col items-center justify-center py-16 px-4">
                        <i class="fa-solid fa-magnifying-glass-minus fa-5x text-gray-300 mb-6"></i>
                        <p class="text-center text-gray-600 text-2xl font-semibold mb-2">No products found for "' . ($searchTerm) . '"</p>
                        <p class="text-center text-gray-500 text-lg">Try a different search term or browse our categories.</p>
                        <a href="shop.php?category_id=0" class="mt-8 btn-primary">Browse All Products</a>
                    </div>
                    ';
            } else if (!empty($search_products)) {
                $products = $search_products;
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
                $filter_query = "SELECT * FROM products WHERE status = 1";
                if ($filter_category_id > 0) {
                    $filter_query .= " AND category_id = $filter_category_id";
                }

                $result = mysqli_query($conn, $filter_query);
                $products = mysqli_fetch_all($result, MYSQLI_ASSOC);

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
                            <a href="shop.php?category_id=0" class="mt-8">Browse All Products</a>
                        </div>
                        ';
                }
            }
            ?>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>