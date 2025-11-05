<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste Admin - Mercadão do Porão</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #1a1a2e;
            color: white;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 15px;
        }
        .success { color: #2ecc71; }
        .error { color: #e74c3c; }
        .warning { color: #f39c12; }
        .info { color: #3498db; }
        .code {
            background: rgba(0,0,0,0.3);
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-family: monospace;
        }
        .btn {
            background: #ff6b35;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 10px 5px;
        }
        .btn:hover { background: #e55a2e; }
        .step {
            background: rgba(255,255,255,0.05);
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #ff6b35;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Teste de Configuração Admin</h1>
        
        <?php if (!isset($_SESSION['user'])): ?>
            <div class="error">
                <h2>❌ Usuário não está logado</h2>
                <p>Você precisa fazer login com Discord primeiro.</p>
                <a href="index.php" class="btn">Fazer Login</a>
            </div>
        <?php else: ?>
            <div class="success">
                <h2>✅ Usuário logado com sucesso!</h2>
            </div>
            
            <div class="step">
                <h3>📋 Informações do seu usuário:</h3>
                <div class="code">
                    <strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION['user']['username']); ?><br>
                    <strong>Discord ID:</strong> <?php echo $_SESSION['user']['discord_id']; ?><br>
                    <strong>Pontos:</strong> <?php echo $_SESSION['user']['points']; ?>
                </div>
            </div>
            
            <?php
            // IDs admin configurados (SUBSTITUA AQUI PELO SEU ID)
            $admin_ids = [
                'COLOQUE_SEU_DISCORD_ID_AQUI', // ⚠️ SUBSTITUA ESTE PELO SEU ID REAL
            ];
            
            $user_id = $_SESSION['user']['discord_id'];
            $is_admin = in_array($user_id, $admin_ids);
            ?>
            
            <div class="step">
                <h3>🔑 Verificação de Admin:</h3>
                <div class="code">
                    <strong>Seu ID:</strong> <?php echo $user_id; ?><br>
                    <strong>IDs Admin cadastrados:</strong><br>
                    <?php foreach ($admin_ids as $admin_id): ?>
                        - <?php echo $admin_id; ?><br>
                    <?php endforeach; ?>
                </div>
                
                <?php if ($is_admin): ?>
                    <div class="success">
                        <h3>🎉 PARABÉNS! Você é ADMIN!</h3>
                        <p>Você pode acessar o painel administrativo.</p>
                        <a href="admin/index.php" class="btn">🚀 Acessar Painel Admin</a>
                    </div>
                <?php else: ?>
                    <div class="error">
                        <h3>❌ Você NÃO é admin ainda</h3>
                        <p><strong>Problema:</strong> Seu Discord ID não está na lista de administradores.</p>
                        <p><strong>COPIE ESTE ID:</strong> <span style="background: yellow; color: black; padding: 5px;"><?php echo $user_id; ?></span></p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <div class="step">
            <h3>🔗 Links Úteis:</h3>
            <a href="index.php" class="btn">🏠 Início</a>
            <a href="shop.php" class="btn">🛒 Loja</a>
            <a href="profile.php" class="btn">👤 Perfil</a>
            <?php if (isset($_SESSION['user']) && $is_admin): ?>
                <a href="admin/index.php" class="btn">⚙️ Admin</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>