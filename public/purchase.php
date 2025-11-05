<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Acesso negado']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$product_id = $data['product_id'] ?? null;

if (!$product_id) {
    echo json_encode(['success' => false, 'message' => 'Produto não especificado']);
    exit;
}

try {
    $pdo->beginTransaction();
    
    // Buscar produto
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch();
    
    if (!$product) {
        throw new Exception('Produto não encontrado ou indisponível');
    }
    
    // Buscar pontos ATUAIS do usuário (do banco, não da sessão)
    $stmt = $pdo->prepare("SELECT points FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user']['id']]);
    $user_points = $stmt->fetchColumn();
    
    if ($user_points < $product['price']) {
        throw new Exception('Pontos insuficientes. Você tem ' . formatPoints($user_points) . ' pontos e precisa de ' . formatPoints($product['price']));
    }
    
    // Calcular novos pontos (SUBTRAIR apenas o preço do produto)
    $new_points = $user_points - $product['price'];
    
    // Registrar compra
    $stmt = $pdo->prepare("INSERT INTO purchases (user_id, product_id, points_spent, status) VALUES (?, ?, ?, 'completed')");
    $stmt->execute([$_SESSION['user']['id'], $product_id, $product['price']]);
    
    // ATUALIZAR pontos do usuário (SUBTRAINDO o valor)
    $stmt = $pdo->prepare("UPDATE users SET points = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$new_points, $_SESSION['user']['id']]);
    
    // Registrar no histórico de pontos (valor NEGATIVO)
    $stmt = $pdo->prepare("INSERT INTO points_history (user_id, points_change, reason) VALUES (?, ?, ?)");
    $stmt->execute([$_SESSION['user']['id'], -$product['price'], "Compra: " . $product['name']]);
    
    $pdo->commit();
    
    // Atualizar sessão com os novos pontos
    $_SESSION['user']['points'] = $new_points;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Compra realizada com sucesso! Produto: ' . $product['name'],
        'new_points' => $new_points,
        'points_spent' => $product['price']
    ]);
    
} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>