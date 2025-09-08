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

    <?php require_once("header.php");?>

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
                <div class="golpe_estilizacao" data-anime="right">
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

                <div class="golpe_estilizacao" data-anime="left">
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

                <div class="golpe_estilizacao" data-anime="right">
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

                <div class="golpe_estilizacao" data-anime="left">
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

                <div class="golpe_estilizacao" data-anime="right">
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

                <div class="golpe_estilizacao" data-anime="left">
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

<section id="quizz" class="quiz-section">
  <div class="quiz-wrap">
    

    <div class="quiz-card">
        <div class="quiz-header">
      <h1 class="quiz-title">
        <span>Q</span><span>u</span><span>i</span><span>z</span>
      </h1>
      <p class="quiz-sub">Escolha o tema e a dificuldade para começar.</p>
    </div>
      <form method="GET" action="quiz.php" class="quiz-form" autocomplete="off">
        <div class="field">
          <label for="tema">Tema</label>
          <div class="input-shell">
            <select id="tema" name="tema" required>
              <option style="color:black" value="Phishing">Phishing</option>
              <option style="color:black" value="Ransomware">Ransomware</option>
              <option style="color:black" value="Engenharia Social">Engenharia Social</option>
              <option style="color:black" value="Rootkits">Rootkits</option>
              <option style="color:black" value="Falso suporte técnico">Falso suporte técnico</option>
              <option style="color:black"value="Golpe do Pix">Golpe do Pix</option>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="dificuldade">Dificuldade</label>
          <div class="input-shell">
            <select id="dificuldade" name="dificuldade" required>
              <option value="facil">Fácil</option>
              <option value="medio">Médio</option>
              <option value="dificil">Difícil</option>
            </select>
          </div>
        </div>

        <div class="actions">
          <button type="submit" class="btn-primary-neon">Iniciar Quiz</button>
          <a href="estatisticas.php" class="btn-ghost">Ver meu desempenho</a>
        </div>
      </form>
    </div>
  </div>
</section>

