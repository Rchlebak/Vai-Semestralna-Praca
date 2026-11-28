<?php

namespace App\Controllers;

use Framework\Core\BaseController; // (z frameworku) rodičovská trieda všetkých kontrolérov
use Framework\Http\Request;         // (z frameworku) HTTP požiadavka
use Framework\Http\Responses\Response; // (z frameworku) HTTP odpoveď

/**
 * Trieda HomeController
 * Kontrolér pre statické stránky útulku – úvodnú stránku a stránku Adopcie.
 *
 * Dedí od BaseController (z frameworku). Nepracuje s databázou, iba zobrazuje pripravené pohľady
 * z priečinka App/Views/Home.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Rozhoduje, či sa smie vykonať požadovaná akcia. Framework ju volá pred každou akciou.
     * (prepisuje metódu authorize() z frameworku – BaseController)
     *
     * Tu vždy vracia true – všetky akcie sú povolené všetkým (prihlasovanie sa nepoužíva).
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku).
     * @param string $action Názov akcie, ktorá sa má vykonať (napr. 'index').
     * @return bool True = akcia je povolená.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Zobrazí úvodnú stránku útulku.
     * (povinná metóda – framework ju vyžaduje v každom kontroléri, je to predvolená akcia)
     *
     * Požiadavka: GET / alebo ?c=home. Nič nenačítava z databázy, len vykreslí pohľad Home/index.view.php.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku).
     * @return Response Odpoveď s vykreslenou úvodnou stránkou (ViewResponse, z frameworku).
     */
    public function index(Request $request): Response
    {
        return $this->html(); // html() (z frameworku) – vykreslí pohľad Home/index
    }

    /**
     * Zobrazí stránku Adopcie.
     *
     * Požiadavka: GET ?c=home&a=adopcie. Vykreslí pohľad Home/adopcie.view.php.
     *
     * @param Request $request Aktuálna HTTP požiadavka (z frameworku).
     * @return Response Odpoveď s vykreslenou stránkou Adopcie (ViewResponse, z frameworku).
     */
    public function adopcie(Request $request): Response
    {
        return $this->html(); // html() (z frameworku) – vykreslí pohľad Home/adopcie
    }
}
