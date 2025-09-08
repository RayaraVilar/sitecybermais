<?php
include("conexao.php");

$stmt = $pdo->query("SELECT COUNT(*) as total, correta FROM respostas_usuario GROUP BY correta");
$dados = $stmt->fetchAll(PDO::FETCH_ASSOC);

$acertos = 0;
$erros = 0;

foreach ($dados as $linha) {
    if ($linha['correta'] == 1) {
        $acertos = $linha['total'];
    } else {
        $erros = $linha['total'];
    }
}
?>

<canvas id="graficoDesempenho" width="400" height="200"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('graficoDesempenho').getContext('2d');
const grafico = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Acertos', 'Erros'],
        datasets: [{
            label: 'Desempenho',
            data: [<?= $acertos ?>, <?= $erros ?>],
            backgroundColor: ['#4CAF50', '#F44336']
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
