<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Verificação de admin
if (!isset($_SESSION['user']) || !isAdmin($_SESSION['user']['discord_id'])) {
    header('Location: ../index.php');
    exit;
}

// Estatísticas básicas
$stats = [];

// Total de usuários
$stmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$stats['users'] = $stmt->fetchColumn();

// Total de produtos
$stmt = $pdo->query("SELECT COUNT(*) as total FROM products WHERE is_active = 1");
$stats['products'] = $stmt->fetchColumn();

// Total de compras
$stmt = $pdo->query("SELECT COUNT(*) as total FROM purchases WHERE status = 'completed'");
$stats['purchases'] = $stmt->fetchColumn();

// Pontos totais distribuídos
$stmt = $pdo->query("SELECT SUM(points) as total FROM users");
$stats['total_points'] = $stmt->fetchColumn() ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Mercadão do Porão</title>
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
                <a href="../auth/logout.php" class="btn secondary" style="margin-left: 1rem;">
                    <i class="fas fa-sign-out-alt"></i>
                    Sair
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
       <nav class="admin-nav">
         <ul>
          <li><a href="index.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
          <li><a href="products.php"><i class="fas fa-box"></i> Produtos</a></li>
          <li><a href="categories.php"><i class="fas fa-tags"></i> Categorias</a></li>
          <li><a href="roles.php"><i class="fas fa-user-tag"></i> Cargos</a></li>
          <li><a href="../sync_points.php"><i class="fas fa-sync"></i> Gerenciar Pontos</a></li>
       </ul>
      </nav>

        <div class="admin-content">
            <h1><i class="fas fa-chart-pie"></i> Dashboard Administrativo</h1>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($stats['users']); ?></h3>
                        <p>Usuários Cadastrados</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($stats['products']); ?></h3>
                        <p>Produtos Ativos</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo number_format($stats['purchases']); ?></h3>
                        <p>Compras Realizadas</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo formatPoints($stats['total_points']); ?></h3>
                        <p>Pontos em Circulação</p>
                    </div>
                </div>
            </div>

            <div class="recent-activity">
                <h2><i class="fas fa-clock"></i> Atividade Recente</h2>
                
                <?php
                // Buscar compras recentes
                $stmt = $pdo->prepare("
                    SELECT u.username, p.name as product_name, pur.points_spent, pur.purchase_date
                    FROM purchases pur
                    JOIN users u ON pur.user_id = u.id
                    JOIN products p ON pur.product_id = p.id
                    WHERE pur.status = 'completed'
                    ORDER BY pur.purchase_date DESC
                    LIMIT 10
                ");
                $stmt->execute();
                $recent_purchases = $stmt->fetchAll();
                ?>
                
                <?php if (empty($recent_purchases)): ?>
                    <p>Nenhuma atividade recente.</p>
                <?php else: ?>
                    <div class="activity-list">
                        <?php foreach ($recent_purchases as $purchase): ?>
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <div class="activity-details">
                                    <p><strong><?php echo htmlspecialchars($purchase['username']); ?></strong> 
                                       comprou <strong><?php echo htmlspecialchars($purchase['product_name']); ?></strong></p>
                                    <small>
                                        <?php echo formatPoints($purchase['points_spent']); ?> pontos - 
                                        <?php echo date('d/m/Y H:i', strtotime($purchase['purchase_date'])); ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>