<style>
root{
--primary-cyan:#00E5FF;
    --neon-pink:#FF2BD6;
    --neon-green:#7CFFA5;
    --bg-900:#05070b;
    --bg-800:#0A1016;
    --ink-300:#9fb0be;
    --ink-100:#E6F0F7;
    --card-border: rgba(255,255,255,.12);
}
    .quiz-section{
    position: relative;
    padding: clamp(48px, 8vw, 84px) 16px;
    isolation:isolate;
  }

  .quiz-wrap{
    max-width: 980px;
    margin: 0 auto;
  }

  .quiz-header{
    text-align:center;
    margin-bottom: 22px;
  }

  .quiz-title{
    font-size: clamp(36px, 6vw, 56px);
    letter-spacing: .1em;
    margin: 0;
    color: var(--ink-100);
    text-transform: uppercase;
    display:inline-flex;
    gap:.04em;
    filter: drop-shadow(0 0 12px rgba(0,229,255,.35));
  }
  .quiz-title span{
    display:inline-block;
    animation: glowshift 3.2s ease-in-out infinite;
  }
  .quiz-title span:nth-child(2){ animation-delay:.1s }
  .quiz-title span:nth-child(3){ animation-delay:.2s }
  .quiz-title span:nth-child(4){ animation-delay:.3s }

  @keyframes glowshift{
    0%,100%{ text-shadow: 0 0 0 rgba(0,229,255,0) }
    50%{ text-shadow: 0 0 16px rgba(0,229,255,.65), 0 0 30px rgba(0, 255, 42, 0.35) }
  }

  .quiz-sub{
    color: var(--ink-300);
    margin: 8px 0 0 0;
    font-size: clamp(14px, 1.8vw, 16px);
  }

  .quiz-card{
    position: relative;
    background: linear-gradient(180deg, rgba(10,16,22,.85), rgba(5,7,11,.85));
    border:1px solid var(--card-border);
    border-radius: 16px;
    padding: clamp(18px, 3vw, 28px);
    overflow: hidden;
    box-shadow: 0 6px 26px rgba(0,0,0,.45);
  }
  .quiz-card::before{
    content:"";
    position:absolute; inset:-2px;
    border-radius:18px;
    background: conic-gradient(from 180deg at 50% 50%, rgba(0,229,255,.25), rgba(255,43,214,.18), rgba(0,229,255,.25));
    filter: blur(14px);
    z-index:-1;
    opacity:.55;
  }

  .quiz-form{
    display:grid;
    grid-template-columns: 1fr 1fr;
    gap: clamp(12px, 2.4vw, 18px);
    align-items:end;
  }

  @media (max-width: 720px){
    .quiz-form{ grid-template-columns: 1fr; }
  }

  .field{
    display:flex;
    flex-direction:column;
    gap:8px;
    min-width:0;
  }

  .field label{
    color: var(--ink-100);
    font-size: 13px;
    letter-spacing: .12em;
    text-transform: uppercase;
    opacity:.85;
  }

  .input-shell{
    position:relative;
  }
  .input-shell::after{
    content:"";
    position:absolute; inset:-1px;
    border-radius:12px;
    pointer-events:none;
    background: linear-gradient(90deg, rgba(0,229,255,.55), rgba(4, 255, 0, 0.45));
    mask:linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
    -webkit-mask:linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
    mask-composite: exclude;
    -webkit-mask-composite: xor;
    padding:1px;
    opacity:.65;
  }

  select{
    width:100%;
    appearance:none;
    background:
      radial-gradient(120% 180% at 100% 0%, rgba(0,229,255,.08), transparent 40%) ,
      radial-gradient(120% 180% at 0% 100%, rgba(106, 255, 0, 0.06), transparent 40%),
      var(--bg-800);
    color: var(--ink-100);
    border:1px solid rgba(255,255,255,.14);
    border-radius:12px;
    padding: 14px 42px 14px 14px;
    font-size: 15px;
    outline:none;
    transition: border-color .2s ease, box-shadow .2s ease, transform .06s ease;
  }
  select:focus{
    border-color: rgba(0,229,255,.75);
    box-shadow: 0 0 0 6px rgba(0,229,255,.12);
    transform: translateZ(0) scale(1.01);
  }

  /* setinha do select */
  .input-shell::before{
    content:"▾";
    position:absolute; right:12px; top:50%; translate: 0 -50%;
    color: var(--primary-cyan);
    pointer-events:none;
    font-size: 16px;
    text-shadow: 0 0 10px rgba(0,229,255,.5);
  }

  .actions{
    display:flex; gap:12px; flex-wrap:wrap;
    justify-content:flex-start;
    grid-column: 1 / -1;
    margin-top: 4px;
  }

  .btn-primary-neon{
    --glow: 0 0 14px rgba(0,229,255,.66), 0 0 34px rgba(9, 255, 0, 0.32);
    padding: 12px 18px;
    border-radius: 12px;
    border: 1px solid rgba(0,229,255,.6);
    background: linear-gradient(90deg, rgba(0,229,255,.9), rgba(0, 255, 30, 0.85));
    color: #001016;
    font-weight: 800;
    letter-spacing:.04em;
    text-transform: uppercase;
    cursor:pointer;
    box-shadow: var(--glow);
    transition: transform .08s ease, filter .2s ease;
  }
  .btn-primary-neon:hover{ transform: translateY(-1px); filter: brightness(1.05); }
  .btn-primary-neon:active{ transform: translateY(0); filter: brightness(.98); }

  .btn-ghost{
    padding: 12px 16px;
    border-radius: 12px;
    border:1px solid rgba(255,255,255,.18);
    color: var(--ink-100);
    text-decoration:none;
    background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.02));
    transition: border-color .2s ease, background .2s ease, transform .08s ease;
  }
  .btn-ghost:hover{
    border-color: rgba(0,229,255,.65);
    background: linear-gradient(180deg, rgba(0,229,255,.08), rgba(255,43,214,.06));
    transform: translateY(-1px);
  }

  .actions{
    display:flex;
    justify-content:center;
    align-items:center;
  }
</style>


               <!-- Footer -->
                <footer class="footer">
                    <div class="footer-content">
                        <div class="footer-links">
                            <a href="#">Políticas de Privacidade</a>
                            <span class="footer-separator">•</span>
                            <a href="#">Termos de Serviço</a>
                            <span class="footer-separator">•</span>
                            <a href="#">Contato</a>
                        </div>
                        <div class="footer-bottom">
                            <p>&copy; 2025 Rayara Vilar. Todos os direitos reservados.</p>
                        </div>
                    </div>
                </footer>

                <script src="scripts.js"></script>
</body>

</html>