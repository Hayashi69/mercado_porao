<?php
session_start();
require_once 'config/database.php';
require_once 'config/discord_config.php';
require_once 'includes/functions.php';

// Verificar se é admin
if (!isset($_SESSION['user']) || !isAdmin($_SESSION['user']['discord_id'])) {
    die("Acesso negado");
}

// Listar todos os usuários
$stmt = $pdo->query("SELECT * FROM users ORDER BY username");
$users = $stmt->fetchAll();

// Processar sincronização se solicitado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'])) {
    $user_id = $_POST['user_id'];
    
    // Buscar usuário
    $stmt = $pdo->prepare("SELECT discord_id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();
    
    if ($user) {
        // Aqui você precisaria buscar os cargos atuais do Discord
        // Por enquanto, vamos apenas mostrar como funciona
        echo "<div style='background: green; color: white; padding: 10px; margin: 10px;'>";
        echo "Para sincronizar os pontos, o usuário precisa fazer logout e login novamente.";
        echo "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sincronizar Pontos - Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="nav-logo">
                <i class="fas fa-dungeon"></i>
                Mercadão do Porão - Sincronização
            </a>
            <div class="nav-user">
                <a href="admin/index.php" class="btn secondary">← Voltar ao Admin</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="admin-content">
            <h1><i class="fas fa-sync"></i> Gerenciar Pontos dos Usuários</h1>
            
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <div>
                    <p><strong>Como funciona:</strong></p>
                    <ul>
                        <li>Os pontos são calculados apenas no PRIMEIRO LOGIN</li>
                        <li>Depois disso, pontos são apenas GASTOS em compras</li>
                        <li>Para ADICIONAR pontos manualmente, use a opção abaixo</li>
                    </ul>
                </div>
            </div>

            <div class="table-container">
                <h2>Usuários Cadastrados</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Discord ID</th>
                            <th>Pontos Atuais</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['username']); ?></td>
                                <td><code><?php echo $user['discord_id']; ?></code></td>
                                <td><?php echo formatPoints($user['points']); ?> pts</td>
                                <td>
                                    <button class="btn primary" onclick="addPoints(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')">
                                        <i class="fas fa-plus"></i> Adicionar Pontos
                                    </button>
                                    <button class="btn secondary" onclick="setPoints(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['username']); ?>')">
                                        <i class="fas fa-edit"></i> Definir Pontos
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    function addPoints(userId, username) {
        const points = prompt(`Quantos pontos deseja ADICIONAR para ${username}?`, '100');
        if (points === null || points === '') return;
        
        const pointsNum = parseInt(points);
        if (isNaN(pointsNum) || pointsNum <= 0) {
            alert('Por favor, insira um número válido');
            return;
        }
        
        updateUserPoints(userId, pointsNum, 'add', username);
    }

    function setPoints(userId, username) {
        const points = prompt(`Definir pontos totais para ${username}:`, '1000');
        if (points === null || points === '') return;
        
        const pointsNum = parseInt(points);
        if (isNaN(pointsNum) || pointsNum < 0) {
            alert('Por favor, insira um número válido');
            return;
        }
        
        updateUserPoints(userId, pointsNum, 'set', username);
    }

    function updateUserPoints(userId, points, action, username) {
        fetch('update_points.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                user_id: userId,
                points: points,
                action: action
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(`Pontos de ${username} atualizados com sucesso!`);
                location.reload();
            } else {
                alert('Erro: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao atualizar pontos');
        });
    }
    </script>
</body>
</html>