<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
// Logo após esta linha:
$profile_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : $_SESSION['user_id'];

// Adicione imediatamente:
$is_own_profile = ($profile_user_id == $_SESSION['user_id']);

// E remova a definição posterior que está atualmente após as consultas ao banco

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
// Processar denúncia de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['denunciar_perfil'])) {
    $denunciado_id = (int)$_POST['denunciado_id'];
    $motivo = $_POST['motivo'];
    $descricao = trim($_POST['descricao']);
    
    // Verificar se não é o próprio perfil
    if ($denunciado_id == $_SESSION['user_id']) {
        $denuncia_msg = "Você não pode denunciar seu próprio perfil.";
    }
    // Verificar se já denunciou este perfil recentemente (opcional - evita spam)
    else {
        $stmt = $pdo->prepare("SELECT id FROM denuncias_perfil WHERE denunciante_id = ? AND denunciado_id = ? AND data_denuncia > DATE_SUB(NOW(), INTERVAL 24 HOUR)");
        $stmt->execute([$_SESSION['user_id'], $denunciado_id]);
        
        if ($stmt->rowCount() > 0) {
            $denuncia_msg = "Você já denunciou este perfil recentemente. Aguarde 24 horas.";
        } else {
            // Inserir denúncia no banco
            $stmt = $pdo->prepare("INSERT INTO denuncias_perfil (denunciante_id, denunciado_id, motivo, descricao) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $denunciado_id, $motivo, $descricao]);
            $denuncia_msg = "Denúncia enviada com sucesso! Nossa equipe analisará em breve.";
        }
    }
}
// Processar exclusão de avaliação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_avaliacao'])) {
    $avaliacao_id = (int)$_POST['avaliacao_id'];
    
    // Verificar se a avaliação pertence ao usuário logado
    $stmt = $pdo->prepare("SELECT id FROM avaliacoes WHERE id = ? AND avaliador_id = ?");
    $stmt->execute([$avaliacao_id, $_SESSION['user_id']]);
    
    if ($stmt->rowCount() > 0) {
        $stmt = $pdo->prepare("DELETE FROM avaliacoes WHERE id = ?");
        $stmt->execute([$avaliacao_id]);
        $avaliacao_msg = "Avaliação excluída com sucesso!";
    } else {
        $avaliacao_msg = "Você não tem permissão para excluir esta avaliação.";
    }
}
// Processar exclusão de avaliação
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_avaliacao'])) {
    $avaliacao_id = (int)$_POST['avaliacao_id'];
    
    // Verificar se a avaliação pertence ao usuário logado ou se é admin
    $stmt = $pdo->prepare("SELECT avaliador_id FROM avaliacoes WHERE id = ?");
    $stmt->execute([$avaliacao_id]);
    $avaliacao = $stmt->fetch();
    
    if ($avaliacao && ($avaliacao['avaliador_id'] == $_SESSION['user_id'] || $_SESSION['user_id'] == 50)) {
        $stmt = $pdo->prepare("DELETE FROM avaliacoes WHERE id = ?");
        $stmt->execute([$avaliacao_id]);
        $avaliacao_msg = "Avaliação excluída com sucesso!";
    } else {
        $avaliacao_msg = "Você não tem permissão para excluir esta avaliação.";
    }
}
// Processar avaliação se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['avaliar']) && $is_own_profile === false) {
    $nota = (int)$_POST['nota'];
    $comentario = trim($_POST['comentario']);
    
    // Validar nota (1-5)
    if ($nota >= 1 && $nota <= 5) {
        // Verificar se o usuário já avaliou este perfil
        $stmt = $pdo->prepare("SELECT id FROM avaliacoes WHERE avaliador_id = ? AND avaliado_id = ?");
        $stmt->execute([$_SESSION['user_id'], $profile_user_id]);
        $avaliacao_existente = $stmt->fetch();
        
        if ($avaliacao_existente) {
            // Atualizar avaliação existente
            $stmt = $pdo->prepare("UPDATE avaliacoes SET nota = ?, comentario = ? WHERE id = ?");
            $stmt->execute([$nota, $comentario, $avaliacao_existente['id']]);
            $avaliacao_msg = "Avaliação atualizada com sucesso!";
        } else {
            // Criar nova avaliação
            $stmt = $pdo->prepare("INSERT INTO avaliacoes (avaliador_id, avaliado_id, nota, comentario) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $profile_user_id, $nota, $comentario]);
            $avaliacao_msg = "Avaliação enviada com sucesso!";
        }
    } else {
        $avaliacao_msg = "Por favor, selecione uma nota entre 1 e 5 estrelas.";
    }
}

