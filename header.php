<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__.'/globals.php';

$first = null;
if (!empty($_SESSION['user']['name'])) {
  $first = explode(' ', trim($_SESSION['user']['name']))[0];
} elseif (!empty($_SESSION['user']['email'])) {
  $first = strstr($_SESSION['user']['email'], '@', true); // fallback
}
?>
<nav>
  <div class="nav-container">
    <a href="<?= $BASE_URL ?>" class="logo">CyberMais</a>
    <ul class="nav-links">
      <li><a href="#virus">Tipos de golpes</a></li>
      <li><a href="#ransoware">ransoware</a></li>
      <li><a href="#cyber">cibersegurança</a></li>
      <li><a href="#quizz">quizz</a></li>
    </ul>

    <div class="nav-bottom">
      <?php if ($first): ?>
        <span class="user-name"><?= htmlspecialchars($first) ?></span>
        <a href="<?= $BASE_URL ?>logout.php" class="botaologout">Sair</a>
      <?php else: ?>
        <a href="<?= $BASE_URL ?>login.php" class="cadastro" style="background-color: var(--primary-cyan);
    padding: 10px;
    color: #000;
    font-weight: bold;
    border-radius: 5px;
    text-decoration: none;">Login / Cadastrar</a>
      <?php endif; ?>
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

