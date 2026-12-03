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

if (!$ad_id) {
    echo json_encode(['success' => false, 'message' => 'ID do anúncio inválido']);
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

    // Opcional: Registrar o serviço recusado
    $stmt = $pdo->prepare("INSERT INTO servicos_recusados (ad_id, user_id) VALUES (?, ?)");
    $stmt->execute([$ad_id, $_SESSION['user_id']]);
    
    echo json_encode(['success' => true, 'message' => 'Serviço recusado com sucesso']);
    
} catch(PDOException $e) {
    error_log("Erro em recusar_servico.php: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erro no servidor: ' . $e->getMessage()]);
}
?>