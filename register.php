<?php
// register.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once "db.php";
require_once "globals.php"; // para usar $BASE_URL nos redirects

$erro = null;
$ok = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name   = trim($_POST["name"] ?? "");
  $email  = trim($_POST["email"] ?? "");
  $senha  = $_POST["password"] ?? "";
  $confirm= $_POST["confirm_password"] ?? "";

  if ($name === "" || mb_strlen($name) < 2) {
    $erro = "Informe seu nome.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erro = "Informe um email válido.";
  } elseif (strlen($senha) < 6) {
    $erro = "A senha deve ter ao menos 6 caracteres.";
  } elseif ($senha !== $confirm) {
    $erro = "As senhas não conferem.";
  } else {
    try {
      // checa duplicidade
      $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
      $stmt->bindValue(":email", $email);
      $stmt->execute();

      if ($stmt->fetch()) {
        $erro = "Este email já está cadastrado.";
      } else {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $ins = $conn->prepare(
          "INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)"
        );
        $ins->bindValue(":name",  $name);
        $ins->bindValue(":email", $email);
        $ins->bindValue(":hash",  $hash);
        $ins->execute();

        // === Fluxo atual: vai para o login com mensagem ===
        header("Location: {$BASE_URL}login.php?success=1");
        exit;

        /* === OPCIONAL: auto-login e voltar para a home ===
        $_SESSION['user'] = [
          'id'    => (int)$conn->lastInsertId(),
          'name'  => $name,
          'email' => $email
        ];
        header("Location: {$BASE_URL}");
        exit;
        */
      }
    } catch (PDOException $e) {
      if ((int)$e->getCode() === 23000) {
        $erro = "Este email já está cadastrado.";
      } else {
        $erro = "Erro ao cadastrar. Tente novamente.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Criar conta</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="styleregister.css" rel="stylesheet">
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

      <?php if ($erro): ?>
        <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($erro) ?></div>
      <?php endif; ?>

      <form action="register.php" method="POST" autocomplete="off">
        <div class="input-group">
          <h2>Criar conta</h2>
        </div>

        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="name" placeholder="Seu nome" required>
        </div>

        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" placeholder="Seu email" required>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" placeholder="Crie uma senha" required>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="confirm_password" placeholder="Confirme a senha" required>
        </div>

        <button type="submit" class="login-btn">Cadastrar</button>
      </form>

      <div class="signup-link">
        <p>Já tem conta?</p> <a href="login.php"> Entrar</a>
      </div>
    </div>
  </div>
</body>
</html>
