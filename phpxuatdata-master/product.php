<?php require_once './db/pdo.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara</title>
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
    if(!isset($_GET['id'])) exit();

    $id = $_GET['id'];

    $sql = "SELECT * FROM PRODUCTS WHERE id=:id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam('id', $id);
    $stmt->execute();
    $product = $stmt->fetch();
    ?>
    <section id="prodetails" class="section-p1">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="single-pro-img">
                        <img src="<?php echo $product['image']; ?>" alt="" id="MainImg" width="100%">
                        <div class="small-img-group">
                            <div class="col-sm-3">
                                <img src="./assets/img/products/f1.jpg" alt="" class="small-img" width="100%">
                            </div>
                            <div class="col-sm-3">
                                <img src="./assets/img/products/f2.jpg" alt="" class="small-img" width="100%">
                            </div>
                            <div class="col-sm-3">
                                <img src="./assets/img/products/f3.jpg" alt="" class="small-img" width="100%">
                            </div>
                            <div class="col-sm-3">
                                <img src="./assets/img/products/f4.jpg" alt="" class="small-img" width="100%">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="single-pro-details">
                        <h6>Home / T-Shirt</h6>
                        <h4><?php echo $product['name']; ?></h4>
                        <h2>$<?php echo $product['price']; ?></h2>
                        <select>
                            <option>Select Size</option>
                            <option>S</option>
                            <option>M</option>
                            <option>L</option>
                            <option>XL</option>
                            <option>XXL</option>
                        </select>
                        <input type="number" value="1">
                        <button class="normal">Add To Cart</button>
                        <h4>Product Details</h4>
                        <span>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Veritatis excepturi beatae
                            facere
                            rerum nostrum. Sunt velit eius minus officia, soluta dolor pariatur dolorum maiores laborum
                            odio
                            sequi totam ipsum corrupti.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="product1" class="section-p1">
        <h2>New Arrivals</h2>
        <p><?php echo $product['name']; ?></p>
        <div class="prod-cont">
            <div class="prod">
                <img src="<?php echo $product['image']; ?>" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Cartoon Astronaut T-Shirts</h5>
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
            <div class="prod">
                <img src="./assets/img/products/n2.jpg" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Cartoon Astronaut T-Shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$78</h4>
                </div>
                <a href="#"><i class="fa-solid fa-cart-shopping cart"></i></a>
            </div>
            <div class="prod">
                <img src="./assets/img/products/n3.jpg" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Cartoon Astronaut T-Shirts</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$78</h4>
                </div>
                <a href="#"><i class="fa-solid fa-cart-shopping cart"></i></a>
            </div>
            <div class="prod">
                <img src="./assets/img/products/n4.jpg" alt="">
                <div class="des">
                    <span>adidas</span>
                    <h5>Cartoon Astronaut T-Shirts</h5>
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
        </div>
    </section>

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