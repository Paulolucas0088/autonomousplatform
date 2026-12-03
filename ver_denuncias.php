<?php
session_start();

// Verificar se o usuário está logado e é o admin com id=50
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 50) {
    header("Location: home.php");
    exit();
}

// Conexão com o banco de dados
$conn = new mysqli('localhost', 'root', '', 'propaganda_site');

// Verificar conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Buscar todas as denúncias
$query = "SELECT d.*, 
                 denunciante.username as denunciante_nome,
                 denunciado.username as denunciado_nome,
                 denunciado.status as denunciado_status
          FROM denuncias_perfil d
          JOIN users denunciante ON d.denunciante_id = denunciante.id
          JOIN users denunciado ON d.denunciado_id = denunciado.id
          ORDER BY d.data_denuncia DESC";
          
$result = $conn->query($query);

// Processar mudança de status
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['mudar_status'])) {
        $denuncia_id = (int)$_POST['denuncia_id'];
        $novo_status = $_POST['novo_status'];
        
        $stmt = $conn->prepare("UPDATE denuncias_perfil SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $novo_status, $denuncia_id);
        
        if ($stmt->execute()) {
            $mensagem = "Status atualizado com sucesso!";
        } else {
            $mensagem = "Erro ao atualizar status: " . $conn->error;
        }
        
        $stmt->close();
        header("Location: ver_denuncias.php?msg=" . urlencode($mensagem));
        exit();
    }
    
    // Processar banimento do usuário
    if (isset($_POST['banir_usuario'])) {
        $usuario_id = (int)$_POST['usuario_id'];
        $denuncia_id = (int)$_POST['denuncia_id'];
        
        // Iniciar transação
        $conn->begin_transaction();
        
        try {
            // Marcar o usuário como banido
            $stmt = $conn->prepare("UPDATE users SET status = 'banido' WHERE id = ?");
            $stmt->bind_param("i", $usuario_id);
            $stmt->execute();
            $stmt->close();
            
            // Marcar a denúncia como resolvida
            $stmt = $conn->prepare("UPDATE denuncias_perfil SET status = 'resolvida' WHERE id = ?");
            $stmt->bind_param("i", $denuncia_id);
            $stmt->execute();
            $stmt->close();
            
            // Confirmar transação
            $conn->commit();
            
            $mensagem = "Usuário banido permanentemente com sucesso!";
            header("Location: ver_denuncias.php?msg=" . urlencode($mensagem));
            exit();
            
        } catch (Exception $e) {
            // Reverter transação em caso de erro
            $conn->rollback();
            $mensagem = "Erro ao banir usuário: " . $e->getMessage();
            header("Location: ver_denuncias.php?msg=" . urlencode($mensagem));
            exit();
        }
    }
}
  if (isset($_POST['excluir_denuncia'])) {
        $denuncia_id = (int)$_POST['denuncia_id'];
        
        $stmt = $conn->prepare("DELETE FROM denuncias_perfil WHERE id = ?");
        $stmt->bind_param("i", $denuncia_id);
        
        if ($stmt->execute()) {
            $mensagem = "Denúncia excluída com sucesso!";
        } else {
            $mensagem = "Erro ao excluir denúncia: " . $conn->error;
        }
        
        $stmt->close();
        header("Location: ver_denuncias.php?msg=" . urlencode($mensagem));
        exit();
    }


?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Denúncias - Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
     <link rel="stylesheet" href="css/ver_denuncias.css">