// Buscar avaliações do usuário
$stmt = $pdo->prepare("
    SELECT a.*, u.username as avaliador 
    FROM avaliacoes a 
    JOIN users u ON a.avaliador_id = u.id 
    WHERE a.avaliado_id = ?
    ORDER BY a.data_avaliacao DESC
");
$stmt->execute([$profile_user_id]);
$avaliacoes = $stmt->fetchAll();

// Calcular média de avaliações
$stmt = $pdo->prepare("SELECT AVG(nota) as media, COUNT(*) as total FROM avaliacoes WHERE avaliado_id = ?");
$stmt->execute([$profile_user_id]);
$media_avaliacoes = $stmt->fetch();
$media_estrelas = round($media_avaliacoes['media'] ?? 0, 1);
$total_avaliacoes = $media_avaliacoes['total'] ?? 0;

// Verificar se o usuário logado já avaliou este perfil
$minha_avaliacao = null;
if (!$is_own_profile && isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM avaliacoes WHERE avaliador_id = ? AND avaliado_id = ?");
    $stmt->execute([$_SESSION['user_id'], $profile_user_id]);
    $minha_avaliacao = $stmt->fetch();
}
// Buscar dados do usuário (dono do perfil)
$stmt = $pdo->prepare("SELECT username FROM users WHERE id = ?");
$stmt->execute([$profile_user_id]);
$user = $stmt->fetch();

// Buscar dados do perfil (do usuário dono do perfil)
$stmt = $pdo->prepare("SELECT * FROM perfil WHERE users_id = ? LIMIT 1");
$stmt->execute([$profile_user_id]);
$dados = $stmt->fetch();

// Verificar se é o próprio perfil do usuário logado
$is_own_profile = ($profile_user_id == $_SESSION['user_id']);


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações - Freelancer</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/perfil.css">
</head>
<style>
    /* Adicione seu CSS personalizado aqui */
    .edit-profile-btn {
    background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: var(--card-shadow);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.edit-profile-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
}
.profile-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #eee;
}

/* Para quando não há perfil configurado */
.empty-profile .btn {
    background: linear-gradient(135deg, var(--primary-blue), var(--primary-green));
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: var(--card-shadow);
    text-decoration: none;
    display: inline-block;
}

.empty-profile .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    background: linear-gradient(135deg, var(--primary-green), var(--primary-blue));
}
.profile-photo-container {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
}

.profile-picture-container {
    margin: 20px auto;
    text-align: center;
}

