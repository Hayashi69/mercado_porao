<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Verificação de admin
if (!isset($_SESSION['user']) || !isAdmin($_SESSION['user']['discord_id'])) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    
    $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
    $stmt->execute([$name, $description]);
    
    header('Location: categories.php?success=1');
    exit;
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Categorias - Admin</title>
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
                <li><a href="products.php"><i class="fas fa-box"></i> Produtos</a></li>
                <li><a href="categories.php" class="active"><i class="fas fa-tags"></i> Categorias</a></li>
                <li><a href="roles.php"><i class="fas fa-user-tag"></i> Cargos</a></li>
            </ul>
        </nav>

        <div class="admin-content">
            <h1><i class="fas fa-tags"></i> Gerenciar Categorias</h1>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert success">
                    <i class="fas fa-check-circle"></i>
                    Categoria adicionada com sucesso!
                </div>
            <?php endif; ?>

            <div class="admin-sections">
                <div class="form-section">
                    <h2><i class="fas fa-plus"></i> Adicionar Categoria</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="name">Nome da Categoria:</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Descrição:</label>
                            <textarea id="description" name="description" rows="3"></textarea>
                        </div>
                        
                        <button type="submit" class="btn primary">
                            <i class="fas fa-save"></i>
                            Adicionar Categoria
                        </button>
                    </form>
                </div>

                <div class="list-section">
                    <h2><i class="fas fa-list"></i> Categorias Cadastradas</h2>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Descrição</th>
                                    <th>Data Criação</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><?php echo $category['id']; ?></td>
                                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                                        <td><?php echo htmlspecialchars($category['description']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($category['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="delete-btn" onclick="deleteItem('category', <?php echo $category['id']; ?>)">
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