</head>
<body>
   <header class="app-header">
        <div class="header-content">
            <div class="welcome-message">Admin-Denúncias</div>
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
            <h1 class="page-title"><i class="fas fa-flag"></i> Denúncias de Perfis</h1>

            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
            <?php endif; ?>

            <?php if ($result && $result->num_rows > 0): ?>
                <table class="denuncias-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Denunciante</th>
                            <th>Denunciado</th>
                            <th>Status Usuário</th>
                            <th>Motivo</th>
                            <th>Descrição</th>
                            <th>Data</th>
                            <th>Status Denúncia</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($denuncia = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $denuncia['id'] ?></td>
                                <td>
                                    <a href="perfil.php?user_id=<?= $denuncia['denunciante_id'] ?>" 
                                       class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.85rem;">
                                        <i class="fas fa-user"></i> <?= htmlspecialchars($denuncia['denunciante_nome']) ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="perfil.php?user_id=<?= $denuncia['denunciado_id'] ?>" 
                                       class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.85rem;">
                                        <i class="fas fa-user"></i> <?= htmlspecialchars($denuncia['denunciado_nome']) ?>
                                    </a>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= $denuncia['denunciado_status'] ?>">
                                        <?= ucfirst($denuncia['denunciado_status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                    $motivos = [
                                        'conteudo_inadequado' => 'Conteúdo Inadequado',
                                        'perfil_falso' => 'Perfil Falso',
                                        'spam' => 'Spam',
                                        'comportamento_abusivo' => 'Comportamento Abusivo',
                                        'outro' => 'Outro'
                                    ];
                                    echo htmlspecialchars($motivos[$denuncia['motivo']] ?? $denuncia['motivo']);
                                    ?>
                                </td>
                                <td><?= nl2br(htmlspecialchars($denuncia['descricao'] ?? 'Sem descrição')) ?></td>
                                <td><?= date('d/m/Y H:i', strtotime($denuncia['data_denuncia'])) ?></td>
                                <td>
                                    <span class="status-badge status-<?= $denuncia['status'] ?>">
                                        <?= ucfirst($denuncia['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="acoes-container">
                                        <form method="POST" class="status-form">
                                            <input type="hidden" name="denuncia_id" value="<?= $denuncia['id'] ?>">
                                            </button>
                                        </form>
                                        
                                        <button type="button" class="btn-banir-usuario" 
                                                onclick="confirmarBanimento(<?= $denuncia['denunciado_id'] ?>, '<?= htmlspecialchars($denuncia['denunciado_nome']) ?>', <?= $denuncia['id'] ?>)"
                                                <?= $denuncia['denunciado_status'] == 'banido' ? 'disabled' : '' ?>>
                                            <i class="fas fa-ban"></i> 
                                            <?= $denuncia['denunciado_status'] == 'banido' ? 'Usuário Banido' : 'Banir Usuário' ?>
                                        </button>
                                         <form method="POST" style="display: inline;">
                                            <input type="hidden" name="denuncia_id" value="<?= $denuncia['id'] ?>">
                                            <button type="submit" name="excluir_denuncia" class="btn-excluir" 
                                                    onclick="return confirm('Tem certeza que deseja excluir esta denúncia?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-denuncias">
                    <i class="fas fa-flag"></i>
                    <h3>Nenhuma denúncia encontrada</h3>
                    <p>Não há denúncias de perfis no momento.</p>
                </div>
            <?php endif; ?>
        </main>
    </div>

    <!-- Modal de confirmação -->
    <div id="modalBanimento" class="modal">
        <div class="modal-content">
            <span class="close" onclick="fecharModal()">&times;</span>
            <h2><i class="fas fa-exclamation-triangle"></i> Confirmar Banimento</h2>
            <p id="modalMensagem">Tem certeza que deseja banir permanentemente este usuário?</p>
            <p><strong>Esta ação não pode ser desfeita!</strong> O usuário não poderá mais acessar o sistema.</p>
            
            <form id="formBanimento" method="POST">
                <input type="hidden" name="banir_usuario" value="1">
                <input type="hidden" name="usuario_id" id="usuarioId">
                <input type="hidden" name="denuncia_id" id="denunciaId">
                
                <div class="modal-buttons">
                    <button type="button" class="btn-cancel" onclick="fecharModal()">Cancelar</button>
                    <button type="submit" class="btn-confirm-ban">Banir Permanentemente</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fechar mensagens automaticamente após 5 segundos
        setTimeout(() => {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Funções para o modal de banimento
        function confirmarBanimento(usuarioId, usuarioNome, denunciaId) {
            document.getElementById('modalMensagem').textContent = 
                `Tem certeza que deseja banir permanentemente o usuário "${usuarioNome}"?`;
            
            document.getElementById('usuarioId').value = usuarioId;
            document.getElementById('denunciaId').value = denunciaId;
            
            document.getElementById('modalBanimento').style.display = 'block';
        }

        function fecharModal() {
            document.getElementById('modalBanimento').style.display = 'none';
        }

        // Fechar modal clicando fora
        window.onclick = function(event) {
            const modal = document.getElementById('modalBanimento');
            if (event.target == modal) {
                fecharModal();
            }
        }

        // Fechar modal com ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                fecharModal();
            }
        });
    </script>
</body>
</html>
<?php
// Fechar conexão
if ($result) {
    $result->free();
}
$conn->close();
?>