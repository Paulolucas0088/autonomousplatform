<?php
session_start();
if (!isset($_SESSION['user_id'])) header("Location: index.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SocialConnect - Sobre Nós</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/sobre_nos.css">
</head>
<body>
    <header class="app-header">
        <div class="header-content">
            <div class="welcome-message">Sobre Nós</div>
            <ul class="header-menu">
                <li><a href="sair.php"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
            </ul>
        </div>
    </header>

    <div class="main-container">
        </aside>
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
            </li>
        </ul>
    </nav>
</aside>


        <main class="about-container">

            <div class="about-header">
                <h1>Sobre Nós</h1>
                <p>Conectando talentos a oportunidades criativas</p>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-history"></i> Nossa História</h2>
                <p>
                    Tudo começou com uma ideia ousada nas salas de aula da Escola Técnica Estadual Ministro Alfredo de Vilhena Valadão. Lucas Gabriel Soares e Paulo Lucas, dois alunos do terceiro ano do ensino médio, criaram esta plataforma como um TCC — e ela cresceu para se tornar um verdadeiro sistema de conexões criativas entre freelancers e oportunidades.
                </p>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-bullseye"></i> Missão, Visão e Valores</h2>
                <div class="highlight">
                    <strong>Missão:</strong> Conectar profissionais autônomos a oportunidades criativas, com uma plataforma acessível e inovadora.
                </div>
                <div class="highlight">
                    <strong>Visão:</strong> Tornar-nos referência nacional em plataformas para freelancers na área de propaganda e criatividade.
                </div>
                <div class="highlight">
                    <strong>Valores:</strong> Inovação, Acessibilidade, Comprometimento, Valorização do talento jovem, Ética.
                </div>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-users"></i> Nossa Equipe</h2>
                <div class="team">
                    <div class="member">
                        <h3>Paulo Lucas</h3>
                        <p>Co-fundador e Desenvolvedor Full Stack. Responsável pela estrutura do sistema e experiência técnica.</p>
                    </div>
                    <div class="member">
                        <h3>Lucas Gabriel Soares</h3>
                        <p>Co-fundador e Designer de Experiência. Cuida da interface e da identidade visual da plataforma.</p>
                    </div>
                </div>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-heart"></i> Nossa Cultura</h2>
                <p>
                    Acreditamos que grandes ideias nascem em qualquer lugar — inclusive na escola. Valorizamos a leveza, a criatividade e o espírito colaborativo. Nossa cultura se baseia em aprendizado constante, liberdade para criar e respeito ao próximo.
                </p>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-star"></i> Nossos Diferenciais</h2>
                <ul style="list-style-position: inside; margin-left: 1rem;">
                    <li>Desenvolvido por estudantes, para estudantes e jovens profissionais.</li>
                    <li>Foco em projetos criativos e campanhas publicitárias.</li>
                    <li>Interface intuitiva e de fácil uso.</li>
                    <li>Plataforma acessível e sem burocracia.</li>
                </ul>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-trophy"></i> Conquistas</h2>
                <ul style="list-style-position: inside; margin-left: 1rem;">
                    <li>Projeto destaque no TCC da ETEC Ministro Alfredo de Vilhena Valadão.</li>
                    <li>Reconhecimento por inovação e aplicabilidade prática.</li>
                    <li>Apresentado em feiras e eventos de tecnologia educacional.</li>
                </ul>
            </div>

            <div class="about-section">
                <h2><i class="fas fa-globe"></i> De Estudantes para o Mundo</h2>
                <p>
                    Este é apenas o começo. Queremos crescer junto com os usuários, transformar ideias em oportunidades reais e provar que a juventude pode — e deve — ser protagonista da inovação.
                </p>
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