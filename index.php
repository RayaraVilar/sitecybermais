<?php
require_once("globals.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CIBERSEGURANÇA</title>
    <link href="styles.css" rel="stylesheet">
</head>

<body id="top">
    <div class="cyber-bg">
        <div class="cyber-gradient"></div>
        <div class="matrix-rain" id="matrixRain"></div>
    </div>

    <div class="particles" id="particlesContainer"></div>

    <div class="data-streams" id="dataStreams"></div>

    <div class="orb orb1"></div>
    <div class="orb orb2"></div>
    <div class="orb orb3"></div>

    <div class="grid-overlay">
        <div class="grid-lines"></div>
        <div class="grid-glow"></div>
    </div>

    <div class="scanlines"></div>
    <div class="noise-overlay"></div>

    <nav>
        <div class="nav-container">
            <a href="#top" class="logo">CyberMais</a>
            <ul class="nav-links">
                <li><a href="#virus">Tipos de golpes</a></li>
                <li><a href="#ransoware">ransoware</a></li>
                <li><a href="#cyber">cibersegurança</a></li>
                <li><a href="#quizz">quizz</a></li>
            </ul>
            <div class="nav-bottom">
                <a href="<?= $BASE_URL ?>login.php" class="cadastro">Login / Cadastrar</a>
            </div>
            <button class="mobile-menu-button" id="mobileMenuBtn">
                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu-header">
            <a href="#top" class="mobile-menu-logo">Cibersegurança</a>
            <button class="mobile-menu-close" id="mobileMenuClose">✕</button>
        </div>
        <div class="mobile-menu-cta">
            <a href="#" class="cyber-button">Ainda não sei</a>
        </div>
        <nav class="mobile-menu-nav">
            <ul>
                <li><a href="#virus">Tipos de vírus</a></li>
                <li><a href="#ransoware">Ransoware</a></li>
                <li><a href="#cyber">Cybersegurança</a></li>
                <li><a href="#quizz">Quizz</a></li>
            </ul>
        </nav>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <h1 class="hero-title">
                <span class="hero-nexus">CYBER</span><span class="hero-flow">SEGURANÇA</span>
            </h1>
            <p class="hero-subtitle">O mundo digital está cheio de armadilhas. Descubra como funcionam os ataques
                cibernéticos e aprenda a se defender.</p>
            <div class="hero-buttons">
                <a href="#" class="btn-primary">Initialize System</a>
                <a href="#" class="btn-secondary">View Documentation</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats fade-up" id="stats">
        <div class="stats-container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">608M+</span>
                    <span class="stat-label">Vítimas de golpes por ano (global)</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">41%</span>
                    <span class="stat-label">Vítimas de tentativas de golpe no Brasil</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">94%</span>
                    <span class="stat-label">de Brasileiros sofrem tentativas de golpes pelo menos uma vez no mês</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">3B </span>
                    <span class="stat-label">de e-mails pishing enviados diariamente</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features fade-up" id="features">
        <div class="features-container">
            <div class="section-header">
                <h2 class="section-title">PRINCIPAIS GOLPES</h2>
                <p class="section-subtitle">Conheça os golpes mais comuns na internet, entenda como eles funcionam e
                    descubra como se proteger de cada um.
                </p>
            </div>

            <div class="golpes">
                <div class="golpe_estilizacao">
                    <div class="img_1">
                        <img class="image" src="images/phishing.png" alt="Phishing" data-anime="right">
                    </div>
                    <div class="vertical_1" data-anime="left">
                        <div class="titulo_1">
                            <h1>Phishing</h1>
                        </div>
                        <div class="descricao_1">
                            <p>Golpe em que criminosos se passam por empresas ou instituições confiáveis para roubar
                                dados
                                pessoais,
                                como senhas e informações bancárias, geralmente via e-mail, SMS ou sites falsos.</p>
                        </div>
                    </div>
                </div>

                <div class="golpe_estilizacao">
                    <div class="img_1">
                        <img class="image" src="images/ransoware.png" alt="Phishing">
                    </div>
                    <div class="vertical_1">
                        <div class="titulo_1">
                            <h1>Ransoware</h1>
                        </div>
                        <div class="descricao_1">
                            <p>Um tipo de vírus que bloqueia ou criptografa os arquivos da vítima e exige um pagamento
                                (geralmente em criptomoedas) para liberar o acesso aos dados.</p>
                        </div>
                    </div>
                </div>

                <div class="golpe_estilizacao">
                    <div class="img_1">
                        <img class="image" src="images/engsocial.png" alt="Phishing">
                    </div>
                    <div class="vertical_1">
                        <div class="titulo_1">
                            <h1>Engenharia Social</h1>
                        </div>
                        <div class="descricao_1">
                            <p>Técnicas de manipulação emocional e psicológica usadas por golpistas para convencer a
                                vítima a entregar informações sensíveis ou executar ações perigosas (como clicar em
                                links ou transferir dinheiro).</p>
                        </div>
                    </div>
                </div>

                <div class="golpe_estilizacao">
                    <div class="img_1">
                        <img class="image" src="images/phishing.png" alt="Phishing">
                    </div>
                    <div class="vertical_1">
                        <div class="titulo_1">
                            <h1>Rootkits</h1>
                        </div>
                        <div class="descricao_1">
                            <p>Rootkit é um tipo de malware projetado para se esconder dentro do sistema operacional e
                                manter acesso privilegiado (root) ao dispositivo sem ser detectado.

                                Ele não apenas invade o sistema, mas esconde sua presença e a de outros malwares,
                                enganando o antivírus e o usuário. Por isso, é muito usado em ataques persistentes e
                                avançados.</p>
                        </div>
                    </div>
                </div>

                <div class="golpe_estilizacao">
                    <div class="img_1">
                        <img class="image" src="images/phishing.png" alt="Phishing">
                    </div>
                    <div class="vertical_1">
                        <div class="titulo_1">
                            <h1>Falso suporte<br>técnico</h1>
                        </div>
                        <div class="descricao_1">
                            <p>O golpe de falso suporte técnico é uma forma de engenharia social combinada com phishing
                                e acesso remoto, em que o atacante simula ser um técnico de empresas conhecidas (como
                                Microsoft, bancos ou operadoras) para convencer a vítima a ceder controle do computador
                                ou instalar softwares maliciosos.</p>
                        </div>
                    </div>
                </div>

                <div class="golpe_estilizacao">
                    <div class="img_1">
                        <img class="image" src="images/phishing.png" alt="Phishing">
                    </div>
                    <div class="vertical_1">
                        <div class="titulo_1">
                            <h1>Golpe do pix</h1>
                        </div>
                        <div class="descricao_1">
                            <p>Fraude de transferência instantânea via Pix, que explora engenharia social, clonagem de
                                perfis e falsos pagamentos, usando o sistema de pagamento em tempo real do Banco Central
                                como meio rápido e difícil de reverter.</p>
                        </div>
                    </div>
                </div>

<div class="titulo-quiz"> 
<h1>Quiz</h1>
</div>

<form method="GET" action="quiz.php">
    <label>Tema:</label>
    <select name="tema">
        <option value="Phishing">Phishing</option>
        <option value="Ransomware">Ransomware</option>
        <option value="Rootkits">Rootkits</option>
    </select>

    <label>Dificuldade:</label>
    <select name="dificuldade">
        <option value="facil">Fácil</option>
        <option value="medio">Médio</option>
        <option value="dificil">Difícil</option>
    </select>

    <button type="submit">Iniciar Quiz</button>
</form>

<a href="estatisticas.php" class="botao-secundario">Ver meu desempenho</a>


               <!-- Footer -->
                <footer class="footer">
                    <div class="footer-content">
                        <div class="footer-links">
                            <a href="#">Privacy Policy</a>
                            <span class="footer-separator">•</span>
                            <a href="#">Terms of Service</a>
                            <span class="footer-separator">•</span>
                            <a href="#">Documentation</a>
                            <span class="footer-separator">•</span>
                            <a href="#">Contact Support</a>
                        </div>
                        <div class="footer-bottom">
                            <p>&copy; 2025 NexusFlow Systems. All realities reserved.</p>
                            <p class="footer-credit">Brought to you by <a href="https://templatemo.com" target="_blank"
                                    rel="noopener nofollow">TemplateMo</a></p>
                        </div>
                    </div>
                </footer>

                <script src="scripts.js"></script>
</body>

</html>