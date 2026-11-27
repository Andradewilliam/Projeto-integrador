<?php
// Configuração padrão para XAMPP. Ajuste usuário/senha conforme seu MySQL.
$host = "localhost";
$dbname = "roboteen";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    exit("Não foi possível conectar ao banco de dados. Verifique o banco 'roboteen' e as configurações em config/database.php.");
}
