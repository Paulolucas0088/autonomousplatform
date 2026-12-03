<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: index.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'] ?? null;
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $assunto = $_POST['assunto'];
    $mensagem = $_POST['mensagem'];
    
    // Inserir a mensagem - NÃO especificar data_envio para usar o DEFAULT
    $stmt = $pdo->prepare("
        INSERT INTO suporte_mensagens (user_id, nome, email, assunto, mensagem) 
        VALUES (:user_id, :nome, :email, :assunto, :mensagem)
    ");
    
    $stmt->execute([
        ':user_id' => $user_id,
        ':nome' => $nome,
        ':email' => $email,
        ':assunto' => $assunto,
        ':mensagem' => $mensagem
    ]);
    
    header("Location: suporte.php?success=1");
    exit();
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialConnect - Suporte</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/suporte.css">
</head>
<body>
      <header class="app-header">
        <div class="header-content">
            <div class="welcome-message">Suporte</div>
            <ul class="header-menu">
                <li><a href="sair.php"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
            </ul>
        </div>
    </header>

   <div class="main-container">
       <aside class="sidebar">
    <nav>
        <ul class="sidebar-menu">
                    <li><a href="home.php"><i class="fas fa-home"></i>Início</a></li>
                    <li><a href="meus_servicos.php"><i class="fas fa-briefcase"></i> Meus Serviços</a></li>
                    <li><a href="configuracoes.php" class="active"><i class="fas fa-user"></i> Editar Perfil</a></li>
                    <li><a href="sobre_nos.php"><i class="fas fa-info-circle"></i> Sobre Nós</a></li>
                    <li><a href="suporte.php"><i class="fas fa-headset"></i> Suporte</a></li>
                    <?php if ($_SESSION['user_id'] == 50): ?>
    <li><a href="admin_suporte.php"><i class="fas fa-envelope-open-text"></i>Ver Mensagens dos Usuários</a></li>
    <li><a href="ver_denuncias.php" class="active"><i class="fas fa-flag"></i> Ver Denúncias</a></li>
<?php endif; ?>
                </ul>
            </li>
        </ul>
    </nav>
</aside>

        <main class="support-container">
           
            <div class="support-header">
                <h1>Central de Suporte</h1>
                <p>Estamos aqui para te ajudar!</p>
            </div>

            <div class="support-section">
                <h2><i class="fas fa-question-circle"></i> Perguntas Frequentes</h2>
                <ul class="faq-list">
                    <li>
                        <strong>Como me cadastro como freelancer?</strong>
                        <p>Vá até a página de cadastro. Preencha seus dados para começar a receber propostas.</p>
                    </li>
                    <li>
                        <strong>Como retiro meu pagamento?</strong>
                        <p>Os pagamentos são liberados via transferência bancária ou PIX após aprovação do cliente. Configure seus dados financeiros nas Configurações da conta.</p>
                    </li>
                    <li>
                        <strong>Como entro em contato com o cliente?</strong>
                        <p>Utilize o Whatsapp para a comunicação.</p>
                    </li>
                    <li>
                        <strong>Como edito meu perfil?</strong>
                        <p>Acesse o menu lateral e clique no botão "Editar Perfil" para atualizar suas informações e foto.</p>
                    </li>
                </ul>
            </div>

            <div class="support-section">
                <h2><i class="fas fa-envelope"></i> Fale Conosco</h2>
                    <form class="support-form" action="visualizar_suporte.php" method="POST">
                    <label for="nome">Seu nome:</label>
                    <input type="text" id="nome" name="nome" value=" <?php echo $_SESSION['username']?>" required>

                    <label for="email">Seu e-mail:</label>
                    <input type="email" id="email" name="email" value="<?php echo $_SESSION['email']?> "required>

                    <label for="assunto">Assunto:</label>
                    <input type="text" id="assunto" name="assunto" required>

                    <label for="mensagem">Mensagem:</label>
                    <textarea id="mensagem" name="mensagem" required></textarea>

                    <button type="submit" class="btn btn-submit">
                        <i class="fas fa-paper-plane"></i> Enviar Mensagem
                    </button>
                </form>
            </div>

            <div class="support-section">
                <h2><i class="fas fa-phone-alt"></i> Outros Canais</h2>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <h3>E-mail</h3>
                        <p><a href="mailto:suporteautonomus@gmail.com">suporteautonomus@gmail.com</a></p>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <h3>Telefone</h3>
                        <p>(11) 4002-8922</p>
                    </div>
                    <div class="contact-item">
                        <i class="fab fa-whatsapp"></i>
                        <h3>WhatsApp</h3>
                        <p><a href="https://wa.me/5511999999999">(11) 99999-9999</a></p>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Dropdown menu functionality
        document.querySelectorAll('.has-dropdown > a').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');
            });
        });
    </script>
</body>
</html>