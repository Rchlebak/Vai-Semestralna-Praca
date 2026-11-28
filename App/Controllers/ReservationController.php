<?php

namespace App\Controllers;

use App\Models\Animal;                  // náš model zvieraťa
use App\Models\Reservation;             // náš model rezervácie
use Framework\Core\BaseController;      // (z frameworku) rodičovská trieda všetkých kontrolérov
use Framework\Http\HttpException;       // (z frameworku) výnimka s HTTP kódom (400, 404, 405 ...)
use Framework\Http\Request;             // (z frameworku) HTTP požiadavka
use Framework\Http\Responses\Response;  // (z frameworku) HTTP odpoveď

/**
 * Trieda ReservationController
 * Kontrolér pre rezervácie návštev zvierat – zobrazenie, pridanie, úprava a zmazanie (CRUD).
 *
 * Dedí od BaseController (z frameworku), odtiaľ má metódy html(), redirect() a url(). Metódu authorize()
 * neprepisuje, používa sa zdedená z frameworku (všetko povolí). Každá rezervácia patrí jednému zvieraťu
 * (vzťah 1:N cez cudzí kľúč animalId).
 *
 * @package App\Controllers
 */
class ReservationController extends BaseController
{
    /**
     * Zobrazí zoznam všetkých rezervácií zoradený podľa dátumu a času (Read).
     * (povinná metóda – framework ju vyžaduje v každom kontroléri, je to predvolená akcia)
     *
     * Požiadavka: GET ?c=reservation. Načíta rezervácie z tabuľky reservations a pošle ich do pohľadu
     * Reservation/index.view.php ako premennú $reservations. Meno zvieraťa si pohľad dotiahne cez getAnimal().
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku).
     * @return Response Odpoveď so zoznamom rezervácií (ViewResponse, z frameworku).
     */
    public function index(Request $request): Response
    {
        // html() (z frameworku); getAll() (z frameworku, ORM) – SELECT ... ORDER BY dátum, čas
        return $this->html([
            'reservations' => Reservation::getAll(orderBy: '`reservationDate`, `reservationTime`')
        ]);
    }

    /**
     * Zobrazí prázdny formulár na novú rezerváciu (Create).
     *
     * Požiadavka: GET ?c=reservation&a=add. Do pohľadu pošle prázdny objekt Reservation a zoznam všetkých
     * zvierat, z ktorých si používateľ vyberie.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku).
     * @return Response Odpoveď s formulárom (ViewResponse, z frameworku).
     */
    public function add(Request $request): Response
    {
        // html() a getAll() (z frameworku)
        return $this->html(['reservation' => new Reservation(), 'animals' => Animal::getAll()]);
    }

    /**
     * Zobrazí formulár na úpravu existujúcej rezervácie vyplnený jej údajmi (Update).
     *
     * Požiadavka: GET ?c=reservation&a=edit&id=N. Pošle do pohľadu rezerváciu a zoznam zvierat – vo formulári
     * je predvybraté aktuálne zviera, takže sa dá zmeniť aj prepojenie na zviera.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku, obsahuje parameter id).
     * @return Response Odpoveď s vyplneným formulárom (ViewResponse, z frameworku).
     * @throws HttpException 404, ak rezervácia s daným id neexistuje (z frameworku).
     */
    public function edit(Request $request): Response
    {
        // html() a getAll() (z frameworku)
        return $this->html(['reservation' => $this->findReservation($request), 'animals' => Animal::getAll()]);
    }

    /**
     * Uloží novú alebo upravenú rezerváciu a presmeruje na zoznam rezervácií.
     *
     * Požiadavka: POST ?c=reservation&a=save (odoslaný formulár). Najprv overí, že vybrané zviera existuje.
     * Ak je zviera na zvolený dátum a čas už rezervované, neuloží nič a znova zobrazí formulár s chybovou
     * hláškou. Inak rezerváciu uloží (INSERT alebo UPDATE) a presmeruje na zoznam (Post/Redirect/Get).
     *
     * @param Request $request Aktuálna HTTP požiadavka s údajmi z formulára (z frameworku).
     * @return Response Presmerovanie na zoznam (RedirectResponse) alebo formulár s chybou (ViewResponse),
     *                  obe z frameworku.
     * @throws HttpException 405, ak požiadavka nie je POST; 400, ak zviera neexistuje; 404, ak rezervácia
     *                       neexistuje (z frameworku).
     */
    public function save(Request $request): Response
    {
        if (!$request->isPost()) { // isPost() (z frameworku) – bol odoslaný formulár metódou POST?
            throw new HttpException(405);
        }
        // getOne() (z frameworku, ORM); value() (z frameworku) – hodnota z POST alebo GET
        if (Animal::getOne((int)$request->value('animalId')) === null) {
            throw new HttpException(400, 'Vybrané zviera neexistuje.');
        }
        $reservation = (int)$request->value('id') > 0 ? $this->findReservation($request) : new Reservation();
        $reservation->setFromRequest($request); // setFromRequest() (z frameworku, ORM) – naplní model z formulára

        if ($reservation->isTermTaken()) { // isTermTaken() – naša vlastná metóda v modeli Reservation
            // html() (z frameworku) – druhý parameter je názov pohľadu ('add' alebo 'edit')
            return $this->html([
                'reservation' => $reservation,
                'animals' => Animal::getAll(),
                'error' => 'Toto zviera je na zvolený dátum a čas už rezervované. Vyberte iný termín.',
            ], $reservation->getId() === null ? 'add' : 'edit');
        }
        $reservation->save(); // save() (z frameworku, ORM) – INSERT alebo UPDATE

        // redirect() a url() (z frameworku) – presmerovanie na ?c=reservation
        return $this->redirect($this->url('reservation.index'));
    }

    /**
     * Zmaže vybranú rezerváciu a presmeruje na zoznam rezervácií (Delete).
     *
     * Požiadavka: POST ?c=reservation&a=delete so skrytým poľom id. Mazanie ide len cez POST, lebo mení dáta.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku, obsahuje id rezervácie).
     * @return Response Presmerovanie na zoznam rezervácií (RedirectResponse, z frameworku).
     * @throws HttpException 405, ak požiadavka nie je POST; 404, ak rezervácia neexistuje (z frameworku).
     */
    public function delete(Request $request): Response
    {
        if (!$request->isPost()) { // isPost() (z frameworku)
            throw new HttpException(405);
        }
        $this->findReservation($request)->delete(); // delete() (z frameworku, ORM) – DELETE z tabuľky reservations

        return $this->redirect($this->url('reservation.index')); // redirect() a url() (z frameworku)
    }

    /**
     * Pomocná metóda – načíta rezerváciu podľa parametra id z požiadavky. (naša vlastná metóda)
     *
     * Používajú ju akcie edit, save a delete. Je private, takže sa nedá zavolať cez URL.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku, obsahuje id rezervácie).
     * @return Reservation Nájdená rezervácia (nikdy nie null).
     * @throws HttpException 404, ak rezervácia s daným id neexistuje (z frameworku).
     */
    private function findReservation(Request $request): Reservation
    {
        // getOne() (z frameworku, ORM) – SELECT jednej rezervácie podľa id, alebo null
        $reservation = Reservation::getOne((int)$request->value('id'));
        if ($reservation === null) {
            throw new HttpException(404, 'Rezervácia neexistuje.');
        }
        return $reservation;
    }
}
