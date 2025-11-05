<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Verificação de admin
if (!isset($_SESSION['user']) || !isAdmin($_SESSION['user']['discord_id'])) {
    header('Location: ../index.php');
    exit;
}

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = (int)($_POST['price'] ?? 0);
    $category_id = $_POST['category_id'] ?? null;
    
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $upload_dir = '../assets/images/products/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $image_name = time() . '_' . $_FILES['image']['name'];
        $upload_path = $upload_dir . $image_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            // Imagem enviada com sucesso
        } else {
            $image_name = null;
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category_id, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $description, $price, $category_id, $image_name]);
    
    header('Location: products.php?success=1');
    exit;
}

// Buscar produtos e categorias
$stmt = $pdo->query("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.created_at DESC");
$products = $stmt->fetchAll();

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produtos - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="../index.php" class="nav-logo">
                <i class="fas fa-dungeon"></i>
                Mercadão do Porão - Admin
            </a>
            
            <div class="nav-user">
                <span>Admin: <?php echo $_SESSION['user']['username']; ?></span>
            </div>
        </div>
    </nav>

    <div class="container">
        <nav class="admin-nav">
            <ul>
                <li><a href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="products.php" class="active"><i class="fas fa-box"></i> Produtos</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> Categorias</a></li>
                <li><a href="roles.php"><i class="fas fa-user-tag"></i> Cargos</a></li>
            </ul>
        </nav>

        <div class="admin-content">
            <h1><i class="fas fa-box"></i> Gerenciar Produtos</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert success">
                    <i class="fas fa-check-circle"></i>
                    Produto adicionado com sucesso!
                </div>
            <?php endif; ?>

            <div class="admin-sections">
                <div class="form-section">
                    <h2><i class="fas fa-plus"></i> Adicionar Produto</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="name">Nome do Produto:</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Descrição:</label>
                            <textarea id="description" name="description" rows="3"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Preço (pontos):</label>
                            <input type="number" id="price" name="price" required min="1">
                        </div>
                        
                        <div class="form-group">
                            <label for="category_id">Categoria:</label>
                            <select id="category_id" name="category_id">
                                <option value="">Selecione uma categoria</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>">
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="image">Imagem:</label>
                            <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                        </div>
                        
                        <button type="submit" class="btn primary">
                            <i class="fas fa-save"></i>
                            Adicionar Produto
                        </button>
                    </form>
                </div>

                <div class="list-section">
                    <h2><i class="fas fa-list"></i> Produtos Cadastrados</h2>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Categoria</th>
                                    <th>Preço</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><?php echo $product['id']; ?></td>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td><?php echo htmlspecialchars($product['category_name'] ?? 'Sem categoria'); ?></td>
                                        <td><?php echo formatPoints($product['price']); ?> pts</td>
                                        <td>
                                            <span class="status <?php echo $product['is_active'] ? 'active' : 'inactive'; ?>">
                                                <?php echo $product['is_active'] ? 'Ativo' : 'Inativo'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="delete-btn" onclick="deleteItem('product', <?php echo $product['id']; ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="../assets/js/main.js"></script>
</body>
</html>