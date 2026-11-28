<?php

/** @var \App\Models\Reservation $reservation */
/** @var \App\Models\Animal[] $animals */
/** @var string|null $error */
/** @var Framework\Support\LinkGenerator $link (z frameworku) – generátor odkazov $link->url(...) */
/* e() (z frameworku) – bezpečný výpis textu, chráni proti XSS */
?>

<?php if (!empty($error)) { ?>
    <p class="chyba"><?= e($error) ?></p>
<?php } ?>

<form method="post" action="<?= $link->url('reservation.save') ?>" class="formular">
    <input type="hidden" name="id" value="<?= $reservation->getId() ?>">

    <label for="animalId">Zviera</label>
    <select name="animalId" id="animalId" required>
        <?php foreach ($animals as $animal) { ?>
            <option value="<?= $animal->getId() ?>" <?= $animal->getId() === $reservation->getAnimalId() ? 'selected' : '' ?>>
                <?= e($animal->getName()) ?> (<?= e($animal->getSpecies()) ?>)
            </option>
        <?php } ?>
    </select>

    <label for="name">Vaše meno</label>
    <input type="text" name="name" id="name" value="<?= e($reservation->getName()) ?>" required>

    <label for="reservationDate">Dátum</label>
    <input type="date" name="reservationDate" id="reservationDate"
           value="<?= e($reservation->getReservationDate()) ?>" required>

    <label for="reservationTime">Čas</label>
    <select name="reservationTime" id="reservationTime" required>
        <?php foreach (\App\Models\Reservation::TIMES as $time) { ?>
            <option value="<?= $time ?>" <?= $time === $reservation->getReservationTime() ? 'selected' : '' ?>>
                <?= $time ?>
            </option>
        <?php } ?>
    </select>

    <div class="formular-tlacidla">
        <button type="submit" class="tlacidlo">Uložiť</button>
        <a href="<?= $link->url('reservation.index') ?>" class="tlacidlo tlacidlo-svetle">Späť</a>
    </div>
</form>
