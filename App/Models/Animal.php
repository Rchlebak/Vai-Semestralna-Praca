<?php

namespace App\Models;

use Framework\Core\Model; // (z frameworku) rodičovská trieda modelov – ORM

/**
 * Trieda Animal
 * Model zvieraťa v útulku.
 *
 * Je namapovaný na tabuľku `animals` (konvencia frameworku: množné číslo názvu triedy). Vlastnosti majú rovnaké
 * mená ako stĺpce tabuľky. Metódy na prácu s databázou (getAll, getOne, save, delete ...) dedí z triedy Model
 * (z frameworku). Gettery a settery nižšie sú naše vlastné.
 *
 * @package App\Models
 */
class Animal extends Model
{
    /**
     * Vlastnosti, ktoré smie nastaviť setFromRequest() (z frameworku) z formulára.
     * Primárny kľúč id sa z formulára nenastavuje nikdy.
     *
     * Názov $fillable a jeho povinnosť určuje framework (MODEL_REQUIRE_FILLABLE).
     *
     * @var string[]|null
     */
    protected static ?array $fillable = ['name', 'species', 'age', 'location'];

    /**
     * Primárny kľúč zvieraťa. Je null, kým sa zviera neuloží do databázy.
     */
    protected ?int $id = null;

    /**
     * Meno zvieraťa.
     */
    protected string $name = '';

    /**
     * Druh zvieraťa (napr. pes, mačka).
     */
    protected string $species = '';

    /**
     * Vek zvieraťa v rokoch.
     */
    protected int $age = 0;

    /**
     * Lokalita (mesto), kde sa zviera nachádza.
     */
    protected string $location = '';

    /**
     * Vráti primárny kľúč (id) zvieraťa.
     *
     * @return int|null Id zvieraťa, alebo null, ak ešte nie je uložené v databáze.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Vráti meno zvieraťa.
     *
     * @return string Meno zvieraťa.
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Nastaví meno zvieraťa.
     *
     * @param string $name Nové meno zvieraťa.
     * @return void
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * Vráti druh zvieraťa.
     *
     * @return string Druh zvieraťa.
     */
    public function getSpecies(): string
    {
        return $this->species;
    }

    /**
     * Nastaví druh zvieraťa.
     *
     * @param string $species Nový druh zvieraťa.
     * @return void
     */
    public function setSpecies(string $species): void
    {
        $this->species = $species;
    }

    /**
     * Vráti vek zvieraťa v rokoch.
     *
     * @return int Vek zvieraťa.
     */
    public function getAge(): int
    {
        return $this->age;
    }

    /**
     * Nastaví vek zvieraťa v rokoch.
     *
     * @param int $age Nový vek zvieraťa.
     * @return void
     */
    public function setAge(int $age): void
    {
        $this->age = $age;
    }

    /**
     * Vráti lokalitu (mesto) zvieraťa.
     *
     * @return string Lokalita zvieraťa.
     */
    public function getLocation(): string
    {
        return $this->location;
    }

    /**
     * Nastaví lokalitu (mesto) zvieraťa.
     *
     * @param string $location Nová lokalita zvieraťa.
     * @return void
     */
    public function setLocation(string $location): void
    {
        $this->location = $location;
    }
}
