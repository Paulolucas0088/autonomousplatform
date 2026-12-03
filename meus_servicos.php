<?php
// ajuste conforme necessário
// Suponha que você tenha o ID do serviço aceito via GET ou lo

session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
    // Configurações do banco de dados (substitua pelos seus valores)
$host = 'localhost';
$db   = 'propaganda_site';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

try {
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $conn = new PDO($dsn, $user, $pass, $options);
    
    $stmt = $conn->prepare("
        SELECT sa.*, ads.content, u.username as freelancer_nome,p.telefone as freelancer_telefone
        FROM servicos_aceitos sa
        JOIN ads ON sa.ad_id = ads.id
        JOIN users u ON sa.freelancer_id = u.id
        LEFT JOIN perfil p ON sa.freelancer_id = p.users_id
        WHERE sa.user_id = ?
        ORDER BY sa.data_aceitacao DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $servicos = $stmt->fetchAll();
} catch(PDOException $e) {
    die("Erro ao buscar serviços: " . $e->getMessage());
}





// ... (código PHP existente permanece o mesmo) ...

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Serviços Aceitos</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/meus_servicos.css">
</head>
<body>
    <header class="app-header">
        <div class="header-content">
            <div class="welcome-message">Meus Serviços Aceitos</div>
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

        <main class="content-area">
            <h1 style="color: var(--primary-blue); margin-bottom: 1.5rem;">Meus Serviços Aceitos</h1>
            
            <?php if (empty($servicos)): ?>
                <div class="empty-message">
                    <p>Você ainda não aceitou nenhum serviço.</p>
                </div>
            <?php else: ?>
                <?php foreach ($servicos as $servico): ?>
                    <div class="servico-card">
                        <h3>Serviço de <a href="perfil.php?user_id=<?= $servico['freelancer_id'] ?>" class="username"><?= $servico['freelancer_nome'] ?></a></h3>
                        <div class="servico-meta">
                            <i class="fas fa-calendar-alt"></i> Aceito em: <?= date('d/m/Y H:i', strtotime($servico['data_aceitacao'])) ?>
                        </div>
                        <div class="servico-content">
                            <?= nl2br(htmlspecialchars($servico['content'])) ?>
                        </div>
                        <div class="whats-container">
    <?php
    $telefone = '';
    if (!empty($servico['freelancer_telefone'])) {
        $telefone = preg_replace('/[^0-9]/', '', $servico['freelancer_telefone']);
        $telefone = ltrim($telefone, '0');
    }
    
    if (!empty($telefone) && strlen($telefone) >= 10): 
        $link_whatsapp = 'https://wa.me/55' . $telefone;
    ?>
        <a href="<?= $link_whatsapp ?>" class="whatsapp-button" target="_blank">
            <img src="img/whats.png" alt="WhatsApp"/>
            <span>Conversar no WhatsApp</span>
        </a>
    <?php else: ?>
        <div class="no-whatsapp">
            <i class="fas fa-phone-slash"></i>
            <span>Contato não disponível</span>
        </div>
    <?php endif; ?>
</div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
            
        </main>
    </div>
</body>
</html>