<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: '127.0.0.1';
$usuario = getenv('MYSQLUSER') ?: getenv('DB_USER') ?: 'root';
$senha = getenv('MYSQLPASSWORD') ?: getenv('DB_PASSWORD') ?: '';
$banco = getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: 'loja_masculina';
$porta = (int)(getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: 3306);

$conn = new mysqli($host, $usuario, $senha, $banco, $porta);

if ($conn->connect_error) {
    http_response_code(500);
    die('Não foi possível conectar ao banco de dados. Confira as configurações do MySQL.');
}

$conn->set_charset('utf8mb4');
