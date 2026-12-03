<?php
session_start();

if (!isset($_SESSION['user_id'])) header("Location: index.php");

// Restante do código...
$host = 'localhost';
$db   = 'propaganda_site';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}

// Variáveis para mensagem de sucesso/erro
$erro_email = null;

// Verifica se o formulário foi submetido
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = htmlspecialchars($_SESSION['username']);
    $email = htmlspecialchars($_SESSION['email']);
    $assunto = htmlspecialchars($_POST['assunto']);
    $mensagem = nl2br(htmlspecialchars($_POST['mensagem']));
    $data_envio = date('d/m/Y H:i:s');
    
    // Configurações para enviar o e-mail
    try {
        // Insere os dados na tabela suporte_mensagens
        $stmt = $pdo->prepare("INSERT INTO suporte_mensagens 
                              (user_id, nome, email, assunto, mensagem, data_envio) 
                              VALUES 
                              (:user_id, :nome, :email, :assunto, :mensagem, :data_envio)");
        
        $stmt->execute([
            ':user_id' => $_SESSION['user_id'],
            ':nome' => $nome,
            ':email' => $email,
            ':assunto' => $assunto,
            ':mensagem' => $mensagem,
            ':data_envio' => $data_envio
        ]);
        
    } catch (PDOException $e) {
        $erro_email = "Ocorreu um erro ao enviar sua mensagem. Por favor, tente novamente mais tarde.";
        error_log("Erro ao enviar mensagem de suporte: " . $e->getMessage());
    }
}


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialConnect - Mensagem Enviada</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/visualizar_suporte.css">
</head>
<body>
   

    <div class="container">
        <?php if (isset($erro_email)): ?>
            <h1><i class="fas fa-exclamation-circle"></i> Erro no Envio</h1>
            <div class="error-message">
                <p><?php echo $erro_email; ?></p>
            </div>
        <?php else: ?>
            <h1><i class="fas fa-check-circle"></i> Mensagem Enviada com Sucesso!</h1>
            <div class="success-message">
                <p>Sua mensagem foi enviada para nossa equipe de suporte. Responderemos em até 24 horas úteis.</p>
            </div>
        <?php endif; ?>

        <div class="message-details">
            <h2>Detalhes da Mensagem:</h2>
            
            <div class="detail-row">
                <div class="detail-label">Data/Hora:</div>
                <div class="detail-value"><?php echo $data_envio; ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Remetente:</div>
                <div class="detail-value"><?php echo $nome; ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">E-mail:</div>
                <div class="detail-value"><?php echo $email; ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Assunto:</div>
                <div class="detail-value"><?php echo $assunto; ?></div>
            </div>
            
            <div class="detail-row">
                <div class="detail-label">Mensagem:</div>
                <div class="detail-value"><?php echo $mensagem; ?></div>
            </div>
        </div>

        <div class="btn-center">
            <a href="suporte.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Voltar para o Suporte
            </a>
        </div>
    </div>
    
        </form>
        </body>
        </html>