.profile-picture {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #ddd;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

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
    margin: 0 auto;
    border: 3px solid #ddd;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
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

            <?php if (isset($avaliacao_msg)): ?>
                <div class="alert-success"><?= htmlspecialchars($avaliacao_msg) ?></div>
            <?php endif; ?>

            <div class="container">
                <div class="profile-header">
                    <?php if (!$is_own_profile): ?>
    <button class="denunciar-btn" onclick="abrirModalDenuncia()">
        <i class="fas fa-flag"></i> Denunciar Perfil
    </button>
<?php endif; ?>
                    <?php if ($is_own_profile): ?>
                        <button class="edit-profile-btn" onclick="window.location.href='configuracoes.php'">Editar Perfil</button>
                    <?php endif; ?>
                </div>
<!-- Exibir foto de perfil -->
<div class="profile-picture-container">
    <?php if (!empty($dados['foto_perfil'])): ?>
        <img src="uploads/<?= htmlspecialchars($dados['foto_perfil']) ?>" alt="Foto de Perfil" class="profile-picture">
    <?php else: ?>
        <?php
        // Gerar avatar com iniciais (igual ao que está em configuracoes.php)
        $nome = $dados['nome'] ?? 'Usuário';
        $iniciais = '';
        $nomes = explode(' ', $nome);
        
        if (count($nomes) > 0) {
            $iniciais = strtoupper(substr($nomes[0], 0, 1));
            if (count($nomes) > 1) {
                $iniciais .= strtoupper(substr(end($nomes), 0, 1));
            }
        } else {
            $iniciais = 'U';
        }
        
        // Gerar cor baseada no ID do usuário para consistência
        $cores = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#F9A826', '#6C5CE7', '#00B894'];
        $corIndex = $profile_user_id % count($cores);
        $corFundo = $cores[$corIndex];
        ?>
        <div class="avatar-iniciais" style="background-color: <?= $corFundo ?>">
            <?= $iniciais ?>
        </div>
    <?php endif; ?>
</div>
                 <?php if ($dados || !$is_own_profile): ?>
    <section>
        <h2>Avaliações</h2>
        
        <?php if ($total_avaliacoes > 0): ?>
            <div class="rating-summary">
                <div class="average-rating">
                    <span class="average-number"><?= $media_estrelas ?></span>
                    <div class="stars">
                        <?php
                        $full_stars = floor($media_estrelas);
                        $half_star = ($media_estrelas - $full_stars) >= 0.5;
                        $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);
                        
                        for ($i = 0; $i < $full_stars; $i++): ?>
                            <i class="fas fa-star"></i>
                        <?php endfor; ?>
                        
                        <?php if ($half_star): ?>
                            <i class="fas fa-star-half-alt"></i>
                        <?php endif; ?>
                        
                        <?php for ($i = 0; $i < $empty_stars; $i++): ?>
                            <i class="far fa-star"></i>
                        <?php endfor; ?>
                    </div>
                    <span class="total-ratings">(<?= $total_avaliacoes ?> avaliações)</span>
                </div>
            </div>
        <?php else: ?>
            <p>Este usuário ainda não possui avaliações.</p>
        <?php endif; ?>
        
        <?php if (!$is_own_profile): ?>
            <div class="rating-form">
                <h3><?= $minha_avaliacao ? 'Editar sua avaliação' : 'Deixe sua avaliação' ?></h3>
                <form method="POST">
                    <div class="star-rating">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <input type="radio" id="star<?= $i ?>" name="nota" value="<?= $i ?>" 
                                <?= ($minha_avaliacao && $minha_avaliacao['nota'] == $i) ? 'checked' : '' ?> required>
                            <label for="star<?= $i ?>"><i class="fas fa-star"></i></label>
                        <?php endfor; ?>
                    </div>
                    
                    <textarea name="comentario" placeholder="Deixe um comentário (opcional)" 
                        rows="3"><?= $minha_avaliacao['comentario'] ?? '' ?></textarea>
                    <button type="submit" name="avaliar" class="btn">Enviar Avaliação</button>
                </form>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($avaliacoes)): ?>
            <div class="reviews-list">
                <?php foreach ($avaliacoes as $avaliacao): ?>
                    <div class="review">
                        <div class="review-header">
                            <span class="reviewer"><?= htmlspecialchars($avaliacao['avaliador']) ?></span>
                            <div class="review-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="<?= $i <= $avaliacao['nota'] ? 'fas' : 'far' ?> fa-star"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="review-date"><?= date('d/m/Y H:i', strtotime($avaliacao['data_avaliacao'])) ?></span>
                            <?php if (isset($row) && is_array($row) && $row['user_id'] == $_SESSION['user_id'] && $_SESSION['user_id'] != 50): ?>
                                <form method="POST" action="delete_ad.php">
                                    <input type="hidden" name="ad_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                                </form>
                            <?php endif; ?>
                            <?php if ($avaliacao['avaliador_id'] == $_SESSION['user_id'] || $_SESSION['user_id'] == 50): ?>
                        <form method="POST" class="delete-review-form">
                            <input type="hidden" name="avaliacao_id" value="<?= $avaliacao['id'] ?>">
                            <button type="submit" name="excluir_avaliacao" class="delete-review-btn" 
                                onclick="return confirm('Tem certeza que deseja excluir esta avaliação?')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    
                    
                            </button>
                        </form>
                    <?php endif; ?>
                        </div>
                        <?php if (!empty($avaliacao['comentario'])): ?>
                            <div class="review-comment"><?= htmlspecialchars($avaliacao['comentario']) ?></div>
                        <?php endif; ?>
                        
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
                <h1>Perfil de <?= htmlspecialchars($user['username'] ?? 'Usuário') ?></h1>
                
                
                <?php if ($dados): ?>
                    <section>
                        <h2>Informações Pessoais</h2>
                        <div class="profile-info">
                            <div class="info-label">Nome completo</div>
                            <div class="info-value"><?= htmlspecialchars($dados['nome'] ?? 'Não informado') ?></div>
                        </div>
                        
                        <div class="profile-info">
                            <div class="info-label">Biografia</div>
                            <div class="info-value"><?= htmlspecialchars($dados['biografia'] ?? 'Não informada') ?></div>
                        </div>
                        
                        <div class="profile-info">
                            <div class="info-label">Localização</div>
                            <div class="info-value"><?= htmlspecialchars($dados['localizacao'] ?? 'Não informada') ?></div>
                        </div>
                        
                        <div class="profile-info">
                            <div class="info-label">Idioma preferido</div>
                            <div class="info-value"><?= htmlspecialchars($dados['idioma'] ?? 'Português') ?></div>
                        </div>
                    </section>

                    <section>
                        <h2>Contato</h2>
                        <div class="profile-info">
                            <div class="info-label">Email</div>
                            <div class="info-value"><?= htmlspecialchars($dados['email'] ?? 'Não informado') ?></div>
                        </div>
                        
                        <div class="profile-info">
                            <div class="info-label">Telefone</div>
                            <div class="info-value"><?= htmlspecialchars($dados['telefone'] ?? 'Não informado') ?></div>
                        </div>
                    </section>

                    <section>
                        <h2>Disponibilidade</h2>
                        <div class="profile-info">
                            <div class="info-label">Horas por semana</div>
                            <div class="info-value"><?= htmlspecialchars($dados['disponivel'] ?? '44 horas') ?></div>
                        </div>
                    </section>

                    <section>
                        <h2>Pagamentos</h2>
                        <div class="profile-info">
                            <div class="info-label">Método de pagamento</div>
                            <div class="info-value"><?= htmlspecialchars($dados['pagamento'] ?? 'Pix') ?></div>
                        </div>
                        
                        <div class="profile-info">
                            <div class="info-label">Moeda preferida</div>
                            <div class="info-value"><?= htmlspecialchars($dados['moeda'] ?? 'BRL') ?></div>
                        </div>
                    </section>
                <?php else: ?>
                    <div class="empty-profile">
                        <p><?= $is_own_profile ? 'Você ainda não configurou seu perfil.' : 'Este usuário ainda não configurou o perfil.' ?></p>
                        <?php if ($is_own_profile): ?>
                            <button onclick="window.location.href='configuracoes.php'" class="btn empty-profile">Configurar Perfil</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <!-- Modal de Denúncia -->
