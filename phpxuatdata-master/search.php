<?php require_once './db/pdo.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm kiếm - Cara</title>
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

    <!-- Page Header -->
    <section id="page-header" class="category-header">
        <?php
        $search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
        ?>
        <h2>Kết quả tìm kiếm</h2>
        <p>Tìm kiếm cho: "<?php echo htmlspecialchars($search_query); ?>"</p>
    </section>

    <?php
    // Tìm kiếm sản phẩm
    $products = [];
    if (!empty($search_query)) {
        $sql = "SELECT * FROM products WHERE name LIKE :query ORDER BY name ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['query' => '%' . $search_query . '%']);
        $products = $stmt->fetchAll();
    }
    ?>

    <!-- Search Results Section -->
    <section id="product1" class="section-p1">
        <h2>Sản phẩm tìm thấy (<?php echo count($products); ?>)</h2>
        <p>Kết quả tìm kiếm cho "<?php echo htmlspecialchars($search_query); ?>"</p>
        
        <?php if (count($products) > 0) { ?>
            <div class="prod-cont">
                <?php foreach ($products as $product) { ?>
                    <div class="prod">
                        <a href="product.php?id=<?php echo $product['id']; ?>">
                            <img src="<?php echo $product['image']; ?>" alt="">
                        </a>
                        <div class="des">
                            <span>adidas</span>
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
            </div>
        <?php } else { ?>
            <div class="no-products">
                <p>Không tìm thấy sản phẩm nào phù hợp với "<?php echo htmlspecialchars($search_query); ?>"</p>
                <a href="index.php" class="btn-back">Quay về trang chủ</a>
            </div>
        <?php } ?>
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
