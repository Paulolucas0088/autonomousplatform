<?php
session_start();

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

// Processar formulário de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Por favor, preencha todos os campos";
    } else {
        // Verificar se o usuário existe e se está banido
        $stmt = $pdo->prepare("SELECT u.id, p.email, u.username, u.password, u.status 
                       FROM users u 
                       INNER JOIN perfil p ON u.id = p.users_id 
                       WHERE u.username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user) {
            // Verificar se o usuário está banido
            if ($user['status'] === 'banido') {
                $error = "Esta conta foi permanentemente banida do sistema. Entre em contato com o suporte para mais informações.";
            } 
            // Verificar a senha
            else if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                header('Location: home.php');
                exit;
            } else {
                $error = "Usuário ou senha incorretos";
            }
        } else {
            $error = "Usuário ou senha incorretos";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SocialConnect</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/index.css">
   
</head>
<body>
    <div class="login-container">
        <h1 class="login-title"><i class="fas fa-user-lock"></i> Login</h1>

        <?php if (!empty($error)): ?>
            <?php if (isset($user) && $user['status'] === 'banido'): ?>
                <div class="banned-message">
                    <i class="fas fa-ban"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php else: ?>
                <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="index.php">
            <div class="form-group">
                <label for="username">Usuário</label>
                <input type="text" id="username" name="username" class="form-control" required 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn"><i class="fas fa-sign-in-alt"></i> Entrar</button>
        </form>

        <div class="register-link">
            Não tem uma conta? <a href="register.php">Registre-se</a>
        </div>

    </div>
</body>
</html>