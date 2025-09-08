<?php
include("conexao.php");

$pergunta_id = $_POST['pergunta_id'];
$resposta_dada = $_POST['resposta'];
$usuario_id = 1; // ou puxe do login futuramente

// Buscar resposta correta
$stmt = $pdo->prepare("SELECT texto FROM opcoes WHERE pergunta_id = ? AND correta = 1");
$stmt->execute([$pergunta_id]);
$resposta_correta = $stmt->fetchColumn();

$correta = ($resposta_dada === $resposta_correta) ? 1 : 0;

// Inserir no histórico
$stmt = $pdo->prepare("INSERT INTO respostas_usuario (usuario_id, pergunta_id, resposta_dada, resposta_correta, correta)
                       VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$usuario_id, $pergunta_id, $resposta_dada, $resposta_correta, $correta]);

echo $correta ? "<p>✅ Resposta correta!</p>" : "<p>❌ Resposta incorreta.</p>";
echo "<p><strong>Resposta certa:</strong> $resposta_correta</p>";
echo '<a href="quiz.php">Responder outra</a>';
?>
