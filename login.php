<?php

require_once "db.php";
require_once "globals.php"; // para usar $BASE_URL e redirecionar à home

session_start();
$erro = null;
$success = null;
/* ... seus avisos ... */

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // opcional: validar o type se usar o hidden
  // if (($_POST["type"] ?? "") !== "login") { http_response_code(400); exit; }

  $email = trim($_POST["email"] ?? "");
  $senha = $_POST["password"] ?? "";

  if ($email === "" || $senha === "") {
    $erro = "Informe email e senha.";
  } else {
    // traga também o nome
    $stmt = $conn->prepare("SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1");
    $stmt->bindValue(":email", $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($senha, $user["password_hash"])) {
    session_regenerate_id(true);

    $_SESSION['user'] = [
  'id'    => (int)$user['id'],
  'name'  => $user['name'] ?? null,
  'email' => $user['email'] ?? null,
];

    header("Location: {$BASE_URL}");
    exit;
} else {
    $erro = "Email ou senha inválidos.";
}
  }}


?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Cadastrar</title>
  <!-- Ícones -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="stylelogin.css" rel="stylesheet">
</head>
<body>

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

  <div class="login-container">
    <div class="login-box">
      

      
      <form action="login.php" method="POST" autocomplete="on">
  <input type="hidden" name="type" value="login"><!-- opcional -->
        <h2>Formulário de Login</h2>
        <div class="input-group">
          <i class="fas fa-user"></i>  
          <input type="email" name="email" placeholder="Endereço de email" required>
        </div>
        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Senha" required>
        </div>
        <div class="options">
          <label><input type="checkbox" name="remember"> Lembrar-me</label>
          <a href="forgot.php">Esqueceu a sua senha?</a>
        </div>
        <?php if ($erro): ?>
        <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($erro) ?></div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
      <?php endif; ?>
        <button type="submit" class="login-btn">Entrar</button>
      </form>

      <div class="signup-link">
        <div>
        <p>Não é membro? <a href="register.php">Cadastre-se agora</a>
        </div>
        <a href="index.php">Continuar sem login</a>
      </div>
    </div>
  </div>
</body>
</html>
