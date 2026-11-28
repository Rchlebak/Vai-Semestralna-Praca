<?php

namespace App\Models;

use Framework\Core\Model; // (z frameworku) rodičovská trieda modelov – ORM

/**
 * Trieda Reservation
 * Model rezervácie návštevy zvieraťa na konkrétny dátum a čas.
 *
 * Je namapovaný na tabuľku `reservations`. Každá rezervácia patrí jednému zvieraťu (vzťah 1:N),
 * stĺpec `animalId` je cudzí kľúč do tabuľky `animals`. Metódy na prácu s databázou (getAll, getOne, save,
 * delete, getCount, getOneRelated ...) dedí z triedy Model (z frameworku). Ostatné metódy nižšie sú naše vlastné.
 *
 * @package App\Models
 */
class Reservation extends Model
{
    /**
     * Časy, na ktoré sa dá rezervovať (jedna návšteva za hodinu).
     */
    public const TIMES = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'];

    /**
     * Vlastnosti, ktoré smie nastaviť setFromRequest() (z frameworku) z formulára.
     * Primárny kľúč id sa z formulára nenastavuje nikdy.
     *
     * Názov $fillable a jeho povinnosť určuje framework (MODEL_REQUIRE_FILLABLE).
     *
     * @var string[]|null
     */
    protected static ?array $fillable = ['animalId', 'name', 'reservationDate', 'reservationTime'];

    /**
     * Primárny kľúč rezervácie. Je null, kým sa rezervácia neuloží do databázy.
     */
    protected ?int $id = null;

    /**
     * Cudzí kľúč – id rezervovaného zvieraťa.
     */
    protected ?int $animalId = null;

    /**
     * Meno človeka, ktorý si rezerváciu vytvoril.
     */
    protected string $name = '';

    /**
     * Dátum rezervácie vo formáte YYYY-MM-DD.
     */
    protected string $reservationDate = '';

    /**
     * Čas rezervácie vo formáte HH:MM (databáza vracia HH:MM:SS).
     */
    protected string $reservationTime = '';

    /**
     * Zistí, či je zviera na tento dátum a čas už rezervované inou rezerváciou. (naša vlastná metóda)
     *
     * Spočíta (getCount) rezervácie s rovnakým zvieraťom, dátumom a časom. Samu seba nepočíta (id <> vlastné id),
     * aby sa pri úprave rezervácie bez zmeny termínu nehlásila kolízia.
     *
     * @return bool True, ak je termín už obsadený.
     */
    public function isTermTaken(): bool
    {
        // getCount() (z frameworku, ORM) – SELECT COUNT(*) FROM reservations WHERE ...
        return self::getCount(
            '`animalId` = ? AND `reservationDate` = ? AND `reservationTime` = ? AND `id` <> ?',
            [$this->animalId, $this->reservationDate, $this->reservationTime, (int)$this->id]
        ) > 0;
    }

    /**
     * Vráti primárny kľúč (id) rezervácie.
     *
     * @return int|null Id rezervácie, alebo null, ak ešte nie je uložená v databáze.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Vráti id rezervovaného zvieraťa (cudzí kľúč).
     *
     * @return int|null Id zvieraťa, alebo null pri novej rezervácii.
     */
    public function getAnimalId(): ?int
    {
        return $this->animalId;
    }

    /**
     * Nastaví id rezervovaného zvieraťa (cudzí kľúč).
     *
     * @param int $animalId Nové id zvieraťa.
     * @return void
     */
    public function setAnimalId(int $animalId): void
    {
        $this->animalId = $animalId;
    }

    /**
     * Vráti celé rezervované zviera načítané cez vzťah ORM (getOneRelated z frameworku, podľa stĺpca animalId).
     *
     * @return Animal|null Rezervované zviera, alebo null, ak neexistuje.
     */
    public function getAnimal(): ?Animal
    {
        return $this->getOneRelated(Animal::class); // getOneRelated() (z frameworku, ORM)
    }

    /**
     * Vráti meno človeka, ktorý si rezerváciu vytvoril.
     *
     * @return string Meno.
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Nastaví meno človeka, ktorý si rezerváciu vytvoril.
     *
     * @param string $name Nové meno.
     * @return void
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * Vráti dátum rezervácie.
     *
     * @return string Dátum rezervácie (YYYY-MM-DD).
     */
    public function getReservationDate(): string
    {
        return $this->reservationDate;
    }

    /**
     * Nastaví dátum rezervácie.
     *
     * @param string $reservationDate Nový dátum rezervácie (YYYY-MM-DD).
     * @return void
     */
    public function setReservationDate(string $reservationDate): void
    {
        $this->reservationDate = $reservationDate;
    }

    /**
     * Vráti čas rezervácie skrátený na HH:MM (z databázy príde HH:MM:SS, napr. 10:00:00 → 10:00).
     *
     * @return string Čas rezervácie (HH:MM).
     */
    public function getReservationTime(): string
    {
        return substr($this->reservationTime, 0, 5);
    }

    /**
     * Nastaví čas rezervácie.
     *
     * @param string $reservationTime Nový čas rezervácie (HH:MM).
     * @return void
     */
    public function setReservationTime(string $reservationTime): void
    {
        $this->reservationTime = $reservationTime;
    }
}
