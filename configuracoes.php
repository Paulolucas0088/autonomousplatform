<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Configurações do banco de dados
$host = 'localhost';
$db   = 'propaganda_site';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

// Conexão com PDO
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

if (isset($_POST['remover_foto'])) {
    $users_id = $_SESSION['user_id'];
    
    // Buscar dados atuais
    $stmt = $pdo->prepare("SELECT foto_perfil FROM perfil WHERE users_id = ?");
    $stmt->execute([$users_id]);
    $perfil = $stmt->fetch();
    
    // Excluir arquivo de foto se existir
    if (!empty($perfil['foto_perfil']) && file_exists('uploads/' . $perfil['foto_perfil'])) {
        unlink('uploads/' . $perfil['foto_perfil']);
    }
    
    // Atualizar banco para remover referência da foto
    $stmt = $pdo->prepare("UPDATE perfil SET foto_perfil = NULL WHERE users_id = ?");
    $stmt->execute([$users_id]);
    
    header("Location: configuracoes.php?foto_removida=1");
    exit();
}


// Buscar dados do perfil
$users_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM perfil WHERE users_id = ? LIMIT 1");
$stmt->execute([$users_id]);
$dados = $stmt->fetch();

// Inicializar variável para foto
$foto_perfil = $dados['foto_perfil'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $users_id = $_SESSION['user_id'];
    
    // Processar upload de foto
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['foto_perfil']['tmp_name'];
        $file_name = $_FILES['foto_perfil']['name'];
        $file_size = $_FILES['foto_perfil']['size'];
        $file_type = $_FILES['foto_perfil']['type'];
        
        // Verificar se é uma imagem
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file_type, $allowed_types)) {
            die("Apenas imagens JPEG, PNG, GIF e WEBP são permitidas.");
        }
        
        // Verificar tamanho (máximo 2MB)
        if ($file_size > 2097152) {
            die("A imagem deve ter no máximo 2MB.");
        }
        
        // Criar diretório se não existir
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        // Gerar nome único para o arquivo
        $file_extension = pathinfo($file_name, PATHINFO_EXTENSION);
        $new_file_name = 'profile_' . $users_id . '_' . time() . '.' . $file_extension;
        $destination = $upload_dir . $new_file_name;
        
        // Mover arquivo
        if (move_uploaded_file($file_tmp, $destination)) {
            $foto_perfil = $new_file_name;
            $_SESSION['foto_perfil'] = $new_file_name;
            
            // Excluir foto antiga se existir
            if (!empty($dados['foto_perfil']) && file_exists($upload_dir . $dados['foto_perfil'])) {
                unlink($upload_dir . $dados['foto_perfil']);
            }
        } else {
            die("Erro ao fazer upload da imagem.");
        }
    }
    
    // Preparar os dados para inserção/atualização (INCLUINDO A FOTO)
    $dados = [
        'users_id' => $users_id,
        'nome' => $_POST['nome'] ?? '',
        'biografia' => $_POST['biografia'] ?? '',
        'localizacao' => $_POST['localizacao'] ?? '',
        'idioma' => $_POST['idioma'] ?? 'Português',
        'email' => $_POST['email'] ?? '',
        'telefone' => $_POST['telefone'] ?? '',
        'disponivel' => $_POST['disponivel'] ?? '44 horas',
        'pagamento' => $_POST['pagamento'] ?? 'Pix',
        'moeda' => $_POST['moeda'] ?? 'BRL',
        'foto_perfil' => $foto_perfil
    ];
    
    // Verificar se já existe um perfil para este usuário
    $stmt = $pdo->prepare("SELECT * FROM perfil WHERE users_id = ?");
    $stmt->execute([$users_id]);
    $perfil_existente = $stmt->fetch();
    
    if ($perfil_existente) {
        // Atualizar perfil existente
        $sql = "UPDATE perfil SET 
            nome = :nome, 
            biografia = :biografia, 
            localizacao = :localizacao, 
            idioma = :idioma, 
            email = :email, 
            telefone = :telefone, 
            disponivel = :disponivel, 
            pagamento = :pagamento, 
            moeda = :moeda, 
            foto_perfil = :foto_perfil 
            WHERE users_id = :users_id";
    } else {
        // Inserir novo perfil
        $sql = "INSERT INTO perfil (
            users_id, nome, biografia, localizacao, 
            idioma, email, telefone, disponivel, pagamento, moeda, foto_perfil
            ) VALUES (
            :users_id, :nome, :biografia, :localizacao, 
            :idioma, :email, :telefone, :disponivel, :pagamento, :moeda, :foto_perfil
            )";
    }
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($dados);
        
        // Redirecionar para evitar reenvio do formulário
        header("Location: configuracoes.php?success=1");
        exit();
    } catch (PDOException $e) {
        die("Erro ao salvar dados: " . $e->getMessage());
    }
}

