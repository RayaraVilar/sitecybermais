<?php
// db.php
$db_name = "ransoware_site";
$db_host = "localhost";
$db_user = "root";
$db_pass = "";

try {
  $conn = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8", $db_user, $db_pass);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
  die("Erro na conexão: " . $e->getMessage());
}
