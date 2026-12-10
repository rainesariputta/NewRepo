<?php

declare(strict_types=1);

/**
 * Plain PHP version: no Composer, no database, no sessions.
 * Every form uses GET, so results show instantly and can be bookmarked.
 *
 * Run:  php -S localhost:8000 -t plain/public
 */

require dirname(__DIR__, 2) . '/core/autoload.php';

date_default_timezone_set(Core\Settings::TIMEZONE);

function e(mixed $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

$titles = [
    'receipt'  => 'Struk Belanja',
    'hotel'    => 'Kamar Hotel',
    'numbers'  => 'Ganjil Genap',
    'practice' => 'Latihan Dasar',
];

$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'receipt';
if (! isset($titles[$page])) {
    http_response_code(404);
    $page = null;
}

ob_start();
if ($page !== null) {
    require dirname(__DIR__) . "/pages/{$page}.php";
} else {
    echo '<h1>Tidak ditemukan</h1><p class="sub">Halaman tidak ada.</p>';
}
$content = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titles[$page] ?? 'Tidak ditemukan') ?> - Latihan PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav><div class="in">
    <a class="brand" href="?page=receipt">Latihan PHP</a>
    <?php foreach ($titles as $key => $label): ?>
        <a href="?page=<?= e($key) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</div></nav>
<main><?= $content ?></main>
</body>
</html>
