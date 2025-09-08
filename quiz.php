<?php
include("conexao.php");

$tema = $_GET['tema'] ?? null;
$dificuldade = $_GET['dificuldade'] ?? null;

$sql = "SELECT * FROM perguntas WHERE 1";
$params = [];

if ($tema) {
    $sql .= " AND tema = ?";
    $params[] = $tema;
}
if ($dificuldade) {
    $sql .= " AND dificuldade = ?";
    $params[] = $dificuldade;
}

$sql .= " ORDER BY RAND() LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$pergunta = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pergunta) {
    echo "Nenhuma pergunta encontrada.";
    exit;
}

// Buscando opções:
$stmt = $pdo->prepare("SELECT * FROM opcoes WHERE pergunta_id = ?");
$stmt->execute([$pergunta['id']]);
$opcoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quiz</title>
</head>
<body>
    <h2><?= htmlspecialchars($pergunta['pergunta']) ?></h2>
    <form action="resultado.php" method="POST">
        <input type="hidden" name="pergunta_id" value="<?= $pergunta['id'] ?>">
        <?php foreach ($opcoes as $opcao): ?>
            <label>
                <input type="radio" name="resposta" value="<?= htmlspecialchars($opcao['texto']) ?>" required>
                <?= htmlspecialchars($opcao['texto']) ?>
            </label><br>
        <?php endforeach; ?>
        <button type="submit">Responder</button>
    </form>
</body>
</html>