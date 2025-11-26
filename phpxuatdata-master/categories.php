<?php require_once './db/pdo.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories - Cara</title>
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
        <h2>Product Categories</h2>
        <p>Explore our wide range of product categories</p>
    </section>

    <?php
    // Lấy danh sách categories từ database
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();
    
    // Mảng hình ảnh mặc định cho categories
    $default_images = [
        './assets/img/products/f1.jpg',
        './assets/img/products/f2.jpg',
        './assets/img/products/f3.jpg',
        './assets/img/products/f4.jpg',
        './assets/img/products/f5.jpg',
        './assets/img/products/f6.jpg',
    ];
    ?>

    <!-- Categories Section -->
    <section id="categories" class="section-p1">
        <div class="categories-container">
            <?php $index = 0; ?>
            <?php foreach ($categories as $category) { 
                $img = $default_images[$index % count($default_images)];
                $index++;
            ?>
                <div class="category-box">
                    <a href="category.php?id=<?php echo $category['id']; ?>">
                        <div class="category-img">
                            <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($category['name']); ?>">
                        </div>
                        <div class="category-info">
                            <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                            <p>Explore products</p>
                            <span class="view-btn">View Products <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            <?php } ?>
        </div>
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