// Processa remover foto de perfil
// Processar exclusão dos dados quando solicitado
if (isset($_POST['excluir_dados'])) {
    $users_id = $_SESSION['user_id'];
    
    try {
        // Excluir foto se existir
        if (!empty($dados['foto_perfil']) && file_exists('uploads/' . $dados['foto_perfil'])) {
            unlink('uploads/' . $dados['foto_perfil']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM perfil WHERE users_id = ?");
        $stmt->execute([$users_id]);
        
        // Redirecionar para evitar reenvio do formulário
        header("Location: configuracoes.php?excluir_dados=1");
        exit();
    } catch (PDOException $e) {
        die("Erro ao excluir dados: " . $e->getMessage());
    }
}

// Processar o formulário quando enviado
// Processar upload de foto

// Buscar dados do perfil
$users_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM perfil WHERE users_id = ? LIMIT 1");
$stmt->execute([$users_id]);
$dados = $stmt->fetch();

// ... (restante do código PHP permanece o mesmo) ...

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telefone = $_POST['telefone'] ?? '';
    // redireciona para meus_servicos.php com o telefone via POST
    echo '
    <form id="redirectForm" method="post" action="meus_servicos.php">
        <input type="hidden" name="telefone_whatsapp" value="' . htmlspecialchars($telefone) . '">
    </form>
    <script>
        document.getElementById("redirectForm").submit();
    </script>';
    exit;
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Freelancer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="css/configuracoes.css">
</head>
<style>
    .avatar-iniciais {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    font-weight: bold;
    color: white;
    cursor: pointer;
}
.profile-photo-container {
    position: relative;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    overflow: hidden;
    margin-bottom: 1rem;
    border: 3px solid var(--primary-blue);
    box-shadow: var(--card-shadow);
    cursor: pointer;
    transition: all 0.3s ease;
}


    </style>
<body>
    <header class="app-header">
        <div class="header-content">
            <div class="welcome-message">Configurações do Perfil</div>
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
                    <li><a href="meus_servicos.php"><i class="fas fa-briefcase"></i> Meus Serviços</a></li>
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
            <?php if (isset($_GET['success'])): ?>
                <div class="alert-success">Configurações salvas com sucesso!</div>
            <?php endif; ?>

            <?php if (isset($_GET['excluir_dados'])): ?>
                <div class="alert-success">Dados do perfil excluídos com sucesso!</div>
            <?php endif; ?>

           
           <!-- Seção da Foto de Perfil 4x4 -->
<!-- Seção da Foto de Perfil 4x4 -->
<!-- Seção da Foto de Perfil 4x4 -->


          <form method="post" action="configuracoes.php" enctype="multipart/form-data">

          <section class="form-section">
    <h2><i class="fas fa-camera"></i> Foto de Perfil</h2>
    <div class="profile-photo-section">
        <label for="foto_perfil" class="profile-photo-container">
            <?php if (!empty($dados['foto_perfil'])): ?>
                <img src="uploads/<?= htmlspecialchars($dados['foto_perfil']) ?>" alt="" class="profile-photo">
                <div class="photo-overlay">
                    <i class="fas fa-camera"></i>
                </div>
            <?php else: ?>
                <?php
                // Gerar avatar com iniciais
                $nome = $dados['nome'] ?? $_SESSION['username'];
                $iniciais = '';
                $nomes = explode(' ', $nome);
                
                if (count($nomes) > 0) {
                    $iniciais = strtoupper(substr($nomes[0], 0, 1));
                    if (count($nomes) > 1) {
                        $iniciais .= strtoupper(substr(end($nomes), 0, 1));
                    }
                } 
                // Gerar cor baseada no ID do usuário para consistência
                $cores = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#F9A826', '#6C5CE7', '#00B894'];
                $corIndex = $_SESSION['user_id'] % count($cores);
                $corFundo = $cores[$corIndex];
                ?>
                <div class="avatar-iniciais" style="background-color: <?= $corFundo ?>">
                    <?= $iniciais ?>
                </div>
                <div class="photo-overlay">
                    <i class="fas fa-camera"></i>
                </div>
            <?php endif; ?>
        </label>
    <input type="file" id="foto_perfil" name="foto_perfil" accept="image/*" class="photo-input">
     <?php if (!empty($dados['foto_perfil'])): ?>
            <button type="submit" name="remover_foto" value="1" class="btn btn-danger btn-remover-foto">
                <i class="fas fa-trash"></i> Remover Foto
            </button>
        <?php endif; ?>
<?php if (isset($_GET['foto_removida'])): ?>
    <div class="alert-success">Foto removida com sucesso!</div>
<?php endif; ?>
</div>

</section>
                
                <section class="form-section">
                    <h2><i class="fas fa-user-circle"></i> Perfil</h2>
                    <div class="form-group">
                        <label for="nome">Nome completo</label>
                        <input type="text" id="nome" name="nome" class="form-control" value="<?= htmlspecialchars($dados['nome'] ?? '') ?>" placeholder="Ex: Ana Souza" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="biografia">Biografia</label>
                        <textarea id="biografia" name="biografia" class="form-control" placeholder="Fale um pouco sobre você..."><?= htmlspecialchars($dados['biografia'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="localizacao">Localização</label>
                        <input type="text" id="localizacao" name="localizacao" class="form-control" value="<?= htmlspecialchars($dados['localizacao'] ?? '') ?>" placeholder="Cidade, País" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="idioma">Idioma preferido</label>
                        <select id="idioma" name="idioma" class="form-control" required>
                            <option <?= ($dados['idioma'] ?? '') == 'Português' ? 'selected' : '' ?>>Português</option>
                            <option <?= ($dados['idioma'] ?? '') == 'Inglês' ? 'selected' : '' ?>>Inglês</option>
                            <option <?= ($dados['idioma'] ?? '') == 'Espanhol' ? 'selected' : '' ?>>Espanhol</option>
                        </select>
                    </div>
                </section>

                <section class="form-section">
                    <h2><i class="fas fa-envelope"></i> Conta</h2>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="text" id="email" name="email" class="form-control" value="<?= htmlspecialchars($dados['email'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <input type="number" id="telefone" name="telefone" class="form-control" placeholder="Ex: 553199998888" value="<?= htmlspecialchars($dados['telefone'] ?? '') ?>" required>
                    </div>
                </section>

                <section class="form-section">
                    <h2><i class="fas fa-clock"></i> Disponibilidade</h2>
                    <div class="form-group">
                        <label for="disponivel">Horas por semana</label>
                        <select id="disponivel" name="disponivel" class="form-control">
                            <?php for($i = 44; $i <= 56; $i++): ?>
                                <option <?= ($dados['disponivel'] ?? '') == "$i horas" ? 'selected' : '' ?>><?= "$i horas" ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                </section>

                <section class="form-section">
                    <h2><i class="fas fa-money-bill-wave"></i> Pagamentos</h2>
                    <div class="form-group">
                        <label for="pagamento">Método de pagamento</label>
                        <select id="pagamento" name="pagamento" class="form-control" required>
                            <option <?= ($dados['pagamento'] ?? '') == 'Pix' ? 'selected' : '' ?>>Pix</option>
                            <option <?= ($dados['pagamento'] ?? '') == 'Paypal' ? 'selected' : '' ?>>Paypal</option>
                            <option <?= ($dados['pagamento'] ?? '') == 'Transferência' ? 'selected' : '' ?>>Transferência</option>
                            <option <?= ($dados['pagamento'] ?? '') == 'Outros' ? 'selected' : '' ?>>Outros</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="moeda">Moeda preferida</label>
                        <select id="moeda" name="moeda" class="form-control" required>
                            <option <?= ($dados['moeda'] ?? '') == 'BRL' ? 'selected' : '' ?>>BRL</option>
                            <option <?= ($dados['moeda'] ?? '') == 'USD' ? 'selected' : '' ?>>USD</option>
                            <option <?= ($dados['moeda'] ?? '') == 'EUR' ? 'selected' : '' ?>>EUR</option>
                        </select>
                    </div>
                </section>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Salvar Alterações</button>
                </div>

                <section class="form-section">
                    <h2><i class="fas fa-exclamation-triangle"></i> Encerrar Conta</h2>
                    <button type="button" class="btn btn-danger" onclick="confirmarExclusao()"><i class="fas fa-trash-alt"></i> Excluir todos os dados do perfil</button>
                </section>
                            </form>       
        </main>
    </div>

    <script>
        function confirmarExclusao() {
            if (confirm("Tem certeza que deseja excluir todos os dados do seu perfil? Esta ação não pode ser desfeita.")) {
                const form = document.createElement('form');
                form.method = 'post';
                form.action = 'configuracoes.php';
                
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'excluir_dados';
                input.value = '1';
                
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
        }
       
        // Dropdown menu functionality
        document.querySelectorAll('.has-dropdown > a').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');
            });
        });
document.getElementById('foto_perfil').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    document.querySelector('.profile-photo').src = e.target.result;
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
        document.getElementById('foto_perfil').addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        // Criar preview da imagem selecionada
        var reader = new FileReader();
        reader.onload = function(e) {
            // Substituir o avatar pela nova imagem
            document.querySelector('.profile-photo-container').innerHTML = 
                '<img src="' + e.target.result + '" alt="" class="profile-photo">' +
                '<div class="photo-overlay"><i class="fas fa-camera"></i></div>';
        }
        reader.readAsDataURL(this.files[0]);
        
        // Fazer submit automático do formulário
    }
});
    </script>
</body>
</html>