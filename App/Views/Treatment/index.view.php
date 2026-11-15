<?php

/** @var \App\Models\Treatment[] $treatments */
/** @var Framework\Support\LinkGenerator $link */
?>

<div class="nadpis-stranky">
    <p>Správa ošetrení</p>
    <h1>Ošetrenia zvierat</h1>
    <p class="popis">Zoznam ošetrení uložených v databáze.</p>
</div>

<p>
    <a href="<?= $link->url('treatment.add') ?>" class="tlacidlo">+ Pridať ošetrenie</a>
</p>

<div class="zoznam">
    <?php foreach ($treatments as $treatment) { ?>
        <?php $animal = $treatment->getAnimal(); ?>
        <article class="karta">
            <div class="karta-vrch"><span class="odznak"><?= e($animal?->getName() ?? '') ?></span></div>
            <h3><?= e($treatment->getName()) ?></h3>
            <p class="info">Dátum: <?= e(date('d.m.Y', strtotime($treatment->getTreatmentDate()))) ?></p>
            <div class="karta-akcie">
                <a href="<?= $link->url('treatment.edit', ['id' => $treatment->getId()]) ?>"
                   class="tlacidlo tlacidlo-male tlacidlo-svetle">Upraviť</a>
                <form method="post" action="<?= $link->url('treatment.delete') ?>">
                    <input type="hidden" name="id" value="<?= $treatment->getId() ?>">
                    <button type="submit" class="tlacidlo tlacidlo-male tlacidlo-cervene">Zmazať</button>
                </form>
            </div>
        </article>
    <?php } ?>
</div>
