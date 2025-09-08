<?php
// reset.php
require_once "db.php";

$token = $_GET["token"] ?? "";
$erro = null;
$ok = null;

// Valida o token e busca o usuário
function findUserByValidToken(PDO $conn, string $token) {
  if ($token === "") return null;
  $stmt = $conn->prepare("
    SELECT id, email, reset_expires
    FROM users
    WHERE reset_token = :t
    LIMIT 1
  ");
  $stmt->bindValue(":t", $token);
  $stmt->execute();
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$user) return null;

  $now = new DateTime();
  $exp = new DateTime($user["reset_expires"]);
  if ($exp < $now) return null;

  return $user;
}

$user = findUserByValidToken($conn, $token);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $token = $_POST["token"] ?? "";
  $password = $_POST["password"] ?? "";
  $confirm  = $_POST["confirm_password"] ?? "";

  $user = findUserByValidToken($conn, $token);

  if (!$user) {
    $erro = "Link inválido ou expirado. Solicite novamente.";
  } elseif (strlen($password) < 6) {
    $erro = "A senha deve ter ao menos 6 caracteres.";
  } elseif ($password !== $confirm) {
    $erro = "As senhas não conferem.";
  } else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $up = $conn->prepare("
      UPDATE users
      SET password_hash = :h, reset_token = NULL, reset_expires = NULL
      WHERE id = :id
    ");
    $up->bindValue(":h", $hash);
    $up->bindValue(":id", $user["id"]);
    $up->execute();

    // Redireciona para login com mensagem
    header("Location: login.php?success=2");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Redefinir senha</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link href="styles.css" rel="stylesheet">
</head>
<body>
  <div class="login-container">
    <div class="login-box">
      <h2>Redefinir senha</h2>

      <?php if (!$user && $_SERVER["REQUEST_METHOD"] !== "POST"): ?>
        <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> Link inválido ou expirado. <a href="forgot.php">Gerar novo link</a>.</div>
      <?php endif; ?>

      <?php if ($erro): ?>
        <div class="alert alert-error"><i class="fa-solid fa-triangle-exclamation"></i> <?= htmlspecialchars($erro) ?></div>
      <?php endif; ?>

      <?php if ($user): ?>
        <form action="reset.php" method="POST" autocomplete="off">
          <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
          <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Nova senha" required>
          </div>
          <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="confirm_password" placeholder="Confirmar nova senha" required>
          </div>
          <button type="submit" class="login-btn">Salvar nova senha</button>
        </form>
      <?php endif; ?>

      <div class="signup-link">
        Voltar para <a href="login.php">Login</a>
      </div>
    </div>
  </div>
</body>
</html>
