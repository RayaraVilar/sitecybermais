<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once "db.php";
require_once "globals.php";

if (empty($_SESSION['user']['id'])) {
  header("Location: {$BASE_URL}login.php?redir=estatisticas.php");
  exit;
}

$userId = (int)$_SESSION['user']['id'];

// KPIs gerais
$stmt = $conn->prepare("
  SELECT
    COUNT(*) AS tentativas,
    SUM(total_perguntas) AS perguntas,
    SUM(corretas) AS corretas,
    CASE WHEN SUM(total_perguntas) > 0
      THEN ROUND(SUM(corretas)/SUM(total_perguntas)*100,1)
      ELSE 0 END AS acuracia
  FROM quiz_results
  WHERE user_id = :uid
");
$stmt->execute([':uid' => $userId]);
$kpi = $stmt->fetch(PDO::FETCH_ASSOC);

// Por tema
$stmt = $conn->prepare("
  SELECT tema,
         COUNT(*) AS tentativas,
         SUM(total_perguntas) AS perguntas,
         SUM(corretas) AS corretas,
         ROUND(SUM(corretas)/SUM(total_perguntas)*100,1) AS acuracia
  FROM quiz_results
  WHERE user_id = :uid
  GROUP BY tema
  ORDER BY acuracia DESC
");
$stmt->execute([':uid' => $userId]);
$porTema = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Por dificuldade
$stmt = $conn->prepare("
  SELECT dificuldade,
         COUNT(*) AS tentativas,
         SUM(total_perguntas) AS perguntas,
         SUM(corretas) AS corretas,
         ROUND(SUM(corretas)/SUM(total_perguntas)*100,1) AS acuracia
  FROM quiz_results
  WHERE user_id = :uid
  GROUP BY dificuldade
");
$stmt->execute([':uid' => $userId]);
$porDif = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Minhas Estatísticas</title>
  <link href="styles.css" rel="stylesheet">
</head>
<body>
  <?php require_once "header.php"; ?>

  <div class="stats">
    <h1>Estatísticas do Usuário</h1>
    <p><b>Tentativas:</b> <?= $kpi['tentativas'] ?? 0 ?></p>
    <p><b>Perguntas respondidas:</b> <?= $kpi['perguntas'] ?? 0 ?></p>
    <p><b>Corretas:</b> <?= $kpi['corretas'] ?? 0 ?></p>
    <p><b>Acurácia:</b> <?= $kpi['acuracia'] ?? 0 ?>%</p>

    <h2>Por Tema</h2>
    <table>
      <tr><th>Tema</th><th>Tentativas</th><th>Perguntas</th><th>Corretas</th><th>Acurácia</th></tr>
      <?php foreach ($porTema as $linha): ?>
        <tr>
          <td><?= htmlspecialchars($linha['tema']) ?></td>
          <td><?= $linha['tentativas'] ?></td>
          <td><?= $linha['perguntas'] ?></td>
          <td><?= $linha['corretas'] ?></td>
          <td><?= $linha['acuracia'] ?>%</td>
        </tr>
      <?php endforeach; ?>
    </table>

    <h2>Por Dificuldade</h2>
    <table>
      <tr><th>Dificuldade</th><th>Tentativas</th><th>Perguntas</th><th>Corretas</th><th>Acurácia</th></tr>
      <?php foreach ($porDif as $linha): ?>
        <tr>
          <td><?= htmlspecialchars($linha['dificuldade']) ?></td>
          <td><?= $linha['tentativas'] ?></td>
          <td><?= $linha['perguntas'] ?></td>
          <td><?= $linha['corretas'] ?></td>
          <td><?= $linha['acuracia'] ?>%</td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>
