<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Treatment
 * Represents a veterinary treatment of an animal in the shelter.
 *
 * The model is mapped to the `treatments` table. Each treatment belongs to one animal (relation 1:N),
 * the column `animalId` is a foreign key to the `animals` table.
 *
 * @package App\Models
 */
class Treatment extends Model
{
    /**
     * Properties that can be set from a request by setFromRequest(). The primary key is never set from a request.
     *
     * @var string[]|null
     */
    protected static ?array $fillable = ['animalId', 'name', 'treatmentDate'];

    /**
     * Primary key of the treatment, null until the treatment is saved to the database.
     */
    protected ?int $id = null;

    /**
     * Foreign key of the treated animal.
     */
    protected ?int $animalId = null;

    /**
     * Name of the treatment (e.g. očkovanie, čipovanie).
     */
    protected string $name = '';

    /**
     * Date of the treatment in the format YYYY-MM-DD.
     */
    protected string $treatmentDate = '';

    /**
     * Returns the primary key of the treatment.
     *
     * @return int|null The treatment ID, or null if the treatment has not been saved yet.
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Returns the ID of the treated animal.
     *
     * @return int|null The animal ID.
     */
    public function getAnimalId(): ?int
    {
        return $this->animalId;
    }

    /**
     * Sets the ID of the treated animal.
     *
     * @param int $animalId The new animal ID.
     * @return void
     */
    public function setAnimalId(int $animalId): void
    {
        $this->animalId = $animalId;
    }

    /**
     * Returns the treated animal loaded through the ORM relation.
     *
     * @return Animal|null The treated animal.
     */
    public function getAnimal(): ?Animal
    {
        return $this->getOneRelated(Animal::class);
    }

    /**
     * Returns the name of the treatment.
     *
     * @return string The treatment name.
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Sets the name of the treatment.
     *
     * @param string $name The new treatment name.
     * @return void
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * Returns the date of the treatment.
     *
     * @return string The treatment date (YYYY-MM-DD).
     */
    public function getTreatmentDate(): string
    {
        return $this->treatmentDate;
    }

    /**
     * Sets the date of the treatment.
     *
     * @param string $treatmentDate The new treatment date (YYYY-MM-DD).
     * @return void
     */
    public function setTreatmentDate(string $treatmentDate): void
    {
        $this->treatmentDate = $treatmentDate;
    }
}
