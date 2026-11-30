<?php
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
require_once __DIR__ . '/polaczenie.php';
require_once __DIR__ . '/funkcje.php';

$fraza = trim($_GET['szukaj'] ?? '');
$sql = 'SELECT * FROM gry';
$params = [];

if ($fraza !== '') {
    $sql .= ' WHERE tytul LIKE :fraza1 OR platforma LIKE :fraza2 OR gatunek LIKE :fraza3';

    $szukanaFraza = '%' . $fraza . '%';

    $params = [
        'fraza1' => $szukanaFraza,
        'fraza2' => $szukanaFraza,
        'fraza3' => $szukanaFraza
    ];
}

$sql .= ' ORDER BY id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$gry = $stmt->fetchAll();


$komunikaty = [
    'dodano' => 'Gra została dodana do biblioteki.',
    'zapisano' => 'Zmiany zostały zapisane.',
    'usunieto' => 'Gra została usunięta.',
];
$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KrowGames — Twoja biblioteka gier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="index.php"><span class="brand-mark"><img src="krow.png" alt="krow" width="70" height="70"></span><span>KROW<span class="accent">GAMES</span></span></a>
    <nav><a class="nav-link active" href="index.php">Biblioteka</a><a class="nav-link" href="#about">O projekcie</a></nav>
</header>

<main class="container">
    <section class="hero">
        <div class="hero-copy">
            <p class="eyebrow">TWOJA KOLEKCJA • TWOJE ZASADY</p>
            <h1>Witaj w <span class="accent">KrowGames</span></h1>
            <p class="hero-description">Wszystkie ulubione tytuły w jednym miejscu. Zarządzaj swoją kolekcją, odkrywaj gry i pilnuj swojej gamingowej listy.</p>
            <a class="button button-primary" href="dodaj.php">＋ Dodaj grę</a>
        </div>
    </section>

    <?php if (isset($komunikaty[$status])): ?>
        <div class="notice success"><?= e($komunikaty[$status]) ?></div>
    <?php endif; ?>

    <section class="section-heading">
        <div><p class="eyebrow">CENTRUM DOWODZENIA</p><h2>Twoja biblioteka</h2></div>
        <span class="count"><?= count($gry) ?> <?= count($gry) === 1 ? 'gra' : 'gier' ?></span>
    </section>

    <form class="search-bar" method="get" action="index.php">
        <span class="search-icon">⌕</span>
        <input type="search" name="szukaj" placeholder="Szukaj tytułu, gatunku lub platformy..." value="<?= e($fraza) ?>">
        <button class="button button-secondary" type="submit">Szukaj</button>
        <?php if ($fraza !== ''): ?><a class="clear-search" href="index.php">Wyczyść</a><?php endif; ?>
    </form>

    <?php if (!$gry): ?>
        <div class="empty-state"><div class="empty-icon">⌕</div><h3><?= $fraza ? 'Nie znaleziono gier' : 'Twoja biblioteka jest pusta' ?></h3><p><?= $fraza ? 'Spróbuj wpisać inną frazę.' : 'Dodaj pierwszą pozycję, aby rozpocząć budowanie kolekcji.' ?></p><a class="button button-primary" href="dodaj.php">＋ Dodaj grę</a></div>
    <?php else: ?>
        <div class="game-grid">
            <?php foreach ($gry as $gra): ?>
                <article class="game-card">
                    <div class="game-cover cover-<?= (int)$gra['id'] % 5 ?>">
                        <?php if (!empty($gra['zdjecie'])): ?>
                            <img class="game-photo" src="uploads/<?= e($gra['zdjecie']) ?>" alt="Okładka gry <?= e($gra['tytul']) ?>">
                        <?php else: ?>
                            <span class="cover-label"><?= e(strtoupper($gra['gatunek'])) ?></span>
                            <span class="cover-symbol"><?= ['✦','◈','⚡','✧','◆'][(int)$gra['id'] % 5] ?></span>
                            <span class="cover-year"><?= (int)$gra['rok'] ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="game-info">
                       <div class="game-meta"><span><?= e($gra['platforma']) ?></span><span class="rating">★ <?= number_format((float)$gra['ocena'], 1) ?>/10</span></div>
                        <h3><?= e($gra['tytul']) ?></h3>
                            <span class="game-category"><?= e($gra['gatunek']) ?></span>
                                <p class="game-description"><?= e($gra['opis'] ?: 'Brak opisu tej gry.') ?></p>
                        <div class="card-actions">
                            <a class="button button-small button-secondary" href="edytuj.php?id=<?= (int)$gra['id'] ?>">Edytuj</a>
                            <form method="post" action="usun.php" onsubmit="return confirm('Czy na pewno chcesz usunąć tę grę?');">
                                <input type="hidden" name="id" value="<?= (int)$gra['id'] ?>">
                                <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf'] ?? '') ?>">
                                <button class="button button-small button-danger" type="submit">Usuń</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="about" id="about"><div><p class="eyebrow">KROW GAMES</p><h2>Jedna biblioteka.<br><span class="accent">Nieskończone możliwości.</span></h2></div><p>KrowGames to prosta aplikacja do przechowywania informacji o grach komputerowych. Dodawaj tytuły, aktualizuj dane i porządkuj swoją kolekcję.</p></section>
</main>
<footer>© <?= date('Y') ?> KrowGames - autor Michał Wieczorek 5TI2</footer>
</body>
</html>
