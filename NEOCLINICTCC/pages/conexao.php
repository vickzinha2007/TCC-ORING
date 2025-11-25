<?php
$host = 'localhost';
$dbname = 'neoclinica'; // nome do banco
$user = 'root';
$pass = ''; // senha do MySQL (deixe vazio no XAMPP)

// DSN - usando porta padrão 3306
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // mostra erros
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // returns arrays associativos
        PDO::ATTR_EMULATE_PREPARES => false // melhora segurança
    ]);
} catch (PDOException $e) {
    exit("❌ Erro ao conectar ao banco: " . $e->getMessage());
}
?>
