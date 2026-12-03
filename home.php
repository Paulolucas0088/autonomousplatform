<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: index.php");


$conn = new mysqli('localhost', 'root', '', 'propaganda_site');
$res = $conn->query("SELECT ads.*, users.username FROM ads JOIN users ON ads.user_id = users.id ORDER BY ads.created_at DESC");

$search_term = "";
$where_clause = "";
$highlight_id = null; 

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search_term = trim($_GET['search']);
    $escaped_search_term = $conn->real_escape_string($search_term);
    $where_clause = "WHERE (ads.content LIKE '%$escaped_search_term%' OR users.username LIKE '%$escaped_search_term%')";
}

if (!empty($escaped_search_term)) {
    $highlight_query = "SELECT ads.id FROM ads 
                        JOIN users ON ads.user_id = users.id 
                        WHERE (ads.content LIKE '%$escaped_search_term%' OR users.username LIKE '%$escaped_search_term%') 
                        LIMIT 1";
    $highlight_result = $conn->query($highlight_query);
    if ($highlight_result && $highlight_result->num_rows > 0) {
        $highlight_row = $highlight_result->fetch_assoc();
        $highlight_id = $highlight_row['id'];
    }
}

// CORREÇÃO: Consulta correta com JOIN e WHERE clause
$query = "SELECT ads.*, users.username 
          FROM ads 
          JOIN users ON ads.user_id = users.id 
          $where_clause 
          ORDER BY ads.created_at DESC";
          
$res = $conn->query($query);

// Verificar se houve erro na consulta
if (!$res) {
    die("Erro na consulta: " . $conn->error);
}
// Processar exclusão de proposta pelo admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_proposta']) && $_SESSION['user_id'] == 50) {
    $proposta_id = (int)$_POST['proposta_id'];
    
    // Verificar se a proposta existe
    $stmt = $conn->prepare("SELECT id FROM ads WHERE id = ?");
    $stmt->bind_param("i", $proposta_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Excluir a proposta
        $stmt = $conn->prepare("DELETE FROM ads WHERE id = ?");
        $stmt->bind_param("i", $proposta_id);
        $stmt->execute();
        
        // Também excluir registros relacionados
        $stmt = $conn->prepare("DELETE FROM servicos_aceitos WHERE ad_id = ?");
        $stmt->bind_param("i", $proposta_id);
        $stmt->execute();
        
        $stmt = $conn->prepare("DELETE FROM servicos_recusados WHERE ad_id = ?");
        $stmt->bind_param("i", $proposta_id);
        $stmt->execute();
        
        $exclusao_msg = "Proposta excluída com sucesso!";
        echo "<script>alert('$exclusao_msg'); window.location.href = 'home.php';</script>";
    } else {
        $exclusao_msg = "Proposta não encontrada.";
        echo "<script>alert('$exclusao_msg');</script>";
    }
}
$suggestions = array();
if (!empty($search_term)) {
    $suggestion_query = $conn->query("SELECT DISTINCT content FROM ads WHERE content LIKE '%$search_term%' LIMIT 5");
    while ($row = $suggestion_query->fetch_assoc()) {
        $suggestions[] = $row['content'];
    }
}
$num_results = $res ? $res->num_rows : 0;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialConnect - Bem-vindo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
     <link rel="stylesheet" href="css/home.css">
</head>
<body>
    <header class="app-header">
        <div class="header-content">
            <div class="welcome-message">Olá, <?php echo $_SESSION['username']; ?></div>
           <div class="search-container">
                <form class="search-form" method="GET" action="home.php">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" name="search" placeholder="Pesquisar serviços..." 
                           value="<?php echo htmlspecialchars($search_term); ?>" id="searchInput" autocomplete="off">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-arrow-right"></i>
                    </button>
                    <div class="suggestions-container" id="suggestionsContainer"></div>
                </form>
            </div>
            <ul class="header-menu">
                <li><a href="sair.php"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
            </ul>
        </div>
    </header>
    <center>
<?php if (!empty($search_term)): ?>
                <div class="search-results-info">
                    <strong>Resultados da pesquisa para: "<?php echo htmlspecialchars($search_term); ?>"</strong>
                    <a href="home.php" class="clear-search">Limpar pesquisa</a>
                </div>
            <?php endif; ?>
</center>
    <div class="main-container">
        <aside class="sidebar">
            <nav>
                <ul class="sidebar-menu">
                    <li class="has-dropdown">
                        <a href="#" class="active"><i class="fas fa-home"></i> Início <i class="fas fa-chevron-down dropdown-icon"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="meus_servicos.php"><i class="fas fa-briefcase"></i> Meus Serviços</a></li>
                            <li><a href="configuracoes.php"><i class="fas fa-user"></i> Editar Perfil</a></li>
                            <li><a href="sobre_nos.php"><i class="fas fa-info-circle"></i> Sobre Nós</a></li>
                            <li><a href="suporte.php"><i class="fas fa-headset"></i> Suporte</a></li>
