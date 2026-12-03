<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 50) {
    header("Location: index.php");
    exit();
}

header('Content-Type: text/html; charset=utf-8');

// Configurações do banco de dados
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

// Obter dados do formulário
$nome = addslashes($_POST['nome']);
$assunto = addslashes($_POST['assunto']);
$email = addslashes($_POST['email']);
$mensagem = addslashes($_POST['mensagem']);
$mensagem_id = $_POST['mensagem_id'] ?? null;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    // Configurações do servidor SMTP
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'suporteautonomous@gmail.com';
    $mail->Password = 'psou vpei lzoy nhbb'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Destinatários
    $mail->setFrom("suporteautonomous@gmail.com", "Autonomous");
    $mail->addAddress($email);

    // Conteúdo
    $mail->isHTML(true);
    $mail->Subject = $assunto;
    $mail->Body    = $mensagem;

    // Envia o email
    $mail->send();

    // Se o email foi enviado com sucesso, exclui a mensagem do banco de dados
    if ($mensagem_id) {
        $stmt = $pdo->prepare("DELETE FROM suporte_mensagens WHERE id = ?");
        $stmt->execute([$mensagem_id]);
         echo "<script>alert('E-mail enviado com sucesso!');
        window.location.href='admin_suporte.php';</script>";
    }

    // Redireciona com mensagem de sucesso
} catch (Exception $e) {
    // Em caso de erro
    echo "<script>alert('Houve algum erro!');
        window.location.href='admin_resposta.php';</script>";
}
?>