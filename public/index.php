<?php
session_start();
require_once 'config/database.php';
require_once 'config/discord_config.php';
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mercadão do Porão - RPG Store</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="home-page">
    <div class="container">
        <header class="hero-section">
            <div class="logo-container">
                <i class="fas fa-dungeon"></i>
                <h1>Mercadão do Porão</h1>
                <p class="subtitle">Sua loja de recompensas RPG</p>
            </div>
        </header>

        <main class="main-content">
            <?php if (!isset($_SESSION['user'])): ?>
                <div class="welcome-card">
                    <h2><i class="fas fa-dice-d20"></i> Bem-vindo, Aventureiro!</h2>
                    <p>Conecte sua conta Discord e troque seus pontos de participação por recompensas épicas!</p>
                    
                    <div class="features">
                        <div class="feature">
                            <i class="fas fa-coins"></i>
                            <h3>Ganhe Pontos</h3>
                            <p>Participe de eventos e ganhe pontos automaticamente</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-gift"></i>
                            <h3>Troque Recompensas</h3>
                            <p>Use seus pontos para comprar Nitro, jogos e muito mais</p>
                        </div>
                        <div class="feature">
                            <i class="fas fa-crown"></i>
                            <h3>Benefícios VIP</h3>
                            <p>Desbloqueie vantagens exclusivas no servidor</p>
                        </div>
                    </div>

                    <a href="auth/discord_login.php" class="discord-login-btn">
                        <i class="fab fa-discord"></i>
                        Entrar com Discord
                    </a>
                </div>
            <?php else: ?>
                <div class="user-dashboard">
                    <div class="user-info">
                        <img src="<?php echo $_SESSION['user']['avatar']; ?>" alt="Avatar" class="user-avatar">
                        <div>
                            <h2>Bem-vindo, <?php echo $_SESSION['user']['username']; ?>!</h2>
                            <p class="points-display">
                                <i class="fas fa-coins"></i>
                                <span class="points"><?php echo formatPoints($_SESSION['user']['points']); ?></span> pontos
                            </p>
                        </div>
                    </div>
                    
                    <div class="quick-actions">
                        <a href="shop.php" class="action-btn primary">
                            <i class="fas fa-store"></i>
                            Visitar Loja
                        </a>
                        <a href="profile.php" class="action-btn secondary">
                            <i class="fas fa-user"></i>
                            Meu Perfil
                        </a>
                        
                        <?php if (isAdmin($_SESSION['user']['discord_id'])): ?>
                            <a href="admin/index.php" class="action-btn admin">
                                <i class="fas fa-cog"></i>
                                Painel Admin
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>