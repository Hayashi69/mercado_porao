<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Buscar histórico de compras
$stmt = $pdo->prepare("
    SELECT p.name, p.price, pur.purchase_date, pur.status 
    FROM purchases pur 
    JOIN products p ON pur.product_id = p.id 
    WHERE pur.user_id = ? 
    ORDER BY pur.purchase_date DESC 
    LIMIT 10
");
$stmt->execute([$_SESSION['user']['id']]);
$purchases = $stmt->fetchAll();

// Buscar histórico de pontos
$stmt = $pdo->prepare("
    SELECT points_change, reason, created_at 
    FROM points_history 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 20
");
$stmt->execute([$_SESSION['user']['id']]);
$points_history = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Mercadão do Porão</title>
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
            <h1><i class="fas fa-user"></i> Meu Perfil</h1>
            <p>Gerencie sua conta e veja seu histórico</p>
        </header>

        <div class="profile-container">
            <div class="profile-card">
                <div class="profile-info">
                    <img src="<?php echo $_SESSION['user']['avatar']; ?>" alt="Avatar" class="profile-avatar">
                    <div class="profile-details">
                        <h2><?php echo htmlspecialchars($_SESSION['user']['username']); ?></h2>
                        <p class="discord-id">ID Discord: <?php echo $_SESSION['user']['discord_id']; ?></p>
                        <div class="current-points">
                            <i class="fas fa-coins"></i>
                            <?php echo formatPoints($_SESSION['user']['points']); ?> pontos disponíveis
                        </div>
                    </div>
                </div>
                
                <div class="profile-actions">
                    <a href="shop.php" class="action-btn primary">
                        <i class="fas fa-store"></i>
                        Ir para Loja
                    </a>
                    <a href="auth/logout.php" class="action-btn secondary">
                        <i class="fas fa-sign-out-alt"></i>
                        Sair
                    </a>
                </div>
            </div>

            <div class="history-sections">
                <div class="history-section">
                    <h3><i class="fas fa-shopping-bag"></i> Histórico de Compras</h3>
                    <?php if (empty($purchases)): ?>
                        <div class="empty-history">
                            <i class="fas fa-shopping-cart"></i>
                            <p>Você ainda não fez nenhuma compra</p>
                            <a href="shop.php" class="btn primary">Visitar Loja</a>
                        </div>
                    <?php else: ?>
                        <div class="history-list">
                            <?php foreach ($purchases as $purchase): ?>
                                <div class="history-item">
                                    <div class="item-info">
                                        <h4><?php echo htmlspecialchars($purchase['name']); ?></h4>
                                        <p class="item-date">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo date('d/m/Y H:i', strtotime($purchase['purchase_date'])); ?>
                                        </p>
                                    </div>
                                    <div class="item-details">
                                        <span class="item-points">
                                            <i class="fas fa-coins"></i>
                                            <?php echo formatPoints($purchase['price']); ?> pontos
                                        </span>
                                        <span class="item-status status-<?php echo $purchase['status']; ?>">
                                            <?php 
                                            $status_labels = [
                                                'completed' => 'Concluída',
                                                'pending' => 'Pendente',
                                                'cancelled' => 'Cancelada'
                                            ];
                                            echo $status_labels[$purchase['status']] ?? $purchase['status'];
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="history-section">
                    <h3><i class="fas fa-chart-line"></i> Histórico de Pontos</h3>
                    <?php if (empty($points_history)): ?>
                        <div class="empty-history">
                            <i class="fas fa-coins"></i>
                            <p>Nenhuma movimentação de pontos ainda</p>
                        </div>
                    <?php else: ?>
                        <div class="history-list">
                            <?php foreach ($points_history as $history): ?>
                                <div class="history-item">
                                    <div class="item-info">
                                        <h4><?php echo htmlspecialchars($history['reason']); ?></h4>
                                        <p class="item-date">
                                            <i class="fas fa-calendar"></i>
                                            <?php echo date('d/m/Y H:i', strtotime($history['created_at'])); ?>
                                        </p>
                                    </div>
                                    <div class="item-details">
                                        <span class="item-points <?php echo $history['points_change'] > 0 ? 'positive' : 'negative'; ?>">
                                            <i class="fas fa-coins"></i>
                                            <?php echo $history['points_change'] > 0 ? '+' : ''; ?>
                                            <?php echo formatPoints($history['points_change']); ?> pontos
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>