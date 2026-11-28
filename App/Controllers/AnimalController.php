<?php

namespace App\Controllers;

use App\Models\Animal;                  // náš model zvieraťa
use Framework\Core\BaseController;      // (z frameworku) rodičovská trieda všetkých kontrolérov
use Framework\Http\HttpException;       // (z frameworku) výnimka s HTTP kódom (404, 405 ...)
use Framework\Http\Request;             // (z frameworku) HTTP požiadavka
use Framework\Http\Responses\Response;  // (z frameworku) HTTP odpoveď

/**
 * Trieda AnimalController
 * Kontrolér pre správu zvierat v útulku – zobrazenie, pridanie, úprava a zmazanie (CRUD).
 *
 * Dedí od BaseController (z frameworku), odtiaľ má metódy html(), redirect() a url().
 *
 * @package App\Controllers
 */
class AnimalController extends BaseController
{
    /**
     * Rozhoduje, či sa smie vykonať požadovaná akcia. Framework ju volá pred každou akciou.
     * (prepisuje metódu authorize() z frameworku – BaseController)
     *
     * Tu vždy vracia true – všetky akcie sú povolené všetkým (prihlasovanie sa nepoužíva).
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku).
     * @param string $action Názov akcie, ktorá sa má vykonať (napr. 'save').
     * @return bool True = akcia je povolená.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Zobrazí zoznam všetkých zvierat (Read).
     * (povinná metóda – framework ju vyžaduje v každom kontroléri, je to predvolená akcia)
     *
     * Požiadavka: GET ?c=animal. Načíta všetky zvieratá z tabuľky animals (Animal::getAll()) a pošle ich
     * do pohľadu Animal/index.view.php ako premennú $animals.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku).
     * @return Response Odpoveď so zoznamom zvierat (ViewResponse, z frameworku).
     */
    public function index(Request $request): Response
    {
        // html() (z frameworku) – vykreslí pohľad; getAll() (z frameworku, ORM) – SELECT všetkých zvierat
        return $this->html(['animals' => Animal::getAll()]);
    }

    /**
     * Zobrazí prázdny formulár na pridanie nového zvieraťa (Create).
     *
     * Požiadavka: GET ?c=animal&a=add. Do pohľadu Animal/add.view.php pošle nový prázdny objekt Animal,
     * aby rovnaký formulár fungoval pri pridávaní aj úprave.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku).
     * @return Response Odpoveď s formulárom (ViewResponse, z frameworku).
     */
    public function add(Request $request): Response
    {
        return $this->html(['animal' => new Animal()]); // html() (z frameworku)
    }

    /**
     * Zobrazí formulár na úpravu existujúceho zvieraťa vyplnený jeho údajmi (Update).
     *
     * Požiadavka: GET ?c=animal&a=edit&id=N. Načíta zviera podľa id a pošle ho do pohľadu Animal/edit.view.php.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku, obsahuje parameter id).
     * @return Response Odpoveď s vyplneným formulárom (ViewResponse, z frameworku).
     * @throws HttpException 404, ak zviera s daným id neexistuje (z frameworku).
     */
    public function edit(Request $request): Response
    {
        return $this->html(['animal' => $this->findAnimal($request)]); // html() (z frameworku)
    }

    /**
     * Uloží nové alebo upravené zviera do databázy a presmeruje na zoznam zvierat.
     *
     * Požiadavka: POST ?c=animal&a=save (odoslaný formulár). Ak skryté pole id obsahuje číslo > 0, upraví
     * existujúce zviera (UPDATE), inak vytvorí nové (INSERT). Po uložení presmeruje na zoznam (Post/Redirect/Get).
     *
     * @param Request $request Aktuálna HTTP požiadavka s údajmi z formulára (z frameworku).
     * @return Response Presmerovanie na zoznam zvierat (RedirectResponse, z frameworku).
     * @throws HttpException 405, ak požiadavka nie je POST; 404, ak upravované zviera neexistuje (z frameworku).
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) { // isPost() (z frameworku) – bol odoslaný formulár metódou POST?
            throw new HttpException(405);
        }
        // value() (z frameworku) – hodnota z POST alebo GET
        $animal = (int)$request->value('id') > 0 ? $this->findAnimal($request) : new Animal();
        $animal->setFromRequest($request); // setFromRequest() (z frameworku, ORM) – naplní model z formulára
        $animal->save();                   // save() (z frameworku, ORM) – INSERT alebo UPDATE

        // redirect() a url() (z frameworku) – presmerovanie na ?c=animal
        return $this->redirect($this->url('animal.index'));
    }

    /**
     * Zmaže vybrané zviera z databázy a presmeruje na zoznam zvierat (Delete).
     *
     * Požiadavka: POST ?c=animal&a=delete so skrytým poľom id. Mazanie ide len cez POST, lebo mení dáta.
     * Spolu so zvieraťom databáza zmaže aj jeho rezervácie (ON DELETE CASCADE).
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku, obsahuje id zvieraťa).
     * @return Response Presmerovanie na zoznam zvierat (RedirectResponse, z frameworku).
     * @throws HttpException 405, ak požiadavka nie je POST; 404, ak zviera neexistuje (z frameworku).
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) { // isPost() (z frameworku)
            throw new HttpException(405);
        }
        $this->findAnimal($request)->delete(); // delete() (z frameworku, ORM) – DELETE z tabuľky animals

        return $this->redirect($this->url('animal.index')); // redirect() a url() (z frameworku)
    }

    /**
     * Pomocná metóda – načíta zviera podľa parametra id z požiadavky. (naša vlastná metóda)
     *
     * Používajú ju akcie edit, save a delete, aby sa rovnaký kód neopakoval. Je private, takže sa nedá
     * zavolať cez URL.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku, obsahuje id zvieraťa).
     * @return Animal Nájdené zviera (nikdy nie null).
     * @throws HttpException 404, ak zviera s daným id neexistuje (z frameworku).
     */
    private function findAnimal(Request $request): Animal
    {
        // getOne() (z frameworku, ORM) – SELECT jedného zvieraťa podľa id, alebo null
        $animal = Animal::getOne((int)$request->value('id'));
        if ($animal === null) {
            throw new HttpException(404, 'Zviera neexistuje.');
        }
        return $animal;
    }
}
