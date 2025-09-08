<?php
// forgot.php
require_once "db.php";

$feedback = null;

function base_url() {
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
  $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
  $path = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
  return $scheme . "://" . $host . ($path ? $path . "/" : "/");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");

  // Mensagem genérica (segurança)
  $feedback = "Se o e-mail existir, você receberá um link para redefinir a senha nos próximos minutos.";

  if ($email !== "") {
    // Procura o usuário
    $stmt = $conn->prepare("SELECT id, email FROM users WHERE email = :email LIMIT 1");
    $stmt->bindValue(":email", $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
      // Gera token + expiração (1 hora)
      $token = bin2hex(random_bytes(32)); // 64 chars
      $expires = (new DateTime("+1 hour"))->format("Y-m-d H:i:s");

      $up = $conn->prepare("UPDATE users SET reset_token = :t, reset_expires = :e WHERE id = :id");
      $up->bindValue(":t", $token);
      $up->bindValue(":e", $expires);
      $up->bindValue(":id", $user["id"]);
      $up->execute();

      // Monta link
      $resetLink = base_url() . "reset.php?token=" . urlencode($token);

      // Envia e-mail (ajuste o remetente)
      $to = $user["email"];
      $subject = "Redefinição de senha";
      $message = "Olá!\n\nRecebemos um pedido para redefinir sua senha.\n";
      $message .= "Use o link abaixo (válido por 1h):\n$resetLink\n\n";
      $message .= "Se não foi você, ignore este e-mail.\n";
      $headers = "From: no-reply@seudominio.com\r\nReply-To: no-reply@seudominio.com\r\n";

      // Tenta enviar; em dev local, o mail pode não estar configurado:
      @mail($to, $subject, $message, $headers);

      // Para facilitar testes em ambiente local, mostramos o link:
      $devMode = true;
      if ($devMode) {
        $feedback .= "<br><small>(Dev) Link direto: <a href=\"" . htmlspecialchars($resetLink) . "\">" . htmlspecialchars($resetLink) . "</a></small>";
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
  <title>Esqueci minha senha</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="styleforgot.css" rel="stylesheet">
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
      

      <?php if ($feedback): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $feedback ?></div>
      <?php endif; ?>

      <form action="forgot.php" method="POST" autocomplete="off">
        <div class="input-group">
          <h2>Esqueci minha senha</h2>
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" placeholder="Seu e-mail" required>
        </div>
        <button type="submit" class="login-btn">Enviar link de redefinição</button>
      </form>

      <div class="signup-link">
        <p>Lembrou a senha? </p><a href="login.php">Entrar</a>
      </div>
    </div>
  </div>
</body>
</html>
