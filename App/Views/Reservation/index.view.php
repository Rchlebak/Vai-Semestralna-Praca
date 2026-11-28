<?php

/** @var \App\Models\Reservation[] $reservations */
/** @var Framework\Support\LinkGenerator $link (z frameworku) – generátor odkazov $link->url(...) */
/* e() (z frameworku) – bezpečný výpis textu, chráni proti XSS */
?>

<div class="nadpis-stranky">
    <p>Rezervácie</p>
    <h1>Rezervácie návštev</h1>
    <p class="popis">Zarezervujte si návštevu zvieraťa na konkrétny deň a čas.</p>
</div>

<p>
    <a href="<?= $link->url('reservation.add') ?>" class="tlacidlo">+ Nová rezervácia</a>
</p>

<div class="zoznam">
    <?php foreach ($reservations as $reservation) { ?>
        <?php $animal = $reservation->getAnimal(); ?>
        <article class="karta">
            <div class="karta-vrch"><span class="odznak"><?= e($animal?->getName() ?? '') ?></span></div>
            <h3><?= e(date('d.m.Y', strtotime($reservation->getReservationDate()))) ?>
                o <?= e($reservation->getReservationTime()) ?></h3>
            <p class="info">Rezervoval/a: <?= e($reservation->getName()) ?></p>
            <div class="karta-akcie">
                <a href="<?= $link->url('reservation.edit', ['id' => $reservation->getId()]) ?>"
                   class="tlacidlo tlacidlo-male tlacidlo-svetle">Upraviť</a>
                <form method="post" action="<?= $link->url('reservation.delete') ?>">
                    <input type="hidden" name="id" value="<?= $reservation->getId() ?>">
                    <button type="submit" class="tlacidlo tlacidlo-male tlacidlo-cervene">Zmazať</button>
                </form>
            </div>
        </article>
    <?php } ?>
</div>
