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
    $discord_role_id = $_POST['discord_role_id'] ?? '';
    $role_name = $_POST['role_name'] ?? '';
    $points_value = (int)($_POST['points_value'] ?? 0);
    
    $stmt = $pdo->prepare("INSERT INTO roles (discord_role_id, role_name, points_value) VALUES (?, ?, ?)");
    $stmt->execute([$discord_role_id, $role_name, $points_value]);
    
    header('Location: roles.php?success=1');
    exit;
}

$stmt = $pdo->query("SELECT * FROM roles ORDER BY points_value DESC");
$roles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Cargos - Admin</title>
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
                <li><a href="categories.php"><i class="fas fa-tags"></i> Categorias</a></li>
                <li><a href="roles.php" class="active"><i class="fas fa-user-tag"></i> Cargos</a></li>
            </ul>
        </nav>

        <div class="admin-content">
            <h1><i class="fas fa-user-tag"></i> Gerenciar Cargos Discord</h1>
            
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <p><strong>Como obter o ID do cargo:</strong> No Discord, vá em Configurações do Servidor → Cargos → Clique com botão direito no cargo → Copiar ID (você precisa ativar o Modo Desenvolvedor nas configurações do Discord)</p>
            </div>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert success">
                    <i class="fas fa-check-circle"></i>
                    Cargo adicionado com sucesso!
                </div>
            <?php endif; ?>

            <div class="admin-sections">
                <div class="form-section">
                    <h2><i class="fas fa-plus"></i> Adicionar Cargo</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="discord_role_id">ID do Cargo no Discord:</label>
                            <input type="text" id="discord_role_id" name="discord_role_id" required 
                                   placeholder="Ex: 123456789012345678">
                        </div>
                        
                        <div class="form-group">
                            <label for="role_name">Nome do Cargo:</label>
                            <input type="text" id="role_name" name="role_name" required
                                   placeholder="Ex: Participante de Evento">
                        </div>
                        
                        <div class="form-group">
                            <label for="points_value">Valor em Pontos:</label>
                            <input type="number" id="points_value" name="points_value" required min="1"
                                   placeholder="Ex: 100">
                        </div>
                        
                        <button type="submit" class="btn primary">
                            <i class="fas fa-save"></i>
                            Adicionar Cargo
                        </button>
                    </form>
                </div>

                <div class="list-section">
                    <h2><i class="fas fa-list"></i> Cargos Cadastrados</h2>
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>ID Discord</th>
                                    <th>Nome do Cargo</th>
                                    <th>Pontos</th>
                                    <th>Data Criação</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($roles as $role): ?>
                                    <tr>
                                        <td><?php echo $role['id']; ?></td>
                                        <td><code><?php echo htmlspecialchars($role['discord_role_id']); ?></code></td>
                                        <td><?php echo htmlspecialchars($role['role_name']); ?></td>
                                        <td><?php echo formatPoints($role['points_value']); ?> pts</td>
                                        <td><?php echo date('d/m/Y', strtotime($role['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="delete-btn" onclick="deleteItem('role', <?php echo $role['id']; ?>)">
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