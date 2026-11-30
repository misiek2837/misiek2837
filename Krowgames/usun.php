<?php
session_start();
require_once __DIR__ . '/polaczenie.php';
require_once __DIR__ . '/funkcje.php';
if ($_SERVER['REQUEST_METHOD']!=='POST' || !hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')) { header('Location: index.php'); exit; }
$id=filter_input(INPUT_POST,'id',FILTER_VALIDATE_INT);
if ($id) {
    $q=$pdo->prepare('SELECT zdjecie FROM gry WHERE id=:id'); $q->execute(['id'=>$id]); $zdjecie=$q->fetchColumn();
    $del=$pdo->prepare('DELETE FROM gry WHERE id=:id'); $del->execute(['id'=>$id]);
    if ($zdjecie) usunZdjecie((string)$zdjecie);
}
header('Location: index.php?status=usunieto'); exit;
