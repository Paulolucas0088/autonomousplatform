<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Não autenticado']);
    exit;
}

// Configurações do banco de dados
$host = 'localhost';
$db   = 'propaganda_site';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$ad_id = filter_input(INPUT_POST, 'ad_id', FILTER_VALIDATE_INT);
$freelancer_id = filter_input(INPUT_POST, 'freelancer_id', FILTER_VALIDATE_INT);

if (!$ad_id || !$freelancer_id) {
    echo json_encode(['success' => false, 'message' => 'IDs inválidos']);
    exit;
}

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    // Verifica se o anúncio ainda existe
    $stmt = $pdo->prepare("SELECT id FROM ads WHERE id = ?");
    $stmt->execute([$ad_id]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Anúncio não encontrado']);
        exit;
    }
    
    // Verifica se já foi aceito antes
    $stmt = $pdo->prepare("SELECT id FROM servicos_aceitos WHERE ad_id = ? AND user_id = ?");
    $stmt->execute([$ad_id, $_SESSION['user_id']]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Você já aceitou este serviço']);
        exit;
    }
    
    // Insere no histórico
    $stmt = $pdo->prepare("INSERT INTO servicos_aceitos (ad_id, user_id, freelancer_id) VALUES (?, ?, ?)");
    $stmt->execute([$ad_id, $_SESSION['user_id'], $freelancer_id]);
    
    echo json_encode(['success' => true]);
} catch(PDOException $e) {
    error_log("Erro no aceitar_servico.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erro no servidor']);
}

?>