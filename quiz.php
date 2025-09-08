<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once "globals.php";
require_once "conexao.php"; // $pdo (PDO)

// ===== Parâmetros =====
$tema        = $_GET['tema']        ?? null;
$dificuldade = $_GET['dificuldade'] ?? null;
$start       = isset($_GET['start']) ? (int)$_GET['start'] : null;
$N           = isset($_GET['n']) ? (int)$_GET['n'] : 5;
$N = max(1, min($N, 20)); // 1..20

// ===== Iniciar nova sessão de quiz? =====
$needInit = empty($_SESSION['quiz'])
         || (!empty($start) && $start === 1)
         || (!empty($tema) || !empty($dificuldade));

if ($needInit) {
  $sql = "SELECT id FROM perguntas WHERE 1";
  $params = [];
  if (!empty($tema))        { $sql .= " AND tema = ?";        $params[] = $tema; }
  if (!empty($dificuldade)) { $sql .= " AND dificuldade = ?"; $params[] = $dificuldade; }
  $sql .= " ORDER BY RAND() LIMIT {$N}";

  $stmt = $pdo->prepare($sql);
  $stmt->execute($params);
  $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);

  if (!$ids) {
    echo "Nenhuma pergunta encontrada para os filtros escolhidos.";
    exit;
  }

  $_SESSION['quiz'] = [
    'tema'        => $tema ?: 'Geral',
    'dificuldade' => $dificuldade ?: 'misto',
    'ids'         => array_values($ids),
    'index'       => 0,
    'answers'     => [],      // [pergunta_id => opcao_id]
    'corrects'    => 0,
    'total'       => count($ids),   // planejadas
    'started_at'  => date('Y-m-d H:i:s'),
    'flash'       => null,
  ];
}

// ===== ABORTAR sessão (POST abort) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['abort']) && !empty($_SESSION['quiz'])) {
  // Não altera índice, não conta a pergunta atual — fecha com o que já foi respondido
  header("Location: {$BASE_URL}resultado.php?abort=1");
  exit;
}

// ===== Recebe resposta (POST) -> calcula feedback, avança =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['abort']) && !empty($_SESSION['quiz'])) {
  $q = &$_SESSION['quiz'];

  $perguntaId     = isset($_POST['pergunta_id']) ? (int)$_POST['pergunta_id'] : 0;
  $opcaoMarcadaId = isset($_POST['resposta'])    ? (int)$_POST['resposta']    : 0;

  if ($perguntaId > 0 && $opcaoMarcadaId > 0) {
    // Pega pergunta (para texto/tema/dif do feedback)
    $stmt = $pdo->prepare("SELECT pergunta, tema, dificuldade FROM perguntas WHERE id = ?");
    $stmt->execute([$perguntaId]);
    $perguntaRow = $stmt->fetch(PDO::FETCH_ASSOC);

    // Valida opção escolhida
    $stmt = $pdo->prepare("SELECT id, texto, correta FROM opcoes WHERE id = ? AND pergunta_id = ?");
    $stmt->execute([$opcaoMarcadaId, $perguntaId]);
    $opEscolhida = $stmt->fetch(PDO::FETCH_ASSOC);

    // Busca a opção correta
    $stmt = $pdo->prepare("SELECT texto FROM opcoes WHERE pergunta_id = ? AND correta = 1 LIMIT 1");
    $stmt->execute([$perguntaId]);
    $opCorreta = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($opEscolhida) {
      $q['answers'][$perguntaId] = $opcaoMarcadaId;
      $isCorrect = ((int)$opEscolhida['correta'] === 1);
      if ($isCorrect) { $q['corrects']++; }

      // Feedback para próxima tela
      $q['flash'] = [
        'ok'        => $isCorrect,
        'pergunta'  => $perguntaRow['pergunta'] ?? '',
        'tema'      => $perguntaRow['tema'] ?? '',
        'dif'       => $perguntaRow['dificuldade'] ?? '',
        'escolhida' => $opEscolhida['texto'] ?? '',
        'correta'   => $opCorreta['texto'] ?? '',
      ];
    }
  }

  // Avança
  $q['index']++;

  // Finalizou?
  if ($q['index'] >= $q['total']) {
    header("Location: {$BASE_URL}resultado.php");
    exit;
  }
}

// ===== Render: encontrar uma pergunta com opções; se não tiver, pular =====
if (empty($_SESSION['quiz'])) {
  echo "Sessão de quiz não iniciada. Volte e inicie um novo quiz.";
  exit;
}

$q = &$_SESSION['quiz'];

// Tenta achar a próxima pergunta que realmente tenha opções
$encontrou = false;
while ($q['index'] < $q['total']) {
  $currQId = $q['ids'][$q['index']];

  // Carrega pergunta
  $stmt = $pdo->prepare("SELECT id, pergunta, tema, dificuldade FROM perguntas WHERE id = ?");
  $stmt->execute([$currQId]);
  $pergunta = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$pergunta) {
    $q['index']++; // pular ID quebrado
    continue;
  }

  // Carrega opções
  $stmt = $pdo->prepare("SELECT id, texto FROM opcoes WHERE pergunta_id = ?");
  $stmt->execute([$currQId]);
  $opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

  if (!$opcoes) {
    $q['index']++;
    continue;
  }

  shuffle($opcoes);
  $encontrou = true;
  break;
}

