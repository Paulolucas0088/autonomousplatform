<?php
session_start();
// Verifica se o usuário está logado e se é o admin (ID 50)
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 50) {
    header("Location: index.php");
    exit();
}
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

// Buscar a mensagem original se houver ID na URL
$mensagem_original = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM suporte_mensagens WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $mensagem_original = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialConnect - Responder Suporte</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
       <link rel="stylesheet" href="css/admin_resposta.css">
</head>
<body>
    <header class="app-header">
        <div class="header-content">
            <div class="welcome-message">Olá, <?php echo $_SESSION['username']; ?></div>
        </div>
    </header>

    <div class="main-container">
        <aside class="sidebar">
            <nav>
                <ul class="sidebar-menu">
                    <li><a href="home.php"><i class="fas fa-home"></i> Início</a></li>
                </ul>
            </nav>
        </aside>

        <main class="response-container">
            <a href="admin_suporte.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>

            <div class="response-header">
                <h1><i class="fas fa-reply"></i> Responder Mensagem de Suporte</h1>
            </div>

            <?php if ($mensagem_original): ?>
                <div class="original-message">
                    <h3>Mensagem Original:</h3>
                    <p><strong>De:</strong> <?= htmlspecialchars($mensagem_original['nome']) ?> (<?= htmlspecialchars($mensagem_original['email']) ?>)</p>
                    <p><strong>Assunto:</strong> <?= htmlspecialchars($mensagem_original['assunto']) ?></p>
                    <p><strong>Mensagem:</strong><br><?= nl2br(htmlspecialchars($mensagem_original['mensagem'])) ?></p>
                    <p><small>Enviado em: <?= date('d/m/Y H:i', strtotime($mensagem_original['data_envio'])) ?></small></p>
                </div>
            <?php endif; ?>

            <form class="response-form" action="enviar.php" method="POST">
                <?php if ($mensagem_original): ?>
                    <input type="hidden" name="mensagem_id" value="<?= $mensagem_original['id'] ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome" value="<?= $mensagem_original ? htmlspecialchars($mensagem_original['nome']) : '' ?>"required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email" value="<?= $mensagem_original ? htmlspecialchars($mensagem_original['email']) : '' ?>" required>
                </div>

                <div class="form-group">
                    <label for="assunto">Assunto:</label>
                    <input type="text" id="assunto" name="assunto" required>
                </div>

                <div class="form-group">
                    <label for="mensagem">Resposta:</label>
                    <textarea id="mensagem" name="mensagem" required></textarea>
                </div>

                <button type="submit" class="btn btn-submit">
                    <i class="fas fa-paper-plane"></i> Enviar Resposta
                </button>
            </form>
        </main>
    </div>
</body>
</html>