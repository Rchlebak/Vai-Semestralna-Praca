<?php

/** @var \App\Models\Reservation $reservation */
/** @var \App\Models\Animal[] $animals */
/** @var Framework\Support\LinkGenerator $link (z frameworku) – generátor odkazov $link->url(...) */
?>

<div class="nadpis-stranky">
    <p>Rezervácie</p>
    <h1>Úprava rezervácie</h1>
</div>

<?php require 'form.view.php' ?>
