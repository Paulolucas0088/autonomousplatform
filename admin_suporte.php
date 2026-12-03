<?php
session_start();
// Verifica se o usuário está logado e se é o usuário com ID 50 (admin)
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 50) {
    header("Location: index.php");
    exit();
}

// Configurações do banco de dados (usando as mesmas do index.php)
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

// Buscar todas as mensagens de suporte
$stmt = $pdo->query("SELECT * FROM suporte_mensagens ORDER BY data_envio DESC");
$mensagens = $stmt->fetchAll();

function formatarData($data) {
    if (empty($data) || $data == '0000-00-00 00:00:00' || $data == '0000-00-00') {
        return 'Data não disponível';
    }
    
    try {
        $dataObj = new DateTime($data);
        return $dataObj->format('d/m/Y H:i');
    } catch (Exception $e) {
        return 'Data inválida';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialConnect - Visualizar Suportes</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin_suporte.css">
</head>
<body>
    <style>
          .main-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            max-width: 1200px;
            margin: 2rem auto;
            gap: 2rem;
        }

       
 .page-title {
            color: var(--primary-blue);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--light-blue);
        }
        
    </style>
 <header class="app-header">
        <div class="header-content">
            <div class="welcome-message">Admin-Suporte</div>
         <ul class="header-menu">
                <li><a href="sair.php"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
            </ul>
        </div>        
    </header>
    <div class="main-container">
        <aside class="sidebar">
            <nav>
                <ul class="sidebar-menu">
                    <li><a href="home.php"><i class="fas fa-home"></i> Início</a></li>
                    <li><a href="meus_servicos.php" class="active"><i class="fas fa-briefcase"></i> Meus Serviços</a></li>
                    <li><a href="configuracoes.php" class="active"><i class="fas fa-user"></i> Editar Perfil</a></li>
                    <li><a href="sobre_nos.php"><i class="fas fa-info-circle"></i> Sobre Nós</a></li>
                    <li><a href="suporte.php"><i class="fas fa-headset"></i> Suporte</a></li>
                    <?php if ($_SESSION['user_id'] == 50): ?>
    <li><a href="admin_suporte.php"><i class="fas fa-envelope-open-text"></i>Ver Mensagens dos Usuários</a></li>
    <li><a href="ver_denuncias.php" class="active"><i class="fas fa-flag"></i> Ver Denúncias</a></li>
<?php endif; ?>
                </ul>
            </nav>
        </aside>
        <div class="container">
             <h1 class="page-title"><i class="fas fa-headset"></i> Mensagens de Suporte</h1>
        <?php if (empty($mensagens)): ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h3>Nenhuma mensagem de suporte encontrada</h3>
                <p>Nenhum usuário enviou mensagens de suporte ainda.</p>
            </div>
        <?php else: ?>
            <div class="mensagens-container">
               <?php foreach ($mensagens as $mensagem): ?>
    <div class="mensagem-card">
        <div class="mensagem-header">
            <h3 class="mensagem-title"><?= htmlspecialchars($mensagem['assunto']) ?></h3>
             <span class="mensagem-date">
                                    <?= formatarData($mensagem['data_envio']) ?>
                                </span>
            </span>
        </div>
        <div class="mensagem-user">
            <i class="fas fa-user"></i>
            <span><?= htmlspecialchars($mensagem['nome']) ?></span>
        </div>
        
        <div class="mensagem-user">
            <i class="fas fa-envelope"></i>
            <span><?= htmlspecialchars($mensagem['email']) ?></span>
        </div>
        
        <div class="mensagem-content">
            <p><?= nl2br(htmlspecialchars($mensagem['mensagem'])) ?></p>
        </div>
        
        <div style="margin-top: 1rem; text-align: right;">
            <span class="status-badge status-<?= $mensagem['status'] ?? 'pendente' ?>">
                <?= ucfirst($mensagem['status'] ?? 'pendente') ?>
            </span>
          
            <button class="btn-resposta" onclick="window.location.href='admin_resposta.php?id=<?= $mensagem['id'] ?>'">
                <i class="fas fa-paper-plane"></i> Responder
            </button>
        </div>
    </div>
<?php endforeach; ?>
            </div>
        <?php endif; ?>
       
    </div>
</body>
</html>