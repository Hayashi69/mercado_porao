<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Verificar se é admin
if (!isset($_SESSION['user']) || !isAdmin($_SESSION['user']['discord_id'])) {
    echo json_encode(['success' => false, 'message' => 'Acesso negado']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$user_id = $data['user_id'] ?? null;
$points = $data['points'] ?? null;
$action = $data['action'] ?? 'set'; // 'set' ou 'add'

if (!$user_id || $points === null) {
    echo json_encode(['success' => false, 'message' => 'Dados inválidos']);
    exit;
}

try {
    $pdo->beginTransaction();
    
    if ($action === 'add') {
        // Adicionar pontos
        $stmt = $pdo->prepare("UPDATE users SET points = points + ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$points, $user_id]);
        
        // Registrar no histórico
        $stmt = $pdo->prepare("INSERT INTO points_history (user_id, points_change, reason) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $points, "Pontos adicionados manualmente pelo admin"]);
        
    } else {
        // Definir pontos (substituir)
        $stmt = $pdo->prepare("SELECT points FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $old_points = $stmt->fetchColumn();
        
        $difference = $points - $old_points;
        
        $stmt = $pdo->prepare("UPDATE users SET points = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$points, $user_id]);
        
        // Registrar no histórico
        if ($difference != 0) {
            $stmt = $pdo->prepare("INSERT INTO points_history (user_id, points_change, reason) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $difference, "Pontos ajustados manualmente pelo admin"]);
        }
    }
    
    $pdo->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Pontos atualizados com sucesso'
    ]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>