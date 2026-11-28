<?php

/** @var string $contentHTML (z frameworku) – vykreslený obsah aktuálneho pohľadu */
/** @var \Framework\Auth\AppUser $user (z frameworku) – prihlásený používateľ, tu sa nepoužíva */
/** @var \Framework\Support\LinkGenerator $link (z frameworku) – $link->url() odkazy, $link->asset() súbory */
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= App\Configuration::APP_NAME ?></title>
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
    <script src="<?= $link->asset('js/zvierata.js') ?>" defer></script>
</head>
<body>

<header class="hlavicka">
    <div class="kontajner">
        <a href="<?= $link->url('home.index') ?>" class="logo">
            <span class="logo-ikona">🐾</span>
            Útulok
        </a>
        <nav class="menu" aria-label="Hlavné menu">
            <a href="<?= $link->url('home.adopcie') ?>" class="tlacidlo">♡ Adoptuj</a>
            <a href="<?= $link->url('animal.index') ?>" class="tlacidlo tlacidlo-svetle">🐾 Zvieratá</a>
            <a href="<?= $link->url('reservation.index') ?>" class="tlacidlo tlacidlo-svetle">📅 Rezervácie</a>
            <a href="#" class="tlacidlo tlacidlo-svetle">✋ Dobrovoľník</a>
        </nav>
    </div>
</header>

<main class="kontajner">
    <?= $contentHTML ?>
</main>

<footer class="paticka">
    <div class="kontajner">
        <p>© 2026 Útulok – domov pre tých najmenších</p>
    </div>
</footer>

</body>
</html>
