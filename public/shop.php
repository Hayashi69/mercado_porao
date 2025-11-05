<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Buscar categorias e produtos
$categories_stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $categories_stmt->fetchAll();

$selected_category = $_GET['category'] ?? null;
$products_query = "SELECT p.*, c.name as category_name FROM products p 
                   LEFT JOIN categories c ON p.category_id = c.id 
                   WHERE p.is_active = 1";

if ($selected_category) {
    $products_query .= " AND p.category_id = ?";
    $products_stmt = $pdo->prepare($products_query . " ORDER BY p.name");
    $products_stmt->execute([$selected_category]);
} else {
    $products_stmt = $pdo->prepare($products_query . " ORDER BY p.name");
    $products_stmt->execute();
}

$products = $products_stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja - Mercadão do Porão</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fas fa-dungeon"></i>
                Mercadão do Porão
            </a>
            
            <div class="nav-user">
                <span class="user-points">
                    <i class="fas fa-coins"></i>
                    <?php echo formatPoints($_SESSION['user']['points']); ?> pontos
                </span>
                <img src="<?php echo $_SESSION['user']['avatar']; ?>" alt="Avatar" class="nav-avatar">
                <span><?php echo $_SESSION['user']['username']; ?></span>
                
                <?php if (isAdmin($_SESSION['user']['discord_id'])): ?>
                    <a href="admin/index.php" class="admin-link" title="Painel Admin">
                        <i class="fas fa-cog"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <header class="page-header">
            <h1><i class="fas fa-store"></i> Loja de Recompensas</h1>
            <p>Troque seus pontos por recompensas incríveis!</p>
        </header>

        <div class="shop-container">
            <aside class="categories-sidebar">
                <h3><i class="fas fa-list"></i> Categorias</h3>
                <ul class="categories-list">
                    <li>
                        <a href="shop.php" class="<?php echo !$selected_category ? 'active' : ''; ?>">
                            <i class="fas fa-th-large"></i> Todas
                        </a>
                    </li>
                    <?php foreach ($categories as $category): ?>
                        <li>
                            <a href="shop.php?category=<?php echo $category['id']; ?>" 
                               class="<?php echo $selected_category == $category['id'] ? 'active' : ''; ?>">
                                <i class="fas fa-tag"></i> <?php echo htmlspecialchars($category['name']); ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>

            <main class="products-grid">
                <?php if (empty($products)): ?>
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <h3>Nenhum produto encontrado</h3>
                        <p>Não há produtos disponíveis nesta categoria no momento.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                        <div class="product-card">
                            <?php if ($product['image']): ?>
                                <img src="assets/images/products/<?php echo $product['image']; ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image">
                            <?php else: ?>
                                <div class="product-image-placeholder">
                                    <i class="fas fa-image"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="product-category">
                                    <i class="fas fa-tag"></i>
                                    <?php echo htmlspecialchars($product['category_name']); ?>
                                </div>
                            </div>
                            
                            <div class="product-footer">
                                <div class="product-price">
                                    <i class="fas fa-coins"></i>
                                    <?php echo formatPoints($product['price']); ?> pontos
                                </div>
                                
                                <?php if ($_SESSION['user']['points'] >= $product['price']): ?>
                                    <button class="buy-btn" onclick="buyProduct(<?php echo $product['id']; ?>)">
                                        <i class="fas fa-shopping-cart"></i>
                                        Comprar
                                    </button>
                                <?php else: ?>
                                    <button class="buy-btn disabled" disabled>
                                        <i class="fas fa-lock"></i>
                                        Pontos Insuficientes
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div id="purchaseModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-shopping-cart"></i> Confirmar Compra</h3>
            <p id="confirmText"></p>
            <div class="modal-actions">
                <button id="confirmPurchase" class="btn primary">Confirmar</button>
                <button onclick="closeModal()" class="btn secondary">Cancelar</button>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>