<?php
include("conexao.php");

$pergunta = $_POST['pergunta'];
$tema = $_POST['tema'];
$dificuldade = $_POST['dificuldade'];
$correta = $_POST['correta'];

$opcoes = [
    $_POST['opcao1'],
    $_POST['opcao2'],
    $_POST['opcao3'],
    $_POST['opcao4'],
];

try {
    $pdo->beginTransaction();

    // Inserir pergunta
    $stmt = $pdo->prepare("INSERT INTO perguntas (pergunta, tema, dificuldade) VALUES (?, ?, ?)");
    $stmt->execute([$pergunta, $tema, $dificuldade]);
    $pergunta_id = $pdo->lastInsertId();

    // Inserir opções
    foreach ($opcoes as $index => $texto) {
        $stmt = $pdo->prepare("INSERT INTO opcoes (pergunta_id, texto, correta) VALUES (?, ?, ?)");
        $stmt->execute([
            $pergunta_id,
            $texto,
            ($correta == $index + 1) ? 1 : 0
        ]);
    }

    $pdo->commit();
    echo "Pergunta e opções cadastradas com sucesso!";
} catch (Exception $e) {
    $pdo->rollBack();
    echo "Erro ao salvar: " . $e->getMessage();
}
?>
