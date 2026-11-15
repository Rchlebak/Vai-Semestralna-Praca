<?php

/** @var \App\Models\Treatment $treatment */
/** @var \App\Models\Animal[] $animals */
/** @var Framework\Support\LinkGenerator $link */
?>

<form method="post" action="<?= $link->url('treatment.save') ?>" class="formular">
    <input type="hidden" name="id" value="<?= $treatment->getId() ?>">

    <label for="animalId">Zviera</label>
    <select name="animalId" id="animalId" required>
        <?php foreach ($animals as $animal) { ?>
            <option value="<?= $animal->getId() ?>" <?= $animal->getId() === $treatment->getAnimalId() ? 'selected' : '' ?>>
                <?= e($animal->getName()) ?> (<?= e($animal->getSpecies()) ?>)
            </option>
        <?php } ?>
    </select>

    <label for="name">Názov ošetrenia</label>
    <input type="text" name="name" id="name" value="<?= e($treatment->getName()) ?>" required>

    <label for="treatmentDate">Dátum</label>
    <input type="date" name="treatmentDate" id="treatmentDate" value="<?= e($treatment->getTreatmentDate()) ?>" required>

    <div class="formular-tlacidla">
        <button type="submit" class="tlacidlo">Uložiť</button>
        <a href="<?= $link->url('treatment.index') ?>" class="tlacidlo tlacidlo-svetle">Späť</a>
    </div>
</form>