// Se não achou nenhuma pergunta válida, finalizar
if (!$encontrou) {
  header("Location: {$BASE_URL}resultado.php");
  exit;
}

$idx   = $q['index'];
$total = $q['total'];

// Captura e limpa o flash
$flash = $q['flash'] ?? null;
$q['flash'] = null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Quiz (<?= ($idx+1) ?>/<?= $total ?>)</title>
  <link href="styles.css" rel="stylesheet">
  <style>
    .quiz-wrap{max-width:900px;margin:24px auto;padding:16px}
    .meta{color:#a9b3bd;margin-bottom:8px;display:flex;gap:12px;align-items:center;flex-wrap:wrap}
    .card{background:#0b0f14aa;border:1px solid #1e2a33;border-radius:10px;padding:30px; margin-top: 20px}
    label.opt{display:block;margin:8px 0;padding:10px;border:1px solid #22303a;border-radius:6px;cursor:pointer}
    .actions{margin-top:16px;display:flex;gap:10px;flex-wrap:wrap}
    .btn{padding:10px 14px;border-radius:6px;text-decoration:none;font-weight:700;cursor:pointer}
    .btn-primary{background:var(--primary-cyan,#00e5ff);color:#001016;border:0; padding: 10px 30px}
    .btn-danger{background:#e63946;color:#fff;border:0; margin-top: 20px}
    .btn-danger:hover{background: #da5d5dff;color:#fff;border:0; margin-top: 20px}
    .flash{margin-bottom:16px;padding:12px;border-radius:8px}
    .flash.ok{background:#14301a;border:1px solid #1f4d2a;color:#9dffb0}
    .flash.bad{background:#3a1414;border:1px solid #6b1f1f;color:#ffb3b3}
    .flash small{display:block;color:#bcc7d1;margin-top:6px}
    <style>
  /* altura do header */
  :root { --nav-h: 62px; }

  /* empurra o conteúdo para baixo do header fixo */
  body { margin-top:100px !important; }

  /* garante que o header está acima e com altura */
  nav { position: fixed; top: 0; left: 0; right: 0; z-index: 1000; }
  .nav-container { height: var(--nav-h); display: flex; align-items: center; }

  /* efeitos de fundo não atrapalham clique/empilhamento */
  .cyber-bg, .particles, .data-streams, .orb, .grid-overlay, .scanlines, .noise-overlay {
    position: fixed; z-index: -1; pointer-events: none;
  }
  </style>
</head>
<body>
  <?php if (file_exists('header.php')) { require 'header.php'; } ?>

  <div class="quiz-wrap">
    <?php if ($flash): ?>
      <div class="flash <?= $flash['ok'] ? 'ok' : 'bad' ?>">
        <strong><?= $flash['ok'] ? 'Você acertou! ✅' : 'Você errou. ❌' ?></strong>
        <?php if (!$flash['ok']): ?>
          <small>Resposta correta: <strong><?= htmlspecialchars($flash['correta']) ?></strong></small>
          <small>Sua resposta: <strong><?= htmlspecialchars($flash['escolhida']) ?></strong></small>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <div class="meta">
      <strong>Pergunta <?= ($idx+1) ?> de <?= $total ?></strong>
      <span>• Tema: <em><?= htmlspecialchars($pergunta['tema']) ?></em></span>
      <span>• Dificuldade: <em><?= htmlspecialchars($pergunta['dificuldade']) ?></em></span>
    </div>

    <div class="card">
      <h2><?= htmlspecialchars($pergunta['pergunta']) ?></h2>

      <form action="quiz.php" method="POST">
        <input type="hidden" name="pergunta_id" value="<?= (int)$pergunta['id'] ?>">
        <?php foreach ($opcoes as $op): ?>
          <label class="opt">
            <input type="radio" name="resposta" value="<?= (int)$op['id'] ?>" required style="margin-right:8px">
            <?= htmlspecialchars($op['texto']) ?>
          </label>
        <?php endforeach; ?>

        <div class="actions">
          <button type="submit" class="btn btn-primary">
            <?= ($idx+1 < $total) ? 'Responder e continuar' : 'Responder e finalizar' ?>
          </button>
        </div>
      </form>
      <!-- Botão ABORTAR -->
      <form action="quiz.php" method="POST" onsubmit="return confirm('Tem certeza que deseja terminar agora? As perguntas não respondidas serão ignoradas.');" style="margin-left:auto">
        <input type="hidden" name="abort" value="1">
        <button type="submit" class="btn btn-danger">Abortar / Terminar</button>
      </form>
    </div>
    </div>
  </div>
</body>
</html>
