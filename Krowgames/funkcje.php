<?php
declare(strict_types=1);
function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function pobierzGatunki(): array {
    return ['Akcja', 'RPG', 'Przygodowa', 'Strategia', 'Sportowa', 'Wyścigowa', 'Symulacja', 'Horror', 'Inne'];
}
function zapiszZdjecie(string $pole = 'zdjecie'): ?string {
    if (!isset($_FILES[$pole]) || $_FILES[$pole]['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($_FILES[$pole]['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Nie udało się przesłać zdjęcia.');
    if ($_FILES[$pole]['size'] > 5 * 1024 * 1024) throw new RuntimeException('Zdjęcie może mieć maksymalnie 5 MB.');
    $info = @getimagesize($_FILES[$pole]['tmp_name']);
    if ($info === false) throw new RuntimeException('Wybrany plik nie jest prawidłowym obrazem.');
    $typy = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_GIF=>'gif', IMAGETYPE_WEBP=>'webp'];
    $typ = $info[2] ?? 0;
    if (!isset($typy[$typ])) throw new RuntimeException('Dozwolone formaty: JPG, PNG, GIF i WebP.');
    $nazwa = bin2hex(random_bytes(16)) . '.' . $typy[$typ];
    $katalog = __DIR__ . '/uploads';
    if (!is_dir($katalog) && !mkdir($katalog, 0755, true)) throw new RuntimeException('Nie można przygotować katalogu na zdjęcia.');
    if (!move_uploaded_file($_FILES[$pole]['tmp_name'], $katalog . '/' . $nazwa)) throw new RuntimeException('Nie udało się zapisać zdjęcia.');
    return $nazwa;
}
function usunZdjecie(?string $nazwa): void {
    if ($nazwa && basename($nazwa) === $nazwa && is_file(__DIR__ . '/uploads/' . $nazwa)) @unlink(__DIR__ . '/uploads/' . $nazwa);
}
