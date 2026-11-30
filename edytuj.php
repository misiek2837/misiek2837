<?php
session_start();
require_once __DIR__ . '/polaczenie.php';
require_once __DIR__ . '/funkcje.php';
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header('Location: index.php'); exit; }
$stmt = $pdo->prepare('SELECT * FROM gry WHERE id=:id'); $stmt->execute(['id'=>$id]); $gra = $stmt->fetch();
if (!$gra) { header('Location: index.php'); exit; }
$blad = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dane=[]; foreach (['tytul','gatunek','platforma','rok','ocena','opis'] as $pole) $dane[$pole]=trim($_POST[$pole]??'');
    try {
        if (!hash_equals($_SESSION['csrf'], $_POST['csrf']??'')) throw new RuntimeException('Nieprawidłowy token formularza.');
        if ($dane['tytul']==='' || $dane['platforma']==='' || $dane['rok']==='' || $dane['ocena']==='') throw new RuntimeException('Wypełnij wszystkie wymagane pola.');
        if (!ctype_digit($dane['rok']) || (int)$dane['rok']<1950 || (int)$dane['rok']>(int)date('Y')+5) throw new RuntimeException('Podaj poprawny rok wydania.');
        if (!is_numeric($dane['ocena']) || (float)$dane['ocena']<0 || (float)$dane['ocena']>10) throw new RuntimeException('Ocena musi być liczbą od 0 do 10.');
        $nowe = zapiszZdjecie(); $zdjecie=$gra['zdjecie'];
        if ($nowe !== null) $zdjecie=$nowe;
        if (($_POST['usun_zdjecie']??'')==='1') $zdjecie=null;
        $up=$pdo->prepare('UPDATE gry SET tytul=:tytul,gatunek=:gatunek,platforma=:platforma,rok=:rok,ocena=:ocena,opis=:opis,zdjecie=:zdjecie WHERE id=:id');
        $up->execute(['tytul'=>$dane['tytul'],'gatunek'=>$dane['gatunek'],'platforma'=>$dane['platforma'],'rok'=>(int)$dane['rok'],'ocena'=>(float)$dane['ocena'],'opis'=>$dane['opis'],'zdjecie'=>$zdjecie,'id'=>$id]);
        if ($gra['zdjecie'] && $gra['zdjecie']!==$zdjecie) usunZdjecie($gra['zdjecie']);
        header('Location: index.php?status=zapisano'); exit;
    } catch (RuntimeException $ex) { $blad=$ex->getMessage(); }
    $gra=array_merge($gra,$dane);
}
?>
<!DOCTYPE html><html lang="pl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edytuj grę — GameZone</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">G</span><span>GAME<span class="accent">ZONE</span></span></a><nav><a class="nav-link" href="index.php">← Wróć do biblioteki</a></nav></header>
<main class="form-wrap"><p class="eyebrow">AKTUALIZACJA KOLEKCJI</p><h1>Edytuj <span class="accent">grę</span></h1><p class="form-intro">Zmień wybrane informacje i zapisz aktualizację.</p>
<?php if ($blad): ?><div class="notice error"><?= e($blad) ?></div><?php endif; ?>
<form class="edit-form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<label>Tytuł gry *<input name="tytul" maxlength="120" required value="<?= e($gra['tytul']) ?>"></label>
<div class="form-row"><label>Gatunek *<select name="gatunek"><?php foreach (pobierzGatunki() as $g): ?><option <?= $gra['gatunek']===$g?'selected':'' ?>><?= e($g) ?></option><?php endforeach; ?></select></label><label>Platforma *<input name="platforma" maxlength="60" required value="<?= e($gra['platforma']) ?>"></label></div>
<div class="form-row"><label>Rok wydania *<input type="number" name="rok" min="1950" max="<?= (int)date('Y')+5 ?>" required value="<?= e((string)$gra['rok']) ?>"></label><label>Ocena (0–10) *<input type="number" name="ocena" min="0" max="10" step="0.1" required value="<?= e((string)$gra['ocena']) ?>"></label></div>
<label>Zdjęcie / okładka gry
<?php if (!empty($gra['zdjecie'])): ?><img class="edit-photo-preview" src="uploads/<?= e($gra['zdjecie']) ?>" alt="Aktualna okładka gry"><span class="remove-photo"><input type="checkbox" name="usun_zdjecie" value="1"> Usuń obecne zdjęcie</span><?php else: ?><small class="field-help">Ta gra nie ma jeszcze zdjęcia.</small><?php endif; ?>
<input type="file" name="zdjecie" accept="image/jpeg,image/png,image/gif,image/webp"><small class="field-help">Wybierz nowe zdjęcie, aby zastąpić obecne. JPG, PNG, GIF lub WebP, maksymalnie 5 MB.</small></label>
<label>Opis<textarea name="opis" rows="4" maxlength="1000"><?= e($gra['opis']) ?></textarea></label>
<div class="form-actions"><a class="button button-secondary" href="index.php">Anuluj</a><button class="button button-primary" type="submit">Zapisz zmiany</button></div></form></main></body></html>