<div id="modalDenuncia" class="modal">
    <div class="modal-content">
        <span class="close" onclick="fecharModalDenuncia()">&times;</span>
        <h2>Denunciar Perfil</h2>
        <?php if (isset($denuncia_msg)): ?>
            <div class="alert-<?= strpos($denuncia_msg, 'sucesso') !== false ? 'success' : 'error' ?>"><?= htmlspecialchars($denuncia_msg) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="denunciado_id" value="<?= $profile_user_id ?>">
            
            <div class="form-group">
                <label>Motivo da denúncia:</label>
                <select name="motivo" required>
                    <option value="">Selecione um motivo</option>
                    <option value="conteudo_inadequado">Conteúdo inadequado</option>
                    <option value="perfil_falso">Perfil falso</option>
                    <option value="spam">Spam</option>
                    <option value="comportamento_abusivo">Comportamento abusivo</option>
                    <option value="outro">Outro</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Descrição (opcional):</label>
                <textarea name="descricao" placeholder="Forneça detalhes sobre a denúncia..." rows="4"></textarea>
            </div>
            
            <div class="form-buttons">
                <button type="button" class="btn-cancelar" onclick="fecharModalDenuncia()">Cancelar</button>
                <button type="submit" name="denunciar_perfil" class="btn-denunciar">Enviar Denúncia</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalDenuncia() {
    document.getElementById('modalDenuncia').style.display = 'block';
}

function fecharModalDenuncia() {
    document.getElementById('modalDenuncia').style.display = 'none';
}

// Fechar modal clicando fora dele
window.onclick = function(event) {
    var modal = document.getElementById('modalDenuncia');
    if (event.target == modal) {
        fecharModalDenuncia();
    }
}
</script>
</body>
</html>