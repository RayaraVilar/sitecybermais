<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once "globals.php";
require_once "conexao.php"; // $pdo

// ===== valida sessão do quiz =====
if (empty($_SESSION['quiz'])) {
  // se não houver sessão, volta pro quiz
  header("Location: {$BASE_URL}quiz.php");
  exit;
}

$q            = $_SESSION['quiz'];
$ids          = $q['ids'] ?? [];
$answersMap   = $q['answers'] ?? []; // [pergunta_id => opcao_id]
$corrects     = (int)($q['corrects'] ?? 0);
$respondidas  = count($answersMap);  // apenas as que o usuário marcou
$totalPlan    = (int)($q['total'] ?? 0);
$temaSess     = $q['tema'] ?? 'Geral';
$difSess      = $q['dificuldade'] ?? 'misto';
$aborted      = isset($_GET['abort']); // veio de "Abortar / Terminar"

// normalizações (ENUM e labels)
$temaParaSalvar = $temaSess ?: 'Geral';
$difParaSalvar  = in_array($difSess, ['facil','medio','dificil'], true) ? $difSess : 'medio';

$totalParaMostrar = $respondidas; // KPI principal
$acuracia = $respondidas > 0 ? round(($corrects / $respondidas) * 100, 1) : 0.0;

// ===== salva no banco (se logado e se respondeu ao menos 1) =====
$salvou = false;
if (!empty($_SESSION['user']['id']) && $respondidas > 0) {
  try {
    $stmt = $pdo->prepare("
      INSERT INTO quiz_results (user_id, tema, dificuldade, total_perguntas, corretas)
      VALUES (:uid, :tema, :dif, :tot, :ok)
    ");
    $stmt->execute([
      ':uid'  => (int)$_SESSION['user']['id'],
      ':tema' => $temaParaSalvar,
      ':dif'  => $difParaSalvar,
      ':tot'  => $respondidas,
      ':ok'   => $corrects
    ]);
    $salvou = true;
  } catch (PDOException $e) {
    // você pode logar $e->getMessage() se quiser
    $salvou = false;
  }
}

// ===== monta detalhamento (pergunta, sua resposta, correta) =====
$detalhes = [];
if (!empty($ids)) {
  // vamos iterar somente sobre as perguntas que foram respondidas (estão em $answersMap)
  foreach ($answersMap as $qid => $chosenId) {
    $qid = (int)$qid;
    // pergunta
    $stmt = $pdo->prepare("SELECT pergunta, tema, dificuldade FROM perguntas WHERE id = ?");
    $stmt->execute([$qid]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);

    // opções (para descobrir texto da escolhida e da correta)
    $stmt = $pdo->prepare("SELECT id, texto, correta FROM opcoes WHERE pergunta_id = ?");
    $stmt->execute([$qid]);
    $ops = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $escolhidaTxt = '—';
    $corretaTxt   = '—';
    $acertou      = false;

    foreach ($ops as $op) {
      if ((int)$op['id'] === (int)$chosenId) {
        $escolhidaTxt = $op['texto'];
        $acertou = ((int)$op['correta'] === 1);
      }
      if ((int)$op['correta'] === 1) {
        $corretaTxt = $op['texto'];
      }
    }

    $detalhes[] = [
      'pergunta'  => $p['pergunta'] ?? '—',
      'tema'      => $p['tema'] ?? '-',
      'dif'       => $p['dificuldade'] ?? '-',
      'escolhida' => $escolhidaTxt,
      'correta'   => $corretaTxt,
      'ok'        => $acertou
    ];
  }
}

// ===== limpa a sessão do quiz (mantém login) =====
unset($_SESSION['quiz']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Resultado do Quiz</title>
  <link href="styles.css" rel="stylesheet">
  <style>
    .wrap{max-width:1000px;margin:24px auto;padding:16px}
    .kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
    .card{background:#0b0f14aa;border:1px solid #1e2a33;border-radius:10px;padding:16px}
    .num{font-size:1.6rem;color:#fff;font-weight:700}
    .lbl{color:#a9b3bd}
    .ok{color:#9dffb0}
    .bad{color:#ffb3b3}
    .muted{color:#9fb0be}
    table{width:100%;border-collapse:collapse;margin-top:16px}
    th,td{border-bottom:1px solid #23313d;padding:10px;color:#e6f0f7;text-align:left}
    .actions{margin-top:16px;display:flex;gap:10px;flex-wrap:wrap}
    .btn{padding:10px 14px;border-radius:6px;text-decoration:none;font-weight:700}
    .btn-primary{background:var(--primary-cyan,#00e5ff);color:#001016;border:0}
    .btn-secondary{background:#15222e;color:#a9f1ff;border:1px solid #25405a}
    .btn-success{background:#14301a;color:#9dffb0;border:1px solid #1f4d2a}
  </style>
</head>
<body>
  <?php if (file_exists('header.php')) { require 'header.php'; } ?>

  <div class="wrap">
    <h1 style="color:#fff;margin-bottom:6px; margin-top:100px">Resultado do Quiz</h1>
    <p class="muted" style="margin-top:0">
      <?= $aborted ? 'Sessão finalizada por você.' : 'Sessão concluída.' ?>
      <?= !empty($_SESSION['user']['id'])
            ? ($salvou ? ' • Resultado salvo no seu histórico. 📊' : ' • Não foi possível salvar agora.')
            : ' • Entre na sua conta para salvar seu desempenho.' ?>
    </p>

    <div class="kpis">
      <div class="card"><div class="num"><?= $totalParaMostrar ?></div><div class="lbl">Perguntas respondidas</div></div>
      <div class="card"><div class="num"><?= $corrects ?></div><div class="lbl">Corretas</div></div>
      <div class="card"><div class="num"><?= number_format($acuracia, 1, ',', '.') ?>%</div><div class="lbl">Acurácia</div></div>
      <div class="card"><div class="num"><?= htmlspecialchars($temaParaSalvar) ?></div><div class="lbl">Tema</div></div>
    </div>

    <p class="muted" style="margin-top:10px">
      Planejadas: <?= (int)$totalPlan ?> • Respondidas: <?= (int)$totalParaMostrar ?>
      <?php if ($difSess): ?> • Dificuldade: <?= htmlspecialchars($difSess) ?><?php endif; ?>
    </p>

    <div class="card" style="margin-top:16px">
      <h2 style="margin:0 0 8px;color:#a9f1ff">Detalhamento</h2>
      <table>
        <thead>
          <tr><th>Pergunta</th><th>Tema</th><th>Dif.</th><th>Sua resposta</th><th>Correta</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php if (!empty($detalhes)): ?>
            <?php foreach ($detalhes as $d): ?>
              <tr>
                <td><?= htmlspecialchars($d['pergunta']) ?></td>
                <td><?= htmlspecialchars($d['tema']) ?></td>
                <td><?= htmlspecialchars($d['dif']) ?></td>
                <td><?= htmlspecialchars($d['escolhida']) ?></td>
                <td><?= htmlspecialchars($d['correta']) ?></td>
                <td><?= $d['ok'] ? '<span class="ok">Acertou</span>' : '<span class="bad">Errou</span>' ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="6">Você não respondeu nenhuma pergunta nesta sessão.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>

      <div class="actions">
        <a class="btn btn-primary" href="<?= $BASE_URL ?>quiz.php?tema=<?= urlencode($temaSess==='Geral'?'':$temaSess) ?>&dificuldade=<?= urlencode(in_array($difSess,['facil','medio','dificil'])?$difSess:'') ?>&n=<?= max(1,(int)$totalPlan) ?>&start=1">Refazer com os mesmos filtros</a>
        <a class="btn btn-secondary" href="<?= $BASE_URL ?>quiz.php?start=1">Novo quiz aleatório</a>
        <a class="btn btn-success" href="<?= $BASE_URL ?>estatisticas.php">Ver minhas estatísticas</a>
      </div>
    </div>
  </div>
</body>
</html>
