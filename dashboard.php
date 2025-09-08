<?php
// dashboard.php
session_start();
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link href="styles.css" rel="stylesheet">
</head>
<body>
  <div class="dashboard">
    <h1>Bem-vinda, <?= htmlspecialchars($_SESSION["email"]) ?>!</h1>
    <p>Você está logada. \o/</p>
    <a class="logout-link" href="logout.php">Sair</a>
  </div>
</body>
</html>
