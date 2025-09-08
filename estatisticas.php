<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once "db.php";      // $conn (PDO)
require_once "globals.php"; // $BASE_URL

// exige login
if (empty($_SESSION['user']['id'])) {
  header("Location: {$BASE_URL}login.php?redir=estatisticas.php");
  exit;
}
$userId = (int)$_SESSION['user']['id'];

/* ======================
   Consultas (KPIs, temas, difs, recentes)
   ====================== */

// KPIs gerais
$stmt = $conn->prepare("
  SELECT
    COUNT(*)                            AS tentativas,
    COALESCE(SUM(total_perguntas),0)    AS perguntas,
    COALESCE(SUM(corretas),0)           AS corretas,
    CASE WHEN COALESCE(SUM(total_perguntas),0) > 0
      THEN ROUND(SUM(corretas)/SUM(total_perguntas)*100,1)
      ELSE 0 END                        AS acuracia
  FROM quiz_results
  WHERE user_id = :uid
");
$stmt->execute([':uid' => $userId]);
$kpi = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['tentativas'=>0,'perguntas'=>0,'corretas'=>0,'acuracia'=>0];

// Por tema
$stmt = $conn->prepare("
  SELECT tema,
         COUNT(*)                         AS tentativas,
         COALESCE(SUM(total_perguntas),0) AS perguntas,
         COALESCE(SUM(corretas),0)        AS corretas,
         CASE WHEN COALESCE(SUM(total_perguntas),0)>0
           THEN ROUND(SUM(corretas)/SUM(total_perguntas)*100,1)
           ELSE 0 END                     AS acuracia
  FROM quiz_results
  WHERE user_id = :uid
  GROUP BY tema
  ORDER BY acuracia DESC, perguntas DESC
");
$stmt->execute([':uid' => $userId]);
$porTema = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

// Por dificuldade
$stmt = $conn->prepare("
  SELECT dificuldade,
         COUNT(*)                         AS tentativas,
         COALESCE(SUM(total_perguntas),0) AS perguntas,
         COALESCE(SUM(corretas),0)        AS corretas,
         CASE WHEN COALESCE(SUM(total_perguntas),0)>0
           THEN ROUND(SUM(corretas)/SUM(total_perguntas)*100,1)
           ELSE 0 END                     AS acuracia
  FROM quiz_results
  WHERE user_id = :uid
  GROUP BY dificuldade
  ORDER BY FIELD(dificuldade,'facil','medio','dificil')
");
$stmt->execute([':uid' => $userId]);
$porDif = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

// Últimas sessões
$stmt = $conn->prepare("
  SELECT tema, dificuldade, total_perguntas, corretas, created_at
  FROM quiz_results
  WHERE user_id = :uid
  ORDER BY created_at DESC
  LIMIT 10
");
$stmt->execute([':uid' => $userId]);
$recentes = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

/* ======================
   Dados para os gráficos
   ====================== */
function labelDif($d){ return $d==='facil'?'Fácil':($d==='medio'?'Médio':($d==='dificil'?'Difícil':$d)); }

$temaLabels = [];
$temaAcc    = [];
foreach ($porTema as $r) {
  $temaLabels[] = (string)$r['tema'];
  $temaAcc[]    = (float)$r['acuracia'];
}

$difLabels = [];
$difAcc    = [];
foreach ($porDif as $r) {
  $difLabels[] = labelDif($r['dificuldade']);
  $difAcc[]    = (float)$r['acuracia'];
}

// Melhores/Piores temas (para mensagens rápidas)
$melhorTema = count($porTema) ? $porTema[0]['tema'] : null;
$piorTema   = count($porTema) ? $porTema[array_key_last($porTema)]['tema'] : null;

// formatações
$tent = (int)($kpi['tentativas'] ?? 0);
$perg = (int)($kpi['perguntas']  ?? 0);
$corr = (int)($kpi['corretas']   ?? 0);
$acc  = (float)($kpi['acuracia'] ?? 0);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Minhas Estatísticas</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="styles.css" rel="stylesheet">

  <!-- Chart.js (CDN) -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root{
      --primary-cyan:#00E5FF;
      --neon-pink:#FF2BD6;
      --neon-green:#7CFFA5;
      --bg-900:#05070b;
      --bg-800:#0A1016;
      --ink-100:#E6F0F7;
      --ink-300:#9fb0be;
      --card-b:#1e2a33;
    }
    body{ background: var(--bg-900); color: var(--ink-100); }

    .page-wrap{ max-width: 1100px; margin: 24px auto; padding: 0 16px; }

    .title{
      display:flex; align-items:baseline; gap:12px; margin: 12px 0 16px;
      filter: drop-shadow(0 0 10px rgba(0,229,255,.35));
    }
    .title h1{ margin:0; font-size: clamp(26px, 4.5vw, 34px); letter-spacing:.06em; }
    .title .hint{ color: var(--ink-300); font-size: 14px; }

    .kpis{
      display:grid; grid-template-columns: repeat(4,1fr); gap:12px; margin-bottom: 18px;
    }
    @media (max-width: 900px){ .kpis{ grid-template-columns: repeat(2,1fr); } }
    @media (max-width: 520px){ .kpis{ grid-template-columns: 1fr; } }

    .card{
      background: #0b0f14aa;
      border:1px solid var(--card-b);
      border-radius: 14px;
      padding: 16px;
      box-shadow: 0 6px 26px rgba(0,0,0,.45);
    }
    .kpi-num{ font-size: 28px; font-weight: 800; }
    .kpi-label{ color: var(--ink-300); margin-top: 4px; }

    /* gauge de acurácia */
    .gauge{
      --p: 0; /* 0..100 */
      width: 110px; aspect-ratio: 1/1; border-radius: 50%;
      background:
        conic-gradient(var(--primary-cyan) calc(var(--p)*1%), rgba(255,255,255,.08) 0);
      display:grid; place-items:center; margin-left:auto;
      border:1px solid rgba(255,255,255,.08);
      box-shadow: 0 0 16px rgba(0,229,255,.25) inset;
    }
    .gauge > span{ font-weight:800; }

    .grid{
      display:grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 6px;
    }
    @media (max-width: 1000px){ .grid{ grid-template-columns: 1fr; } }

    .card h2{
      margin: 0 0 10px; font-size: 18px; letter-spacing:.08em; text-transform: uppercase; color: #a9f1ff;
    }

    table{
      width:100%; border-collapse: collapse; font-size: 14px;
    }
    th, td{
      border-bottom:1px solid #23313d; padding:10px; text-align:left;
    }
    th{ color:#a9f1ff; font-weight:700; }
    .ok{ color: var(--neon-green); }
    .muted{ color: var(--ink-300); }

    .chip{
      display:inline-block; padding: 3px 8px; border-radius: 999px; border:1px solid rgba(255,255,255,.18);
      font-size:12px; color: var(--ink-100);
      background: linear-gradient(180deg, rgba(255,255,255,.05), rgba(255,255,255,.02));
    }
    .hl{ color: var(--primary-cyan); font-weight: 700; }

    .actions{
      margin-top: 12px; display:flex; gap:10px; flex-wrap: wrap;
    }
    .btn{
      padding: 10px 14px; border-radius: 10px; border:1px solid rgba(0,229,255,.5);
      background: linear-gradient(90deg, rgba(0,229,255,.9), rgba(30, 255, 0, 0.85));
      color:#031016; font-weight: 800; letter-spacing:.03em; text-decoration:none;
      box-shadow: 0 0 14px rgba(0,229,255,.6), 0 0 24px rgba(0, 255, 26, 0.3);
    }
    .btn-ghost{
      padding: 10px 14px; border-radius: 10px; border:1px solid rgba(255,255,255,.18);
      color: var(--ink-100); text-decoration:none;
      background: linear-gradient(180deg, rgba(255,255,255,.06), rgba(255,255,255,.02));
    }
  </style>
</head>
<body>
  <?php require_once "header.php"; ?>

  <div class="page-wrap">
    <div class="title">
      <h1>Minhas Estatísticas</h1>
      <span class="hint"><?= $tent ? "Painel com suas sessões registradas." : "Você ainda não tem resultados salvos." ?></span>
    </div>

    <!-- KPIs -->
    <div class="kpis">
      <div class="card">
        <div class="kpi-num"><?= number_format($tent, 0, ',', '.') ?></div>
        <div class="kpi-label">Tentativas</div>
      </div>
      <div class="card">
        <div class="kpi-num"><?= number_format($perg, 0, ',', '.') ?></div>
        <div class="kpi-label">Perguntas respondidas</div>
      </div>
      <div class="card">
        <div class="kpi-num"><?= number_format($corr, 0, ',', '.') ?></div>
        <div class="kpi-label">Corretas</div>
      </div>
      <div class="card" style="display:flex; align-items:center; gap:12px;">
        <div>
          <div class="kpi-num"><?= number_format($acc, 1, ',', '.') ?>%</div>
          <div class="kpi-label">Acurácia geral</div>
          <?php if ($melhorTema): ?>
            <div class="muted" style="margin-top:6px;">Melhor tema: <span class="hl"><?= htmlspecialchars($melhorTema) ?></span></div>
          <?php endif; ?>
        </div>
        <div class="gauge" style="--p:<?= max(0,min(100,$acc)) ?>;">
          <span><?= number_format($acc, 0, ',', '.') ?>%</span>
        </div>
      </div>
    </div>

    <!-- Gráficos + Tabelas -->
    <div class="grid">
      <div class="card">
        <h2>Desempenho por Tema</h2>
        <?php if ($porTema): ?>
          <div style="margin-bottom:10px" class="muted">Acurácia por tema (em %). <?= $piorTema ? "Precisa treinar mais em <span class='hl'>".htmlspecialchars($piorTema)."</span>?" : "" ?></div>
          <canvas id="chartTema" height="200"></canvas>
          <div class="actions">
  <a class="btn-ghost" href="<?= $BASE_URL ?>index.php#quizz">Escolher tema e dificuldade</a>
</div>

          <div style="margin-top:12px; overflow:auto;">
            <table>
              <thead><tr><th>Tema</th><th>Tentativas</th><th>Perguntas</th><th>Corretas</th><th>Acurácia</th></tr></thead>
              <tbody>
                <?php foreach ($porTema as $r): ?>
                  <tr>
                    <td><?= htmlspecialchars($r['tema']) ?></td>
                    <td><?= (int)$r['tentativas'] ?></td>
                    <td><?= (int)$r['perguntas'] ?></td>
                    <td><?= (int)$r['corretas'] ?></td>
                    <td><?= number_format((float)$r['acuracia'],1,',','.') ?>%</td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="muted">Sem dados por tema ainda. Faça um quiz para ver aqui.</p>
        <?php endif; ?>
      </div>

      <div class="card">
        <h2>Desempenho por Dificuldade</h2>
        <?php if ($porDif): ?>
          <div class="muted" style="margin-bottom:10px">Acurácia por dificuldade (em %).</div>
          <canvas id="chartDif" height="200"></canvas>
          <div style="margin-top:12px; overflow:auto;">
            <table>
              <thead><tr><th>Dificuldade</th><th>Tentativas</th><th>Perguntas</th><th>Corretas</th><th>Acurácia</th></tr></thead>
              <tbody>
                <?php foreach ($porDif as $r): ?>
                  <tr>
                    <td><?= htmlspecialchars(labelDif($r['dificuldade'])) ?></td>
                    <td><?= (int)$r['tentativas'] ?></td>
                    <td><?= (int)$r['perguntas'] ?></td>
                    <td><?= (int)$r['corretas'] ?></td>
                    <td><?= number_format((float)$r['acuracia'],1,',','.') ?>%</td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <p class="muted">Sem dados por dificuldade ainda.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Últimos resultados -->
    <div class="card" style="margin-top:12px;">
      <h2>Últimas sessões</h2>
      <?php if ($recentes): ?>
        <div style="overflow:auto;">
          <table>
            <thead>
              <tr><th>Data</th><th>Tema</th><th>Dificuldade</th><th>Perguntas</th><th>Corretas</th><th>Acurácia</th></tr>
            </thead>
            <tbody>
              <?php foreach ($recentes as $r):
                $tp = (int)$r['total_perguntas'];
                $ok = (int)$r['corretas'];
                $a  = $tp>0 ? round(($ok/$tp)*100,1) : 0;
              ?>
                <tr>
                  <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($r['created_at']))) ?></td>
                  <td><?= htmlspecialchars($r['tema']) ?></td>
                  <td><?= htmlspecialchars(labelDif($r['dificuldade'])) ?></td>
                  <td><?= $tp ?></td>
                  <td><?= $ok ?></td>
                  <td><?= number_format($a,1,',','.') ?>%</td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="muted">Ainda não há sessões salvas para mostrar aqui.</p>
      <?php endif; ?>
      <div class="actions">
  <a class="btn" href="<?= $BASE_URL ?>index.php#quizz">Escolher tema e dificuldade</a>
  <a class="btn-ghost" href="<?= $BASE_URL ?>quiz.php?start=1">Surpreenda-me (aleatório)</a>
  <a class="btn-ghost" href="<?= $BASE_URL ?>">Voltar para a Home</a>
</div>

    </div>
  </div>

  <script>
    // Dados do PHP -> JS
    const temaLabels = <?= json_encode($temaLabels, JSON_UNESCAPED_UNICODE) ?>;
    const temaAcc    = <?= json_encode($temaAcc,    JSON_UNESCAPED_UNICODE) ?>;
    const difLabels  = <?= json_encode($difLabels,  JSON_UNESCAPED_UNICODE) ?>;
    const difAcc     = <?= json_encode($difAcc,     JSON_UNESCAPED_UNICODE) ?>;

    // Gráfico por Tema (barras)
    if (temaLabels.length){
      new Chart(document.getElementById('chartTema'), {
        type: 'bar',
        data: {
          labels: temaLabels,
          datasets: [{
            label: 'Acurácia (%)',
            data: temaAcc
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: false },
            tooltip: { mode: 'index', intersect: false }
          },
          scales: {
            y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } }
          }
        }
      });
    }

    // Gráfico por Dificuldade (rosca)
    if (difLabels.length){
      new Chart(document.getElementById('chartDif'), {
        type: 'doughnut',
        data: {
          labels: difLabels,
          datasets: [{
            label: 'Acurácia (%)',
            data: difAcc
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { position: 'bottom' },
            tooltip: { callbacks: { label: ctx => `${ctx.label}: ${ctx.parsed}%` } }
          },
          cutout: '55%'
        }
      });
    }
  </script>
</body>
</html>
