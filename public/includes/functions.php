<?php


function getDiscordUserInfo($access_token) {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => DISCORD_API_ENDPOINT . '/users/@me',
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $access_token],
        CURLOPT_RETURNTRANSFER => true
    ]);
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    return json_decode($response, true);
}

function getGuildMemberInfo($access_token, $guild_id) {
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => DISCORD_API_ENDPOINT . "/users/@me/guilds/$guild_id/member",
        CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $access_token],
        CURLOPT_RETURNTRANSFER => true
    ]);
    
    $response = curl_exec($curl);
    curl_close($curl);
    
    return json_decode($response, true);
}

function saveOrUpdateUser($pdo, $user_info, $roles) {
    // Verificar se usuário existe
    $stmt = $pdo->prepare("SELECT * FROM users WHERE discord_id = ?");
    $stmt->execute([$user_info['id']]);
    $existing_user = $stmt->fetch();
    
    $avatar_url = $user_info['avatar'] ? 
        "https://cdn.discordapp.com/avatars/{$user_info['id']}/{$user_info['avatar']}.png" : 
        "https://cdn.discordapp.com/embed/avatars/0.png";
    
    if ($existing_user) {
        // Usuário já existe - APENAS atualizar informações básicas
        // NÃO recalcular pontos automaticamente
        
        $stmt = $pdo->prepare("UPDATE users SET username = ?, avatar = ?, updated_at = NOW() WHERE discord_id = ?");
        $stmt->execute([$user_info['username'], $avatar_url, $user_info['id']]);
        
        return [
            'id' => $existing_user['id'],
            'discord_id' => $user_info['id'],
            'username' => $user_info['username'],
            'avatar' => $avatar_url,
            'points' => $existing_user['points'] // Mantém os pontos atuais
        ];
    } else {
        // Novo usuário - calcular pontos iniciais baseados nos cargos
        $points = calculateUserPoints($pdo, $roles);
        
        $stmt = $pdo->prepare("INSERT INTO users (discord_id, username, avatar, points) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_info['id'], $user_info['username'], $avatar_url, $points]);
        
        // Registrar ganho inicial de pontos
        if ($points > 0) {
            $stmt = $pdo->prepare("INSERT INTO points_history (user_id, points_change, reason) VALUES (?, ?, ?)");
            $stmt->execute([$pdo->lastInsertId(), $points, "Pontos iniciais ao cadastrar"]);
        }
        
        return [
            'id' => $pdo->lastInsertId(),
            'discord_id' => $user_info['id'],
            'username' => $user_info['username'],
            'avatar' => $avatar_url,
            'points' => $points
        ];
    }
}

function calculateUserPoints($pdo, $user_roles) {
    if (empty($user_roles)) {
        return 0;
    }
    
    $placeholders = str_repeat('?,', count($user_roles) - 1) . '?';
    $stmt = $pdo->prepare("SELECT SUM(points_value) as total_points FROM roles WHERE discord_role_id IN ($placeholders)");
    $stmt->execute($user_roles);
    
    $result = $stmt->fetch();
    return $result['total_points'] ?? 0;
}

// NOVA FUNÇÃO: Recalcular pontos baseado nos cargos atuais
function recalculateUserPoints($pdo, $user_id, $roles) {
    // Calcular pontos dos cargos
    $new_points = calculateUserPoints($pdo, $roles);
    
    // Buscar pontos atuais do usuário
    $stmt = $pdo->prepare("SELECT points FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $current_points = $stmt->fetchColumn();
    
    // Calcular diferença
    $difference = $new_points - $current_points;
    
    if ($difference != 0) {
        // Atualizar pontos
        $stmt = $pdo->prepare("UPDATE users SET points = points + ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$difference, $user_id]);
        
        // Registrar no histórico
        $reason = $difference > 0 ? "Novos cargos recebidos" : "Cargos removidos";
        $stmt = $pdo->prepare("INSERT INTO points_history (user_id, points_change, reason) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $difference, $reason]);
        
        return $current_points + $difference;
    }
    
    return $current_points;
}

function formatPoints($points) {
    return number_format($points, 0, ',', '.');
}

function isAdmin($discord_id) {
    // SUBSTITUA PELO SEU DISCORD ID AQUI
    $admin_ids = ['1022520787686666422'];
    return in_array($discord_id, $admin_ids);
}
?>