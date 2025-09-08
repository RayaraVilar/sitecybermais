<?php
$host = 'localhost';
$db   = 'ransoware_site';
$user = 'root';
$pass = ''; // ou 'senha' se você colocou

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    // Ativa modo de erro como exceção
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>
