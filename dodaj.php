<?php
session_start();
require_once __DIR__ . '/polaczenie.php';
require_once __DIR__ . '/funkcje.php';
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
$blad = '';
$dane = ['tytul'=>'', 'gatunek'=>'Akcja', 'platforma'=>'', 'rok'=>(string)date('Y'), 'ocena'=>'8.0', 'opis'=>''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($dane as $pole => $wartosc) $dane[$pole] = trim($_POST[$pole] ?? $wartosc);
    try {
        if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) throw new RuntimeException('Nieprawidłowy token formularza.');
        if ($dane['tytul']==='' || $dane['platforma']==='' || $dane['rok']==='' || $dane['ocena']==='') throw new RuntimeException('Wypełnij wszystkie wymagane pola.');
        if (!ctype_digit($dane['rok']) || (int)$dane['rok']<1950 || (int)$dane['rok']>(int)date('Y')+5) throw new RuntimeException('Podaj poprawny rok wydania.');
        if (!is_numeric($dane['ocena']) || (float)$dane['ocena']<0 || (float)$dane['ocena']>10) throw new RuntimeException('Ocena musi być liczbą od 0 do 10.');
        $zdjecie = zapiszZdjecie();
        $stmt = $pdo->prepare('INSERT INTO gry (tytul,gatunek,platforma,rok,ocena,opis,zdjecie) VALUES (:tytul,:gatunek,:platforma,:rok,:ocena,:opis,:zdjecie)');
        $stmt->execute(['tytul'=>$dane['tytul'],'gatunek'=>$dane['gatunek'],'platforma'=>$dane['platforma'],'rok'=>(int)$dane['rok'],'ocena'=>(float)$dane['ocena'],'opis'=>$dane['opis'],'zdjecie'=>$zdjecie]);
        header('Location: index.php?status=dodano'); exit;
    } catch (RuntimeException $ex) { $blad = $ex->getMessage(); }
}
?>
<!DOCTYPE html><html lang="pl"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Dodaj grę — GameZone</title><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">G</span><span>GAME<span class="accent">ZONE</span></span></a><nav><a class="nav-link" href="index.php">← Wróć do biblioteki</a></nav></header>
<main class="form-wrap"><p class="eyebrow">NOWA POZYCJA</p><h1>Dodaj <span class="accent">grę</span></h1><p class="form-intro">Uzupełnij informacje, aby dodać tytuł do swojej biblioteki.</p>
<?php if ($blad): ?><div class="notice error"><?= e($blad) ?></div><?php endif; ?>
<form class="edit-form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<label>Tytuł gry *<input name="tytul" maxlength="120" required value="<?= e($dane['tytul']) ?>" placeholder="Np. Cyberpunk 2077"></label>
<div class="form-row"><label>Gatunek *<select name="gatunek"><?php foreach (pobierzGatunki() as $g): ?><option <?= $dane['gatunek']===$g?'selected':'' ?>><?= e($g) ?></option><?php endforeach; ?></select></label><label>Platforma *<input name="platforma" maxlength="60" required value="<?= e($dane['platforma']) ?>" placeholder="Np. PC, PlayStation 5"></label></div>
<div class="form-row"><label>Rok wydania *<input type="number" name="rok" min="1950" max="<?= (int)date('Y')+5 ?>" required value="<?= e($dane['rok']) ?>"></label><label>Ocena (0–10) *<input type="number" name="ocena" min="0" max="10" step="0.1" required value="<?= e($dane['ocena']) ?>"></label></div>
<label>Zdjęcie / okładka gry<input type="file" name="zdjecie" accept="image/jpeg,image/png,image/gif,image/webp"><small class="field-help">Opcjonalnie. JPG, PNG, GIF lub WebP, maksymalnie 5 MB.</small></label>
<label>Opis<textarea name="opis" rows="4" maxlength="1000" placeholder="Krótki opis gry..."><?= e($dane['opis']) ?></textarea></label>
<div class="form-actions"><a class="button button-secondary" href="index.php">Anuluj</a><button class="button button-primary" type="submit">Zapisz grę</button></div>
</form></main></body></html>
