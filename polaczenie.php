<?php
declare(strict_types=1);

$host = 'db.fr-roub1.bengt.wasmernet.com';
$port = '20184';
$db   = 'bazadatabase';
$user = 'user_92b2c2b3';
$pass = 'pw_d05N37ZOOgIUnQwVoBEVtN1qG3SEHIXO';
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};port={$port};dbname={$db};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('Nie udało się połączyć z bazą danych. Sprawdź konfigurację połączenia.');
}
