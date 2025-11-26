<?php require_once './db/pdo.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category - Cara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="./assets/css/style.css">
</head>

<body>

    <!-- Header -->
    <?php include_once './inc/header.php' ?>

    <?php
    if(!isset($_GET['id'])) {
        header('Location: categories.php');
        exit();
    }

    $category_id = $_GET['id'];

    // Lấy thông tin category
    $sql = "SELECT * FROM categories WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $category_id);
    $stmt->execute();
    $category = $stmt->fetch();

    // Nếu không tìm thấy category
    $category_name = $category ? $category['name'] : 'Category';

    // Lấy sản phẩm theo category
    $sql_products = "SELECT * FROM products WHERE category_id = :category_id";
    $stmt_products = $pdo->prepare($sql_products);
    $stmt_products->bindParam(':category_id', $category_id);
    $stmt_products->execute();
    $products = $stmt_products->fetchAll();
    ?>

    <!-- Page Header -->
    <section id="page-header" class="category-header">
        <h2><?php echo htmlspecialchars($category_name); ?></h2>
        <p>Explore our products</p>
    </section>

    <!-- Breadcrumb -->
    <section class="breadcrumb-section section-p1">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="categories.php">Categories</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($category_name); ?></li>
            </ol>
        </nav>
    </section>

    <!-- Products Section -->
    <section id="product1" class="section-p1">
        <h2><?php echo htmlspecialchars($category_name); ?> Products</h2>
        <p><?php echo count($products); ?> products found</p>
        <div class="prod-cont">
            <?php if (count($products) > 0): ?>
                <?php foreach ($products as $product) { ?>
                    <div class="prod">
                        <a href="product.php?id=<?php echo $product['id']; ?>">
                            <img src="<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </a>
                        <div class="des">
                            <span><?php echo htmlspecialchars($category_name); ?></span>
                            <h5><?php echo htmlspecialchars($product['name']); ?></h5>
                            <div class="star">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <h4>$<?php echo $product['price']; ?></h4>
                        </div>
                        <a href="#"><i class="fa-solid fa-cart-shopping cart"></i></a>
                    </div>
                <?php } ?>
            <?php else: ?>
                <div class="no-products">
                    <p>No products found in this category.</p>
                    <a href="categories.php" class="btn-back">Browse Other Categories</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Pagination -->
    <section id="pagination" class="section-p1">
        <a href="#"><i class="fa-solid fa-chevron-left"></i></a>
        <a href="#">1</a>
        <a href="#">2</a>
        <a href="#">3</a>
        <a href="#"><i class="fa-solid fa-chevron-right"></i></a>
    </section>

    <!-- Newsletter -->
    <section id="newsletter" class="section-p1 section-m1">
        <div class="newstext">
            <h4>Sign Up For Newsletters</h4>
            <p>Get E-mail updates about our latest shop and <span>special offers</span></p>
        </div>
        <div class="form">
            <input type="text" placeholder="Your email address">
            <button class="normal">Sign up</button>
        </div>
    </section>

    <!-- Footer -->
    <?php include_once './inc/footer.php' ?>

</body>

</html>
