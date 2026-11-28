<?php

/** @var \App\Models\Animal[] $animals */
/** @var Framework\Support\LinkGenerator $link (z frameworku) – generátor odkazov $link->url(...) */
/* e() (z frameworku) – bezpečný výpis textu, chráni proti XSS */
?>

<div class="nadpis-stranky">
    <p>Správa zvierat</p>
    <h1>Zvieratá v útulku</h1>
    <p class="popis">Zoznam zvierat uložených v databáze.</p>
</div>

<p>
    <a href="<?= $link->url('animal.add') ?>" class="tlacidlo">+ Pridať zviera</a>
</p>

<!-- Panel filtrov – ovláda ho JavaScript v public/js/zvierata.js -->
<div class="panel-filtrov">
    <input type="text" id="hladat" placeholder="Hľadať meno alebo mesto...">
    <select id="druh">
        <option value="">Všetky druhy</option>
    </select>
    <select id="triedit">
        <option value="meno">Podľa mena (A–Z)</option>
        <option value="vek-od">Od najmladšieho</option>
        <option value="vek-do">Od najstaršieho</option>
    </select>
    <button type="button" id="zrusit" class="tlacidlo tlacidlo-male tlacidlo-svetle">Zrušiť filter</button>
</div>
<p class="info" id="pocet"></p>

<div class="zoznam" id="zoznam-zvierat">
    <?php foreach ($animals as $animal) { ?>
        <article class="karta"
                 data-name="<?= e($animal->getName()) ?>"
                 data-species="<?= e($animal->getSpecies()) ?>"
                 data-age="<?= $animal->getAge() ?>"
                 data-location="<?= e($animal->getLocation()) ?>">
            <div class="karta-vrch"><span class="odznak"><?= e($animal->getSpecies()) ?></span></div>
            <h3><?= e($animal->getName()) ?></h3>
            <p class="info">Vek: <?= $animal->getAge() ?> · <?= e($animal->getLocation()) ?></p>
            <div class="karta-akcie">
                <a href="<?= $link->url('animal.edit', ['id' => $animal->getId()]) ?>"
                   class="tlacidlo tlacidlo-male tlacidlo-svetle">Upraviť</a>
                <form method="post" action="<?= $link->url('animal.delete') ?>">
                    <input type="hidden" name="id" value="<?= $animal->getId() ?>">
                    <button type="submit" class="tlacidlo tlacidlo-male tlacidlo-cervene">Zmazať</button>
                </form>
            </div>
        </article>
    <?php } ?>
</div>
<p class="info" id="ziadne" hidden>Žiadne zviera nevyhovuje filtru.</p>
