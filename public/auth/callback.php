<?php
session_start();
require_once '../config/database.php';
require_once '../config/discord_config.php';
require_once '../includes/functions.php';

if (!isset($_GET['code'])) {
    header('Location: ../index.php');
    exit;
}

$code = $_GET['code'];

// Trocar código por token
$token_data = [
    'client_id' => DISCORD_CLIENT_ID,
    'client_secret' => DISCORD_CLIENT_SECRET,
    'grant_type' => 'authorization_code',
    'code' => $code,
    'redirect_uri' => DISCORD_REDIRECT_URI
];

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => DISCORD_API_ENDPOINT . '/oauth2/token',
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => http_build_query($token_data),
    CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
    CURLOPT_RETURNTRANSFER => true
]);

$response = curl_exec($curl);
$token_info = json_decode($response, true);
curl_close($curl);

if (!isset($token_info['access_token'])) {
    header('Location: ../index.php?error=auth_failed');
    exit;
}

// Buscar informações do usuário
$user_info = getDiscordUserInfo($token_info['access_token']);

if ($user_info) {
    // Para teste, vamos usar roles vazios se não conseguir pegar do servidor
    $roles = [];
    
    // Tente pegar informações do servidor (substitua SEU_GUILD_ID_AQUI pelo ID do seu servidor)
    $guild_member = getGuildMemberInfo($token_info['access_token'], '1282778813599846431');
    if ($guild_member && isset($guild_member['roles'])) {
        $roles = $guild_member['roles'];
    }
    
    // Salvar/atualizar usuário no banco
    $user = saveOrUpdateUser($pdo, $user_info, $roles);
    
    // Salvar na sessão
    $_SESSION['user'] = $user;
    
    header('Location: ../index.php');
} else {
    header('Location: ../index.php?error=auth_failed');
}
exit;
?>