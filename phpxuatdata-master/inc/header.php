<?php
// Kết nối database nếu chưa có
if (!isset($pdo)) {
    require_once __DIR__ . '/../db/pdo.php';
}

// Lấy 5 categories cho dropdown kèm số lượng sản phẩm
$sql_categories = "SELECT c.*, COUNT(p.id) as product_count 
                   FROM categories c 
                   LEFT JOIN products p ON c.id = p.category_id 
                   GROUP BY c.id 
                   ORDER BY c.name ASC 
                   LIMIT 5";
$stmt_cat = $pdo->prepare($sql_categories);
$stmt_cat->execute();
$header_categories = $stmt_cat->fetchAll();

// Lấy 5 products mới nhất cho dropdown Shop
$sql_products = "SELECT p.*, c.name as category_name 
                 FROM products p 
                 LEFT JOIN categories c ON p.category_id = c.id 
                 ORDER BY p.id DESC 
                 LIMIT 5";
$stmt_prod = $pdo->prepare($sql_products);
$stmt_prod->execute();
$header_products = $stmt_prod->fetchAll();
?>

<header id="header">
    <a href="index.php"><img src="./assets/img/logo.png" class="logo" alt=""></a>
    
    <!-- Search Box -->
    <div class="search-container">
        <form action="search.php" method="GET" class="search-form">
            <input type="text" name="q" id="search-input" placeholder="Tìm kiếm sản phẩm..." autocomplete="off">
            <button type="submit"><i class="fa-solid fa-search"></i></button>
        </form>
        <div class="search-results" id="search-results"></div>
    </div>
    
    <ul id="navbar">
        <li><a class="active" href="index.php">Home</a></li>
        <li class="nav-dropdown">
            <a href="shop.html">Shop <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <div class="dropdown-content">
                <?php foreach ($header_products as $prod) { ?>
                    <a href="product.php?id=<?php echo $prod['id']; ?>" class="dropdown-item">
                        <img src="<?php echo $prod['image']; ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>">
                        <div class="dropdown-item-info">
                            <span class="item-name"><?php echo htmlspecialchars($prod['name']); ?></span>
                            <span class="item-price">$<?php echo $prod['price']; ?></span>
                        </div>
                    </a>
                <?php } ?>
                <a href="shop.html" class="dropdown-item view-all-link">
                    Xem tất cả sản phẩm <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </li>
        <li class="nav-dropdown">
            <a href="categories.php">Categories <i class="fa-solid fa-chevron-down arrow-icon"></i></a>
            <div class="dropdown-content">
                <?php foreach ($header_categories as $cat) { ?>
                    <a href="category.php?id=<?php echo $cat['id']; ?>" class="dropdown-item">
                        <i class="fa-solid fa-tag tag-icon"></i>
                        <div class="dropdown-item-info">
                            <span class="item-name"><?php echo htmlspecialchars($cat['name']); ?></span>
                            <span class="item-count"><?php echo $cat['product_count']; ?> sản phẩm</span>
                        </div>
                    </a>
                <?php } ?>
                <a href="categories.php" class="dropdown-item view-all-link">
                    Xem tất cả danh mục <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </li>
        <li><a href="blog.html">Blog</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="cart.html"><i class="fa-solid fa-bag-shopping"></i></a></li>
        <li><a href="user.html"><i class="fa-solid fa-user"></i></a></li>
    </ul>
</header>

<script>
// Live Search
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    const searchResults = document.getElementById('search-results');
    let searchTimeout;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            searchResults.style.display = 'none';
            return;
        }

        searchTimeout = setTimeout(function() {
            fetch('search_ajax.php?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        let html = '';
                        data.forEach(function(product) {
                            html += `
                                <a href="product.php?id=${product.id}" class="search-result-item">
                                    <img src="${product.image}" alt="${product.name}">
                                    <div class="search-item-info">
                                        <span class="search-item-name">${product.name}</span>
                                        <span class="search-item-price">$${product.price}</span>
                                    </div>
                                </a>
                            `;
                        });
                        searchResults.innerHTML = html;
                        searchResults.style.display = 'block';
                    } else {
                        searchResults.innerHTML = '<div class="no-results">Không tìm thấy sản phẩm</div>';
                        searchResults.style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }, 300);
    });

    // Hide search results when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
            searchResults.style.display = 'none';
        }
    });

    // Show results when focusing on input
    searchInput.addEventListener('focus', function() {
        if (this.value.trim().length >= 2) {
            searchResults.style.display = 'block';
        }
    });
});
</script>