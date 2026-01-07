<?php
include_once('../Classes/Produit.php');
include_once('../Classes/Categorie.php');
include_once('../Lib/session.php');
define('SITE_ROOT', realpath(dirname(__FILE__)));

Session::init();
$produit = new Produit();
$categorie = new Categorie();

// Récupérer les infos de l'utilisateur connecté
$userName = Session::get('username');
$userId = Session::get('id');

// Paramètres de pagination et filtrage
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 12;
$offset = ($page - 1) * $perPage;

// Récupérer tous les produits
$allProducts = $produit->getAllproduit();
$totalProducts = count($allProducts);
$totalPages = ceil($totalProducts / $perPage);

// Récupérer les catégories
$categories = $categorie->getAllcategorie();

// Produits pour cette page
$productsPerPage = array_slice($allProducts, $offset, $perPage);
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <title>Nos Produits - ESHOP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Découvrez notre sélection de produits" />
    <meta name="keywords" content="HTML, CSS, PHP, JavaScript">
    <meta name="author" content="ESHOP Team" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="../admin/inc/logoApp-dark.png">

    <!-- Bootstrap CSS -->
    <link href="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons CSS -->
    <link href="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App CSS -->
    <link href="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

    <style>
        body {
            background: #f8f9fa;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand img {
            height: 40px;
        }

        .navbar-text {
            color: white !important;
            margin-left: 20px;
        }

        .main-container {
            padding: 30px 0;
            min-height: 100vh;
        }

        .page-title {
            text-align: center;
            margin-bottom: 40px;
            color: #333;
        }

        .page-title h1 {
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .page-title p {
            color: #999;
            font-size: 16px;
        }

        /* Sidebar Filtres */
        .filter-sidebar {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 100px;
            height: fit-content;
        }

        .filter-title {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 20px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-group {
            margin-bottom: 25px;
            padding-bottom: 25px;
            border-bottom: 1px solid #eee;
        }

        .filter-group:last-child {
            border-bottom: none;
        }

        .filter-group label {
            font-weight: 500;
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
            display: block;
        }

        .filter-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .filter-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .filter-category-item {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
            cursor: pointer;
        }

        .filter-category-item input[type="checkbox"] {
            width: auto;
            cursor: pointer;
        }

        .filter-category-item label {
            margin: 0;
            cursor: pointer;
        }

        .filter-price-inputs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .btn-filter {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-reset {
            width: 100%;
            background: #f8f9fa;
            color: #667eea;
            border: 2px solid #667eea;
            padding: 10px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .btn-reset:hover {
            background: #667eea;
            color: white;
        }

        /* Produits Grid */
        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            cursor: pointer;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f0f0f0;
        }

        .product-info {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-category {
            font-size: 12px;
            color: #667eea;
            font-weight: 600;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .product-name {
            font-weight: 600;
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            min-height: 40px;
            line-height: 1.3;
        }

        .product-description {
            font-size: 13px;
            color: #999;
            margin-bottom: 12px;
            line-height: 1.4;
            flex-grow: 1;
        }

        .product-price {
            font-size: 20px;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 12px;
        }

        .btn-add-cart {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-add-cart:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        /* Loading et pagination */
        .loading {
            text-align: center;
            padding: 30px;
            display: none;
        }

        .loading.active {
            display: block;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .no-products {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .no-products i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .filter-sidebar {
                position: relative;
                top: 0;
                margin-bottom: 30px;
            }

            .products-container {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 15px;
            }

            .page-title h1 {
                font-size: 24px;
            }
        }
    </style>

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar-custom">
        <div class="container-fluid">
            <div style="display: flex; align-items: center; justify-content: space-between; width: 100%;">
                <div style="display: flex; align-items: center;">
                    <img src="../admin/inc/logoApp-dark.png" alt="ESHOP" style="height: 40px;">
                    <span class="navbar-text">ESHOP - Nos Produits</span>
                </div>
                <?php if (Session::get('Userlogin')) { ?>
                    <div style="display: flex; align-items: center; gap: 20px;">
                        <a href="profile.php" style="display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; padding: 8px 15px; border-radius: 8px; transition: all 0.3s ease; background: rgba(255,255,255,0.1);" onmouseover="this.style.background='rgba(255,255,255,0.2)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'">
                            <i class="mdi mdi-account-circle" style="font-size: 24px;"></i>
                            <span style="font-weight: 500;"><?php echo htmlspecialchars(substr($userName, 0, 15)); ?></span>
                        </a>
                        <a href="logout.php" style="display: flex; align-items: center; gap: 8px; color: white; text-decoration: none; padding: 8px 15px; border-radius: 8px; transition: all 0.3s ease; background: rgba(255,255,255,0.1);" onmouseover="this.style.background='rgba(220, 53, 69, 0.8)'" onmouseout="this.style.background='rgba(255,255,255,0.1)'" title="Déconnexion">
                            <i class="mdi mdi-logout" style="font-size: 20px;"></i>
                        </a>
                    </div>
                <?php } else { ?>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <a href="login.php" style="display: flex; align-items: center; gap: 8px; color: white; text-decoration: none; padding: 10px 18px; border-radius: 8px; transition: all 0.3s ease; background: rgba(255,255,255,0.2); border: 2px solid rgba(255,255,255,0.3);" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                            <i class="mdi mdi-login" style="font-size: 20px;"></i>
                            <span style="font-weight: 600;">Se connecter</span>
                        </a>
                        <a href="register.php" style="display: flex; align-items: center; gap: 8px; color: white; text-decoration: none; padding: 10px 18px; border-radius: 8px; transition: all 0.3s ease; background: linear-gradient(135deg, #4c59af8b 0%, #45a049 100%);" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="mdi mdi-account-plus" style="font-size: 20px;"></i>
                            <span style="font-weight: 600;">S'inscrire</span>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <div class="container-fluid">
            <div class="page-title">
                <h1>Découvrez nos Produits</h1>
                <p>Trouvez exactement ce que vous cherchez</p>
            </div>

            <div class="row">
                <!-- Sidebar Filtres -->
                <div class="col-lg-3">
                    <div class="filter-sidebar">
                        <div class="filter-title">
                            <i class="mdi mdi-filter"></i> Filtres
                        </div>

                        <!-- Recherche par nom -->
                        <div class="filter-group">
                            <label>Rechercher par nom</label>
                            <input type="text" id="searchInput" placeholder="Nom du produit...">
                        </div>

                        <!-- Filtrer par catégorie -->
                        <div class="filter-group">
                            <label style="margin-bottom: 15px;">Catégorie</label>
                            <?php foreach ($categories as $cat) { ?>
                                <div class="filter-category-item">
                                    <input type="checkbox" id="cat-<?php echo $cat['id']; ?>" class="category-filter" value="<?php echo $cat['id']; ?>">
                                    <label for="cat-<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></label>
                                </div>
                            <?php } ?>
                        </div>

                        <!-- Filtrer par prix -->
                        <div class="filter-group">
                            <label>Filtre par prix (FCFA)</label>
                            <div class="filter-price-inputs">
                                <input type="number" id="minPrice" placeholder="Min" value="0">
                                <input type="number" id="maxPrice" placeholder="Max" value="1000000">
                            </div>
                        </div>

                        <button class="btn-filter" onclick="applyFilters()">
                            <i class="mdi mdi-magnify"></i> Appliquer les filtres
                        </button>
                        <button class="btn-reset" onclick="resetFilters()">
                            <i class="mdi mdi-refresh"></i> Réinitialiser
                        </button>
                    </div>
                </div>

                <!-- Produits -->
                <div class="col-lg-9">
                    <div id="productsContainer" class="products-container">
                        <!-- Produits seront chargés ici -->
                    </div>

                    <div class="loading" id="loading">
                        <div class="spinner"></div>
                        <p style="margin-top: 15px; color: #999;">Chargement des produits...</p>
                    </div>

                    <div id="noProducts" class="no-products" style="display: none;">
                        <i class="mdi mdi-package-variant-closed"></i>
                        <p>Aucun produit trouvé avec vos critères</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jquery/jquery.min.js"></script>
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        let allProducts = <?php echo json_encode($allProducts); ?>;
        let filteredProducts = allProducts;
        let currentPage = 1;
        const productsPerPage = 12;

        function displayProducts(products, page = 1) {
            const container = document.getElementById('productsContainer');
            const noProducts = document.getElementById('noProducts');

            if (products.length === 0) {
                container.innerHTML = '';
                noProducts.style.display = 'block';
                return;
            }

            noProducts.style.display = 'none';
            const start = (page - 1) * productsPerPage;
            const end = start + productsPerPage;
            const pageProducts = products.slice(start, end);

            let html = '';
            pageProducts.forEach(product => {
                const imageUrl = product.photo_link ? `../upload/${product.photo_link}` : 'https://via.placeholder.com/200x200?text=No+Photo';
                const description = product.description.substring(0, 60) + (product.description.length > 60 ? '...' : '');

                html += `
                    <div class="product-card">
                        <img src="${imageUrl}" alt="${htmlEscape(product.name)}" class="product-image">
                        <div class="product-info">
                            <div class="product-category">${htmlEscape(product.categorie_name)}</div>
                            <div class="product-name">${htmlEscape(product.name)}</div>
                            <div class="product-description">${htmlEscape(description)}</div>
                            <div class="product-price">${parseInt(product.prix).toLocaleString()} FCFA</div>
                            <button class="btn-add-cart" onclick="addToCart(${product.id})">
                                <i class="mdi mdi-cart-plus"></i> Ajouter au panier
                            </button>
                        </div>
                    </div>
                `;
            });

            container.innerHTML = html;
        }

        function htmlEscape(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function applyFilters() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const selectedCategories = Array.from(document.querySelectorAll('.category-filter:checked')).map(e => parseInt(e.value));
            const minPrice = parseInt(document.getElementById('minPrice').value) || 0;
            const maxPrice = parseInt(document.getElementById('maxPrice').value) || Infinity;

            filteredProducts = allProducts.filter(product => {
                const matchesSearch = product.name.toLowerCase().includes(searchTerm);
                const matchesCategory = selectedCategories.length === 0 || selectedCategories.includes(parseInt(product.categorie_id));
                const matchesPrice = parseInt(product.prix) >= minPrice && parseInt(product.prix) <= maxPrice;

                return matchesSearch && matchesCategory && matchesPrice;
            });

            currentPage = 1;
            displayProducts(filteredProducts, 1);
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('minPrice').value = '0';
            document.getElementById('maxPrice').value = '1000000';
            document.querySelectorAll('.category-filter').forEach(e => e.checked = false);

            filteredProducts = allProducts;
            currentPage = 1;
            displayProducts(filteredProducts, 1);
        }

        function addToCart(productId) {
            alert('Produit #' + productId + ' ajouté au panier! (Fonctionnalité à implémenter)');
        }

        // Infinite scroll
        window.addEventListener('scroll', () => {
            if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 500) {
                loadMoreProducts();
            }
        });

        function loadMoreProducts() {
            const nextPage = currentPage + 1;
            const totalPages = Math.ceil(filteredProducts.length / productsPerPage);

            if (nextPage <= totalPages) {
                currentPage = nextPage;
                const container = document.getElementById('productsContainer');
                const start = (currentPage - 1) * productsPerPage;
                const end = start + productsPerPage;
                const pageProducts = filteredProducts.slice(start, end);

                let html = '';
                pageProducts.forEach(product => {
                    const imageUrl = product.photo_link ? `../upload/${product.photo_link}` : 'https://via.placeholder.com/200x200?text=No+Photo';
                    const description = product.description.substring(0, 60) + (product.description.length > 60 ? '...' : '');

                    html += `
                        <div class="product-card">
                            <img src="${imageUrl}" alt="${htmlEscape(product.name)}" class="product-image">
                            <div class="product-info">
                                <div class="product-category">${htmlEscape(product.categorie_name)}</div>
                                <div class="product-name">${htmlEscape(product.name)}</div>
                                <div class="product-description">${htmlEscape(description)}</div>
                                <div class="product-price">${parseInt(product.prix).toLocaleString()} FCFA</div>
                                <button class="btn-add-cart" onclick="addToCart(${product.id})">
                                    <i class="mdi mdi-cart-plus"></i> Ajouter au panier
                                </button>
                            </div>
                        </div>
                    `;
                });

                container.innerHTML += html;
            }
        }

        // Charger les produits au chargement de la page
        document.addEventListener('DOMContentLoaded', () => {
            displayProducts(filteredProducts, 1);
        });

        // Event listeners pour les filtres en temps réel
        document.getElementById('searchInput').addEventListener('input', applyFilters);
        document.querySelectorAll('.category-filter').forEach(e => e.addEventListener('change', applyFilters));
        document.getElementById('minPrice').addEventListener('input', applyFilters);
        document.getElementById('maxPrice').addEventListener('input', applyFilters);
    </script>

</body>

</html>