<?php if ($_SESSION['user_id'] == 50): ?>
    <li><a href="admin_suporte.php"><i class="fas fa-envelope-open-text"></i>Ver Mensagens dos Usuários</a></li>
    <li><a href="ver_denuncias.php"><i class="fas fa-flag"></i>Ver Denúncias</a></li>
<?php endif; ?>
                      
                        </ul>
                    </li>
                </ul>
            </nav>
        </aside>

        <main class="content-area">
            <button id="addBtn" class="btn-add"><i class="fas fa-plus"></i> Novo Serviço</button>

       <form id="adForm" class="post-form" method="POST" action="add_ad.php">
    <textarea name="content" class="post-textarea" placeholder="Descreva seu serviço..." required></textarea>
    <input type="url" name="link" class="post-textarea" placeholder="Link relacionado (opcional - comece com http:// ou https://)" 
           style="margin-bottom: 1rem; height: auto; padding: 0.75rem;">
    <button type="submit" class="btn btn-post">Publicar</button>
</form>

            <div class="posts-container">
                <?php 
// Verifique se a consulta foi bem-sucedida antes do loop
if ($res && $res !== false) {
     if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()):
?>
                   <article class="post-card" id="ad-<?= $row['id'] ?>">
    <div class="post-header">
        <?php 
        // Buscar foto do usuário
        $user_id = $row['user_id'];
        $foto_stmt = $conn->prepare("SELECT p.foto_perfil 
                                    FROM perfil p 
                                    WHERE p.users_id = ?");
        $foto_stmt->bind_param("i", $user_id);
        $foto_stmt->execute();
        $foto_result = $foto_stmt->get_result();
        $foto_data = $foto_result->fetch_assoc();
        $foto_stmt->close();
        
        // Buscar nome de usuário para as iniciais
        $username_stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
        $username_stmt->bind_param("i", $user_id);
        $username_stmt->execute();
        $username_result = $username_stmt->get_result();
        $username_data = $username_result->fetch_assoc();
        $username_stmt->close();
        
        $username = $username_data['username'] ?? 'Usuário';
        $iniciais = strtoupper(substr($username, 0, 1));
        ?>
        
        <?php if (!empty($foto_data['foto_perfil']) && file_exists('uploads/' . $foto_data['foto_perfil'])): ?>
            <img src="uploads/<?= htmlspecialchars($foto_data['foto_perfil']) ?>" alt="Foto de perfil" class="user-avatar-img">
        <?php else: ?>
            <?php
            // Gerar cor baseada no ID do usuário para consistência
            $cores = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#F9A826', '#6C5CE7', '#00B894'];
            $corIndex = $user_id % count($cores);
            $corFundo = $cores[$corIndex];
            ?>
            <div class="user-avatar" style="background-color: <?= $corFundo ?>"><?= $iniciais ?></div>
        <?php endif; ?>
       

                            <div class="user-info">
                             <a href="perfil.php?user_id=<?= $row['user_id'] ?>" class="username"><?= $row['username'] ?></a>
                                <div class="post-time"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></div>
                            </div>
                            <?php if ($row['user_id'] == $_SESSION['user_id'] && $_SESSION['user_id'] != 50): ?>
                                <form method="POST" action="delete_ad.php">
                                    <input type="hidden" name="ad_id" value="<?= $row['id'] ?>">
                                    <button type="submit" class="btn-delete"><i class="fas fa-trash"></i></button>
                                </form>
                            <?php endif; ?>
                             <?php if ($_SESSION['user_id'] == 50): ?>
                                <form method="POST" action="" onsubmit="return confirm('Tem certeza que deseja excluir esta proposta?');">
                                    <input type="hidden" name="proposta_id" value="<?= $row['id'] ?>">
                                    <button type="submit" name="excluir_proposta" class="btn-admin-delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                        
                        
                        <div class="post-content">
    <?= nl2br(htmlspecialchars($row['content'])) ?>
    <?php if (!empty($row['link'])): ?>
        <div class="post-link-container">
            <a href="<?= htmlspecialchars($row['link']) ?>" target="_blank" rel="noopener noreferrer" class="post-link">
                <i class="fas fa-external-link-alt"></i> Acessar Link
            </a>
        </div>
    <?php endif; ?>
</div>
                        <?php if ($row['user_id'] != $_SESSION['user_id']): ?>
                            <div class="post-actions">
                                <button class="btn btn-accept" onclick="aceitarServico(<?= $row['id'] ?>, <?= $row['user_id'] ?>)">
                                    <i class="fas fa-check"></i> Aceitar
                                </button>
                                <button class="btn btn-decline" onclick="recusarServico(<?= $row['id'] ?>)">
                                    <i class="fas fa-times"></i> Recusar
                                </button>
                        <?php endif; ?>
                    </article>
                    <?php
    endwhile;
}else {
    if (!empty($search_term)) {
            echo '<div class="no-results">
                    <h3>Nenhum resultado encontrado</h3>
                    <p>Não foram encontrados anúncios correspondentes à sua pesquisa.</p>
                    <a href="home.php" class="btn btn-post">Ver todos os anúncios</a>
                  </div>';
        }
    }
} else {
    echo "<p>Erro ao carregar os dados. Por favor, tente novamente.</p>";
    // Para debugging, você pode descomentar a linha abaixo:
    // echo "Erro: " . $conn->error;

}


        ?>
                    </div>
            </div>
        </main>
    </div>

    <div class="fab" id="addBtnMobile"><i class="fas fa-plus"></i></div>

    <script>
        // Toggle post form
        const addBtn = document.getElementById('addBtn');
        const addBtnMobile = document.getElementById('addBtnMobile');
        const postForm = document.getElementById('adForm');
        
        [addBtn, addBtnMobile].forEach(btn => {
            btn.addEventListener('click', () => {
                postForm.style.display = postForm.style.display === 'block' ? 'none' : 'block';
                if (postForm.style.display === 'block') {
                    postForm.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // Dropdown menu functionality
        document.querySelectorAll('.has-dropdown > a').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');
            });
        });

        // Funções existentes
        function aceitarServico(adId, freelancerId) {
            fetch('aceitar_servico.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `ad_id=${adId}&freelancer_id=${freelancerId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById(`ad-${adId}`).remove();
                    showNotification('Serviço contratado com sucesso!', 'success');
                } else {
                    showNotification('Erro ao aceitar serviço: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Erro ao processar a solicitação', 'error');
            });
        }

        function recusarServico(adId) {
            if (confirm('Tem certeza que deseja recusar este serviço?')) {
                fetch('recusar_servico.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `ad_id=${adId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById(`ad-${adId}`).remove();
                        showNotification('Serviço recusado', 'info');
                    }
                });
            }
        }

        function showNotification(message, type) {
            // Implementar um sistema de notificação bonito aqui
            alert(message); // Temporário
        }
         const searchInput = document.getElementById('searchInput');
        const suggestionsContainer = document.getElementById('suggestionsContainer');
        
        if (searchInput && suggestionsContainer) {
            searchInput.addEventListener('input', function() {
                const searchText = this.value.trim();
                
                if (searchText.length < 2) {
                    suggestionsContainer.style.display = 'none';
                    return;
                }
                
                // Fazer requisição AJAX para buscar sugestões
                fetch(`get_suggestions.php?q=${encodeURIComponent(searchText)}`)
                    .then(response => response.json())
                    .then(suggestions => {
                        suggestionsContainer.innerHTML = '';
                        
                        if (suggestions.length > 0) {
                            suggestions.forEach(suggestion => {
                                const div = document.createElement('div');
                                div.className = 'suggestion-item';
                                div.textContent = suggestion;
                                div.addEventListener('click', () => {
                                    searchInput.value = suggestion;
                                    suggestionsContainer.style.display = 'none';
                                    searchInput.focus();
                                });
                                suggestionsContainer.appendChild(div);
                            });
                            suggestionsContainer.style.display = 'block';
                        } else {
                            suggestionsContainer.style.display = 'none';
                        }
                    })
                    .catch(error => {
                        console.error('Erro ao buscar sugestões:', error);
                        suggestionsContainer.style.display = 'none';
                    });
            });
            
            // Esconder sugestões quando clicar fora
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !suggestionsContainer.contains(e.target)) {
                    suggestionsContainer.style.display = 'none';
                }
            });
             searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    suggestionsContainer.style.display = 'none';
                }
            });
        }
         document.addEventListener('DOMContentLoaded', function() {
            <?php if ($highlight_id): ?>
                setTimeout(function() {
                    const highlightedAd = document.getElementById('ad-<?= $highlight_id ?>');
                    if (highlightedAd) {
                        highlightedAd.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center'
                        });
                    }
                }, 500); // Pequeno delay para garantir que a animação seja visível
            <?php endif; ?>
        });
    </script>
</body>
</html>