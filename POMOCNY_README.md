# Pomocný README – ako funguje celý projekt Útulok

Tento súbor je **len na učenie**. Nemení nič v kóde, iba vysvetľuje, čo kde je a ako to spolu funguje.
Pri každej veci je:

- **Laicky** – vysvetlenie „ľudskou rečou“, aby si pochopil *myšlienku*,
- **Odborne** – presne čo sa deje v kóde (typy, SQL, čo sa volá, čo sa vracia), aby si to vedel *povedať na obhajobe*.

---

## Obsah

1. [Veľký obraz – čo je MVC](#1-veľký-obraz--čo-je-mvc)
2. [Štruktúra priečinkov](#2-štruktúra-priečinkov)
3. [Cesta jednej požiadavky od kliknutia po stránku](#3-cesta-jednej-požiadavky-od-kliknutia-po-stránku)
4. [Docker a databáza](#4-docker-a-databáza)
5. [Configuration.php](#5-configurationphp)
6. [Pomocníci z frameworku (Request, Response, $link, e())](#6-pomocníci-z-frameworku)
7. [ORM – ako model hovorí s databázou](#7-orm--ako-model-hovorí-s-databázou)
8. [HomeController + jeho pohľady](#8-homecontroller)
9. [Animal – zvieratá (Zadanie 6)](#9-animal--zvieratá-zadanie-6)
10. [Reservation – rezervácie (Zadanie 7)](#10-reservation--rezervácie-zadanie-7)
11. [Layout – spoločná kostra stránky](#11-layout--spoločná-kostra-stránky)
12. [HTML – čo znamenajú použité značky a atribúty](#12-html--slovník)
13. [CSS – celý style.css vysvetlený](#13-css--celý-stylecss)
14. [PHP syntax, ktorá sa v projekte objavuje](#14-php-syntax-slovník)
15. [HTTP – GET, POST, presmerovanie, stavové kódy](#15-http)
16. [Bezpečnosť – prečo je kód napísaný práve takto](#16-bezpečnosť)
17. [Prehľad všetkých adries (URL)](#17-prehľad-všetkých-url)
18. [Otázky, ktoré môžu padnúť na obhajobe](#18-otázky-na-obhajobu)
19. [JavaScript – filtrovanie a triedenie zvierat (Zadanie 8)](#19-javascript--filtrovanie-a-triedenie-zvierat-zadanie-8)

---

## 1. Veľký obraz – čo je MVC

**Laicky:** Predstav si reštauráciu.

| Časť | V reštaurácii | V projekte |
|---|---|---|
| **Controller** (kontrolér) | čašník – príjme objednávku, zariadi, čo treba, a prinesie výsledok | `App/Controllers/*Controller.php` |
| **Model** | sklad / kuchár – vie, kde sú suroviny (dáta) a ako ich vybrať alebo uložiť | `App/Models/*.php` |
| **View** (pohľad) | tanier – to, ako jedlo vyzerá, keď ho hosť dostane | `App/Views/**/*.view.php` |

Hosť (prehliadač) nikdy nechodí priamo do skladu (databázy). Vždy sa pýta čašníka (controller), ten si
vypýta dáta od kuchára (model) a naservíruje ich na tanieri (view).

**Odborne:** MVC (Model–View–Controller) je architektonický vzor, ktorý oddeľuje:
- **Model** – dátovú vrstvu a prácu s databázou (v našom prípade cez ORM frameworku Vaííčko),
- **View** – prezentačnú vrstvu (HTML šablóny s minimom PHP, len výpis premenných a cykly),
- **Controller** – riadiacu vrstvu (spracuje HTTP požiadavku, zavolá model, vyberie view a vráti HTTP odpoveď).

Výhoda: každá vrstva má jednu zodpovednosť, kód sa dá ľahko meniť (napr. zmeniť dizajn bez zásahu do databázy).

---

## 2. Štruktúra priečinkov

```
Vai Semestralna Praca/
├── App/                        ← NÁŠ kód aplikácie
│   ├── Configuration.php       ← nastavenia (názov appky, prístup do DB, ...)
│   ├── Controllers/
│   │   ├── HomeController.php        ← úvodná stránka + adopcie
│   │   ├── AnimalController.php      ← CRUD zvierat (Zadanie 6)
│   │   └── ReservationController.php ← CRUD rezervácií (Zadanie 7)
│   ├── Models/
│   │   ├── Animal.php          ← model zvieraťa (tabuľka animals)
│   │   └── Reservation.php     ← model rezervácie (tabuľka reservations)
│   └── Views/
│       ├── Layouts/root.layout.view.php ← spoločná kostra (hlavička, menu, pätička)
│       ├── Home/index.view.php, adopcie.view.php
│       ├── Animal/index, add, edit, form .view.php
│       ├── Reservation/index, add, edit, form .view.php
│       └── _Error/error.view.php        ← stránka pri chybe (404, 500 ...)
├── Framework/                  ← framework Vaííčko (NEMENÍME, len používame)
├── public/                     ← jediný priečinok viditeľný z internetu
│   ├── index.php               ← vstupný bod – každá požiadavka začína tu
│   ├── css/style.css           ← celý dizajn
│   ├── images/, js/, uploads/  ← zatiaľ prázdne (.gitkeep)
├── docker/
│   ├── docker-compose.yml      ← aké „počítače“ (kontajnery) sa spustia
│   ├── .env                    ← heslá a meno databázy
│   └── sql/
│       ├── ddl.animals_01.sql       ← vytvorí tabuľku animals + 4 zvieratá
│       └── ddl.reservations_02.sql  ← vytvorí tabuľku reservations + 4 rezervácie
├── analyza/, html/             ← staršie zadania (wireframe, statické HTML)
└── .github/workflows/php-syntax.yml ← GitHub po pushi skontroluje syntax PHP
```

**Laicky:** `App` je tvoja kuchyňa, `Framework` je kúpené vybavenie kuchyne (sporák, chladnička), ktoré len používaš.
`public` sú dvere, cez ktoré chodia hostia – nič iné z projektu nie je zvonku dostupné.

**Odborne:**
- Docker nastavuje `APACHE_DOCUMENT_ROOT=/var/www/html/public`, takže webserver servíruje iba `public/`.
  Súbory ako `Configuration.php` (s heslom do DB) sa tak nedajú stiahnuť cez prehliadač.
- Názvy súborov sú dané **konvenciou** frameworku: controller `AnimalController` → priečinok pohľadov `Views/Animal/`,
  akcia `edit` → súbor `edit.view.php`.
- **Namespace = priečinok**: trieda `App\Controllers\AnimalController` je v súbore `App/Controllers/AnimalController.php`.
  Vďaka tomu ju `Framework/ClassLoader.php` vie nájsť a načítať automaticky (autoloading cez `spl_autoload_register`),
  preto nikde nepíšeme `require 'AnimalController.php'`.

---

## 3. Cesta jednej požiadavky od kliknutia po stránku

Príklad: používateľ klikne na **Upraviť** pri zvieratku s `id = 2`. Prehliadač otvorí adresu:

```
http://localhost/?c=animal&a=edit&id=2
```

**Laicky:** `c` = ktorý čašník (controller), `a` = čo má urobiť (akcia), `id` = o ktoré zviera ide.

**Odborne – krok za krokom:**

1. **`public/index.php`** – Apache spustí tento súbor (je to jediný PHP vstup do aplikácie).
   - `require ClassLoader.php` zapne automatické načítavanie tried.
   - `$app = new App();` vytvorí aplikáciu, `$app->run();` ju spustí.
   - Celé je to v `try/catch` – keby niečo zlyhalo úplne na začiatku, vypíše sa chyba.
2. **`App::__construct()`** vytvorí:
   - `Router` – zistí z URL controller a akciu,
   - `Request` – obal okolo `$_GET`, `$_POST`, `$_SERVER`, `$_FILES`,
   - `LinkGenerator` – to je neskôr `$link` v pohľadoch,
   - autentifikátor (`DummyAuthenticator` z `Configuration::AUTH_CLASS`) – prihlasovanie nepoužívame.
3. **`Router::processURL()`**
   - `getControllerName()`: vezme `$_GET['c']` = `animal`, urobí `ucfirst` → `Animal`. Ak `c` chýba → `Home`.
   - `getFullControllerName()`: → `App\Controllers\AnimalController`.
   - `getAction()`: vezme `$_GET['a']` = `edit`. Ak chýba → `index`.
   - Overí, že názov obsahuje len písmená/číslice/`_`, že trieda existuje a že metóda `edit` je verejná.
     Inak vyhodí **404**.
   - Vytvorí objekt `new AnimalController()`.
4. **`authorize($request, 'edit')`** – controller povie, či akciu smie vykonať. Nami neprepisované → `BaseController`
   vracia `true` (všetko je povolené, prihlasovanie zadanie nevyžaduje).
5. **Zavolá sa akcia** `$controller->edit($request)` – parameter je vždy objekt `Request`.
6. **Akcia vráti `Response`** (napr. `$this->html([...])` = `ViewResponse`).
7. **`$response->send()`** – pri `ViewResponse`:
   - spraví z poľa `['animal' => $animal]` premennú `$animal` (PHP funkcia `extract`),
   - pridá vždy dostupné premenné `$link`, `$user`, `$view`,
   - vykreslí `App/Views/Animal/edit.view.php` do bufferu (`ob_start` / `ob_get_clean`) → reťazec `$contentHTML`,
   - vykreslí layout `App/Views/Layouts/root.layout.view.php`, ktorý na mieste `<?= $contentHTML ?>` vloží obsah.
8. **Prehliadač dostane hotové HTML** a zobrazí ho.

**Ak nastane chyba** (napr. `throw new HttpException(404, ...)`), `App::run()` ju zachytí v `catch`, zahodí
rozpísaný výstup a nechá `ErrorHandler` vykresliť `Views/_Error/error.view.php` so správnym stavovým kódom.

---

## 4. Docker a databáza

### docker-compose.yml

**Laicky:** Docker ti na počítači spustí 3 malé „virtuálne počítače“ (kontajnery), ktoré majú všetko nainštalované.
Nemusíš si inštalovať PHP ani databázu.

**Odborne:**

| Služba | Obraz | Port | Čo robí |
|---|---|---|---|
| `web` | `ghcr.io/thevajko/vaii-web-server:main` | `127.0.0.1:80` | Apache + PHP 8.3. `volumes: ./../:/var/www/html/` = celý projekt je namapovaný do kontajnera, zmeny v súboroch vidíš hneď bez reštartu. |
| `db` | `mariadb` | `127.0.0.1:3306` | Databázový server. `./sql:/docker-entrypoint-initdb.d` = pri **prvom** štarte (prázdna DB) spustí všetky `.sql` súbory v abecednom poradí. |
| `adminer` | `adminer` | `127.0.0.1:8080` | Webová správa DB – `http://localhost:8080`, server `db`, používateľ `vaiicko_user`, heslo `dtb456`. |

- `${MARIADB_DATABASE}` atď. sa doplnia zo súboru `docker/.env`.
- `127.0.0.1:` pred portom znamená, že služby počúvajú len na tvojom počítači, nie v sieti.

**Prečo `docker compose down` + `up`?** SQL skripty sa spúšťajú iba pri vytváraní novej databázy.
`down` zmaže kontajnery (aj s dátami), `up -d` ich vytvorí nanovo → skripty sa spustia znova. `-d` = na pozadí.

### ddl.animals_01.sql

```sql
SET NAMES utf8mb4;
DROP TABLE IF EXISTS `animals`;
CREATE TABLE `animals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `species` varchar(50) NOT NULL,
  `age` int(11) NOT NULL,
  `location` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
INSERT INTO `animals` (...) VALUES ('Luna','pes',2,'Bratislava'), ...;
```

**Laicky:** Vytvorí tabuľku (ako v Exceli) so stĺpcami ID, meno, druh, vek, lokalita a vloží 4 zvieratá.

**Odborne:**
- `SET NAMES utf8mb4` – spojenie bude v UTF-8, aby sa diakritika (Žilina, mačka) uložila správne.
- `DROP TABLE IF EXISTS` – ak tabuľka existuje, zmaže ju (skript sa dá spustiť opakovane).
- `int(11)` – celé číslo, `varchar(100)` – text do 100 znakov.
- `NOT NULL` – stĺpec musí mať hodnotu.
- `AUTO_INCREMENT` – databáza sama pridelí ďalšie číslo (1, 2, 3 …) pri vložení.
- `PRIMARY KEY (id)` – **primárny kľúč**: jednoznačný identifikátor riadku, nemôže sa opakovať.
- `ENGINE=InnoDB` – úložný systém, ktorý podporuje **cudzie kľúče** a transakcie (MyISAM by ich nepodporoval).
- `utf8mb4_general_ci` – porovnávanie textu bez ohľadu na veľkosť písmen (`ci` = case-insensitive).

### ddl.reservations_02.sql

```sql
CREATE TABLE `reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `animalId` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `reservationDate` date NOT NULL,
  `reservationTime` time NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reservations_term` (`animalId`, `reservationDate`, `reservationTime`),
  CONSTRAINT `fk_reservations_animal` FOREIGN KEY (`animalId`) REFERENCES `animals` (`id`)
      ON DELETE CASCADE ON UPDATE CASCADE
) ...;
```

**Laicky:** Každá rezervácia má v sebe „číslo zvieraťa“ (`animalId`). Tým vie, ku ktorému zvieratku patrí.
Jedno zviera môže mať veľa rezervácií, ale jedna rezervácia patrí vždy jednému zvieraťu → vzťah **1:N**.
Databáza navyše nedovolí dve rezervácie toho istého zvieraťa v rovnaký deň a čas.

**Odborne:**
- `date` – dátum `YYYY-MM-DD`, `time` – čas `HH:MM:SS` (preto DB vracia `10:00:00`, aj keď uložíme `10:00`).
- **`FOREIGN KEY (animalId) REFERENCES animals(id)`** – **cudzí kľúč**. DB garantuje *referenčnú integritu*:
  nedá sa uložiť rezervácia s `animalId`, ktoré v `animals` neexistuje.
- `ON DELETE CASCADE` – keď zmažeš zviera, DB automaticky zmaže aj jeho rezervácie.
- `ON UPDATE CASCADE` – keby sa zmenilo `id` zvieraťa, zmení sa aj v rezerváciách.
- **`UNIQUE KEY (animalId, reservationDate, reservationTime)`** – zložený unikátny index: kombinácia týchto troch
  hodnôt sa nesmie opakovať. Je to **druhá poistka** – prvá je kontrola v PHP (`isTermTaken()`), ktorá ukáže
  peknú hlášku. Keby niekto PHP kontrolu obišiel, DB zápis odmietne.
- Poradie súborov `_01`, `_02` je dôležité: `reservations` odkazuje na `animals`, takže `animals` musí vzniknúť skôr.
- Názov `animalId` nie je náhoda: **konvencia frameworku** pre cudzí kľúč je `<názovTriedy>Id`
  (`DefaultConventions::getFkColumn` → `lcfirst('Animal') . 'Id'`). Vďaka tomu funguje `getOneRelated(Animal::class)` bez ďalších parametrov.

---

## 5. Configuration.php

**Laicky:** Nastavenia celej aplikácie na jednom mieste – ako sa volá, kam sa pripája do databázy, čo zobrazovať pri chybe.

**Odborne** – najdôležitejšie konštanty (`public const` = nemenná hodnota triedy, číta sa `Configuration::APP_NAME`):

| Konštanta | Hodnota | Význam |
|---|---|---|
| `APP_NAME` | `'Útulok'` | Názov v `<title>` v layoute. |
| `DB_HOST` | `'db'` | Meno služby z docker-compose (kontajnery sa vidia podľa mena služby). |
| `DB_NAME`, `DB_USER`, `DB_PASS` | `vaiicko_db`, `vaiicko_user`, `dtb456` | Prístup do DB – musí sedieť s `docker/.env`. |
| `ROOT_LAYOUT` | `'root'` | Predvolený layout → `Views/Layouts/root.layout.view.php`. |
| `DB_CONVENTIONS_CLASS` | `DefaultConventions` | Pravidlá pomenovania: tabuľka = množné číslo triedy malými (`Animal` → `animals`), PK = `id`, FK = `animalId`, stĺpec = názov vlastnosti. |
| `SHOW_SQL_QUERY` | `false` | Ak `true`, pod stránkou vypíše všetky SQL dotazy (na ladenie). |
| `SHOW_EXCEPTION_DETAILS` | `true` | Pri chybe ukáže detail (súbor, riadok). Pred ostrým nasadením dať `false`. |
| `AUTH_CLASS` | `DummyAuthenticator` | Prihlasovanie – nepoužívame. |
| `ERROR_HANDLER_CLASS` | `ErrorHandler` | Kto vykreslí chybovú stránku. |
| `MODEL_REQUIRE_FILLABLE` | `true` | Model **musí** mať `$fillable`, inak `setFromRequest()` vyhodí výnimku (ochrana, viď kap. 16). |
| `CONTENT_SECURITY_POLICY` | `null` | Voliteľná hlavička proti XSS – vypnutá. |

---

## 6. Pomocníci z frameworku

### `Request` – čo prišlo od prehliadača

**Laicky:** Obálka s objednávkou – všetko, čo prehliadač poslal (údaje z adresy aj z formulára).

**Odborne** (`Framework\Http\Request`):

| Metóda | Čo vráti |
|---|---|
| `$request->value('id')` | Hodnotu z **POST**, a ak tam nie je, z **GET** (`$this->post($key) ?? $this->get($key)`). Vráti `null`, ak neexistuje. Typ `mixed` – reálne je to **reťazec** (`"2"`), preto ho prevádzame `(int)`. |
| `$request->isPost()` | `true`, ak bola požiadavka metódou POST (odoslaný formulár). |
| `$request->isGet()` | `true`, ak GET (otvorenie odkazu). |
| `$request->get('x')` / `post('x')` | Hodnota len z `$_GET` / len z `$_POST`; bez parametra celé pole. |

### `Response` – čo controller vracia

**Laicky:** To, čo čašník prinesie späť – buď tanier (stránka), alebo „prejdite si k inému stolu“ (presmerovanie).

**Odborne:** Každá akcia **musí** vrátiť objekt triedy `Response` (inak `App::run()` vyhodí výnimku). V projekte používame:

| Volanie v controlleri | Vráti | Čo sa stane |
|---|---|---|
| `$this->html(['animals' => $x])` | `ViewResponse` | Vykreslí view podľa *controller/akcia* (`Animal/index`), kľúče poľa sa stanú premennými (`$animals`). |
| `$this->html([...], 'edit')` | `ViewResponse` | Vykreslí **iný** view tohto controllera – `Reservation/edit`. |
| `$this->redirect($url)` | `RedirectResponse` | Pošle hlavičku `Location: $url` so stavom **301**, prehliadač sám otvorí novú adresu. |
| `$this->url('animal.index')` | `string` | Vygeneruje adresu `?c=animal` (v controlleri; vo view je to `$link->url`). |

Návratový typ v hlavičke metódy je `Response` (rodičovská trieda) – `ViewResponse` aj `RedirectResponse` sú jej potomkovia,
takže metóda môže vrátiť ktorúkoľvek z nich (polymorfizmus).

### `HttpException` – kontrolovaná chyba

`throw new HttpException(404, 'Zviera neexistuje.');` okamžite ukončí akciu a framework zobrazí chybovú stránku
so stavovým kódom 404. Používame **400** (zlé dáta), **404** (neexistuje), **405** (zlá HTTP metóda).

### `$link` – generátor odkazov (vo view)

**Laicky:** Namiesto ručného písania adries povieš „chcem ísť k zvieratám, upraviť číslo 3“ a on adresu poskladá.

**Odborne** (`Framework\Support\LinkGenerator`, vo view vždy dostupný ako `$link`):

| Volanie | Výsledok |
|---|---|
| `$link->url('animal.index')` | `?c=animal` (akcia `index` sa vynecháva) |
| `$link->url('animal.add')` | `?c=animal&a=add` |
| `$link->url('animal.edit', ['id' => 3])` | `?c=animal&a=edit&id=3` (pole = ďalšie GET parametre, cez `http_build_query`) |
| `$link->asset('css/style.css')` | cesta k statickému súboru v `public/` |

Výhoda: keby sa zmenil spôsob tvorby adries, zmení sa na jednom mieste, nie v každom view.

### `e()` – bezpečný výpis

**Laicky:** „Odzbrojí“ text od používateľa. Keby niekto ako meno zvieraťa napísal `<script>…</script>`,
na stránke sa zobrazí ako obyčajný text a nespustí sa.

**Odborne:** `e($value)` = `htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8')`.
Prevedie `<` → `&lt;`, `>` → `&gt;`, `"` → `&quot;`, `'` → `&#039;`, `&` → `&amp;`. Chráni proti **XSS**
(Cross-Site Scripting). Používame ho pri **každom** výpise dát, ktoré zadal používateľ (meno, druh, lokalita…),
aj vo `value="..."` atribútoch formulára. Čísla (`getId()`, `getAge()`) sú typu `int`, tie nebezpečné byť nemôžu.

---

## 7. ORM – ako model hovorí s databázou

**Laicky:** ORM je prekladač. Ty pracuješ s PHP objektom „zviera“ (`$animal->getName()`),
a ORM za teba napíše SQL dotaz do databázy. Nemusíš písať `SELECT`, `INSERT`, `UPDATE`, `DELETE`.

**Odborne:** ORM = Object-Relational Mapping. Každý model dedí od `Framework\Core\Model`:
- **trieda ↔ tabuľka** (`Animal` → `animals`),
- **objekt ↔ riadok**,
- **vlastnosť ↔ stĺpec** (`$name` ↔ `name`). Preto majú vlastnosti v modeli **presne rovnaké mená** ako stĺpce v SQL.

Všetky dotazy sú **prepared statements** (PDO, `?` alebo `:meno` zástupné znaky) – hodnoty sa posielajú oddelene od SQL,
takže **SQL injection** nie je možný.

| Metóda | Typ | SQL, ktoré sa vykoná | Vráti |
|---|---|---|---|
| `Animal::getAll()` | statická | `SELECT id, name, species, age, location FROM animals` | `Animal[]` – pole objektov (prázdne pole, ak nič nie je) |
| `Reservation::getAll(orderBy: '...')` | statická | `... ORDER BY reservationDate, reservationTime` | pole objektov zoradené |
| `Animal::getOne(2)` | statická | `SELECT ... FROM animals WHERE id = ?` | `Animal` alebo **`null`**, ak neexistuje |
| `Reservation::getCount('podmienka', [..])` | statická | `SELECT COUNT(*) FROM reservations WHERE podmienka` | `int` – počet riadkov |
| `$animal->save()` | objektová | nový objekt → `INSERT INTO ...`, načítaný z DB → `UPDATE ... WHERE id = ?` | `void` |
| `$animal->delete()` | objektová | `DELETE FROM animals WHERE id = ?` | `void` |
| `$animal->setFromRequest($request)` | objektová | žiadne SQL – len naplní vlastnosti z formulára | `void` |
| `$reservation->getOneRelated(Animal::class)` | objektová | `SELECT ... FROM animals WHERE id IN (?, ?, ...)` | súvisiaci `Animal` alebo `null` |

### Ako `save()` vie, či má robiť INSERT alebo UPDATE?

Model má skrytú vlastnosť `_dbId`. Keď objekt načítaš cez `getOne`/`getAll`, framework si do nej uloží jeho `id`.
- `new Animal()` → `_dbId` je `null` → **INSERT**, potom si do `$id` zapíše nové ID z `lastInsertId()`.
- `Animal::getOne(2)` → `_dbId = 2` → **UPDATE ... WHERE id = 2**.

### `setFromRequest()` a `$fillable`

**Laicky:** Vezme vyplnený formulár a „prepíše“ hodnoty do objektu. Ale iba do políčok, ktoré sú na zozname povolených.

**Odborne:**
- Keď je požiadavka POST, berie `$request->post()`, inak `get()`.
- Pre každý kľúč z formulára: preskočí ho, ak nie je v `static::$fillable`, ak taká vlastnosť v modeli neexistuje,
  ak je to **primárny kľúč** (`id` sa z formulára nikdy nenastaví) alebo ak je hodnota pole.
- Inak priradí `$this->{$key} = $value`. Hodnota z formulára je vždy **reťazec** – keďže framework nepoužíva
  `declare(strict_types=1)`, PHP pri priradení do `int` vlastnosti prevedie `"6"` → `6` automaticky.
  Prázdny reťazec `""` do `int` by ale spadol (`TypeError`) – preto majú polia vo formulári `required`.

### `getOneRelated()` – načítanie súvisiacej entity (vzťah 1:N)

**Laicky:** Rezervácia vie len číslo zvieraťa. `getAnimal()` podľa toho čísla dotiahne celé zviera, aby sme vedeli vypísať jeho meno.

**Odborne:**
- `getOneRelated(Animal::class)` zistí názov FK stĺpca z konvencie → `animalId`, vezme jeho hodnotu a vráti `Animal` s takým `id`.
- **Optimalizácia (riešenie problému N+1):** všetky rezervácie načítané jedným `getAll()` zdieľajú `ResultSet`.
  Pri prvom volaní `getAnimal()` framework zozbiera **všetky** `animalId` zo všetkých rezervácií a načíta zvieratá
  **jedným** dotazom `WHERE id IN (1, 2, 3)`. Ďalšie volania už len siahnu do pamäte. Bez toho by sa pre 100 rezervácií
  spravilo 100 dotazov.
- Funguje len na objekte načítanom z DB (inak výnimka „Related retrieval requires the entity to be hydrated…“).

---

## 8. HomeController

Súbor: `App/Controllers/HomeController.php`, namespace `App\Controllers`, `class HomeController extends BaseController`.

**Laicky:** Čašník pre úvodnú stránku a stránku Adopcie. Nič z databázy nenačítava, len ukáže pripravené stránky.

| Metóda | Požiadavka | Čo robí | Vráti |
|---|---|---|---|
| `authorize(Request $request, string $action): bool` | – | Volá ju framework pred každou akciou. Vracia `true` → všetko povolené. (Je tu nadbytočne, `BaseController` robí to isté.) | `bool` |
| `index(Request $request): Response` | GET `?c=home` alebo len `/` | `return $this->html();` – bez dát. Keďže sa nepovie meno view, použije sa `Home/index`. | `ViewResponse` |
| `adopcie(Request $request): Response` | GET `?c=home&a=adopcie` | `return $this->html();` → `Home/adopcie.view.php`. | `ViewResponse` |

**Prečo `index` existuje vždy?** `BaseController` ju má ako `abstract public function index(...)` – každý controller ju
**musí** implementovať (je to predvolená akcia, keď v URL nie je `a`).

### Home/index.view.php a Home/adopcie.view.php

**Laicky:** Statické stránky (zo Zadania 4/5) – filter a karty zvierat sú napísané „natvrdo“ v HTML, nie z databázy.
Filter je zatiaľ len na ukážku (tlačidlo „Filtrovať“ je `type="button"`, takže nič neodošle, odkazy `href="#"` nikam nevedú).

**Odborne – štruktúra:**
- `<section class="filtre" aria-labelledby="filtre-nadpis">` – sekcia s filtrom; `aria-labelledby` hovorí čítačke
  obrazovky, že názov sekcie je prvok s `id="filtre-nadpis"` (`<h2>`).
- `<form>` bez `action` a `method` – keby sa odoslal, šiel by GET na tú istú stránku.
- `<input type="text" placeholder="..." aria-label="...">` – `placeholder` = šedý text v prázdnom poli,
  `aria-label` = popis pre nevidiacich (pole nemá viditeľný `<label>`).
- `<button type="reset">` – vymaže vyplnené polia formulára.
- `<article class="karta">` – samostatná jednotka obsahu (jedna karta zvieraťa).
- `adopcie.view.php` má navyše `<div class="rozlozenie">` = mriežka s bočným panelom (`<aside>`) a zoznamom vpravo.

---

## 9. Animal – zvieratá (Zadanie 6)

### 9.1 Model `App/Models/Animal.php`

```php
class Animal extends Model
{
    protected static ?array $fillable = ['name', 'species', 'age', 'location'];
    protected ?int $id = null;
    protected string $name = '';
    protected string $species = '';
    protected int $age = 0;
    protected string $location = '';
    // gettery a settery ...
}
```

**Laicky:** Popis toho, ako vyzerá jedno zvieratko – má číslo, meno, druh, vek a mesto.
`$fillable` je zoznam vecí, ktoré smie používateľ vyplniť vo formulári.

**Odborne:**
- `extends Model` – zdedí všetky ORM metódy (`getAll`, `getOne`, `save`, `delete`, …).
- `protected` – k vlastnostiam sa nedá pristúpiť zvonku (`$animal->name` nefunguje), iba cez **gettery/settery**
  (zapuzdrenie / enkapsulácia). Framework k nim má prístup, lebo kód je v rodičovskej triede `Model`.
- `protected static ?array $fillable` – `static` = patrí triede, nie objektu; `?array` = pole alebo `null`.
- `?int $id = null` – otáznik = **nullable** typ. Nové zviera ešte ID nemá (pridelí ho DB pri INSERT).
- Ostatné vlastnosti majú predvolené hodnoty (`''`, `0`), aby prázdny formulár pre nové zviera mal čo zobraziť.
- Gettery: `getId(): ?int`, `getName(): string`, `getSpecies(): string`, `getAge(): int`, `getLocation(): string`.
- Settery: `setName(string $name): void` atď. – `void` = nič nevracia.

### 9.2 Controller `App/Controllers/AnimalController.php`

#### `authorize(Request $request, string $action): bool`
- **Laicky:** „Smie to tento človek urobiť?“ – vždy áno.
- **Odborne:** Framework ju zavolá pred akciou s názvom akcie (`'index'`, `'save'`, …). `true` = povolené,
  `false` = 403 alebo presmerovanie na login. Rovnako ako v `HomeController` je nadbytočná (rodič vracia `true`).

#### `index(Request $request): Response` – **R**ead (zoznam)
```php
return $this->html(['animals' => Animal::getAll()]);
```
- **Laicky:** „Ukáž mi všetky zvieratá.“ Čašník si vypýta zo skladu všetky zvieratá a dá ich na tanier.
- **Odborne:**
  - **Požiadavka:** GET `?c=animal` (odkaz v menu „🐾 Zvieratá“). Parameter `$request` sa tu nepoužíva, ale
    framework ho odovzdáva každej akcii.
  - `Animal::getAll()` – statické volanie (`::`), vykoná `SELECT ... FROM animals`, vráti `Animal[]`.
  - `$this->html([...])` – vytvorí `ViewResponse`; view sa odvodí z controllera a akcie → `Views/Animal/index.view.php`.
    Kľúč `'animals'` sa vo view stane premennou `$animals`.
  - **Vráti** `ViewResponse` (potomok `Response`) → HTTP 200 s HTML.

#### `add(Request $request): Response` – formulár na **C**reate
```php
return $this->html(['animal' => new Animal()]);
```
- **Laicky:** „Daj mi prázdny formulár na nové zviera.“
- **Odborne:**
  - **Požiadavka:** GET `?c=animal&a=add` (tlačidlo „+ Pridať zviera“).
  - `new Animal()` – prázdny objekt (`id = null`, `name = ''`, `age = 0`). Posiela sa preto, aby `form.view.php`
    mohol volať `$animal->getName()` rovnako pri pridávaní aj úprave – **jeden formulár na oboje**.
  - Vykreslí `Views/Animal/add.view.php`.

#### `edit(Request $request): Response` – formulár na **U**pdate
```php
return $this->html(['animal' => $this->findAnimal($request)]);
```
- **Laicky:** „Daj mi formulár vyplnený údajmi zvieraťa č. 2.“
- **Odborne:**
  - **Požiadavka:** GET `?c=animal&a=edit&id=2` (tlačidlo „Upraviť“ – je to odkaz `<a>`, lebo len zobrazuje, nič nemení).
  - `findAnimal($request)` načíta zviera podľa `id` z URL, alebo vyhodí 404.
  - Vykreslí `Views/Animal/edit.view.php` s vyplneným formulárom.

#### `save(Request $request): Response` – uloženie (**C**reate aj **U**pdate)
```php
if (!$request->isPost()) {
    throw new HttpException(405);
}
$animal = (int)$request->value('id') > 0 ? $this->findAnimal($request) : new Animal();
$animal->setFromRequest($request);
$animal->save();
return $this->redirect($this->url('animal.index'));
```
- **Laicky:** „Ulož, čo som vyplnil.“ Ak formulár mal číslo zvieraťa, upraví existujúce; ak nie, vytvorí nové.
  Potom ťa pošle späť na zoznam, kde vidíš aktuálny stav.
- **Odborne:**
  - **Požiadavka:** POST `?c=animal&a=save` (odoslanie formulára). Telo obsahuje `id`, `name`, `species`, `age`, `location`.
  - `isPost()` – ak by niekto adresu otvoril cez GET, dostane **405 Method Not Allowed**. Zmena dát má ísť len cez POST.
  - `(int)$request->value('id')` – skryté pole `id` je pri novom zvierati prázdne `""` → `(int)"" = 0`; pri úprave `"2"` → `2`.
  - Ternárny operátor `podmienka ? A : B`: `> 0` → načítaj existujúce (`findAnimal`), inak `new Animal()`.
  - `setFromRequest($request)` – naplní vlastnosti z POST (len tie z `$fillable`, nikdy nie `id`).
  - `save()` – INSERT alebo UPDATE (viď kap. 7).
  - `redirect(...)` – **vzor Post/Redirect/Get (PRG)**: po POST presmerujeme na GET zoznam. Keď potom používateľ
    stlačí F5, obnoví sa zoznam, **nie** opätovné odoslanie formulára (nevznikne duplicitné zviera).
  - **Vráti** `RedirectResponse` (HTTP 301 + hlavička `Location: ?c=animal`).

#### `delete(Request $request): Response` – **D**elete
```php
if (!$request->isPost()) {
    throw new HttpException(405);
}
$this->findAnimal($request)->delete();
return $this->redirect($this->url('animal.index'));
```
- **Laicky:** „Zmaž toto zviera“ a vráť ma na zoznam.
- **Odborne:**
  - **Požiadavka:** POST `?c=animal&a=delete`, v tele skryté pole `id`.
  - Prečo POST a nie odkaz? GET požiadavky majú byť **bezpečné** (nemeniť dáta) – prehliadač, vyhľadávač alebo
    „prednačítanie odkazov“ by inak mohli niečo zmazať len tým, že odkaz otvoria.
  - `findAnimal(...)->delete()` – reťazenie: najprv načíta (alebo 404), potom `DELETE FROM animals WHERE id = ?`.
  - Vďaka `ON DELETE CASCADE` DB zmaže aj rezervácie tohto zvieraťa.
  - **Vráti** `RedirectResponse` na zoznam.

#### `findAnimal(Request $request): Animal` – súkromná pomocná metóda
```php
$animal = Animal::getOne((int)$request->value('id'));
if ($animal === null) {
    throw new HttpException(404, 'Zviera neexistuje.');
}
return $animal;
```
- **Laicky:** „Nájdi zviera s týmto číslom, a keď neexistuje, povedz 404.“ Aby sme to nepísali 3× (edit, save, delete).
- **Odborne:** `private` – nedá sa zavolať z URL (Router volá len verejné metódy) ani zvonku. Návratový typ je
  `Animal` (nie `?Animal`) – vďaka výnimke metóda **nikdy** nevráti `null`, volajúci kód to nemusí kontrolovať.

### 9.3 Pohľady `App/Views/Animal/`

Na začiatku každého view sú komentáre ako:
```php
/** @var \App\Models\Animal[] $animals */
/** @var Framework\Support\LinkGenerator $link */
```
**Laicky:** Poznámka pre editor (PhpStorm), aký typ premenná má – aby ti napovedal metódy.
**Odborne:** PHPDoc anotácie `@var`; na beh programu nemajú vplyv. Premenné sú reálne vytvorené cez `extract()` vo `ViewResponse`.

#### `index.view.php` – zoznam
```php
<a href="<?= $link->url('animal.add') ?>" class="tlacidlo">+ Pridať zviera</a>

<div class="zoznam">
    <?php foreach ($animals as $animal) { ?>
        <article class="karta">
            <div class="karta-vrch"><span class="odznak"><?= e($animal->getSpecies()) ?></span></div>
            <h3><?= e($animal->getName()) ?></h3>
            <p class="info">Vek: <?= $animal->getAge() ?> · <?= e($animal->getLocation()) ?></p>
            <div class="karta-akcie">
                <a href="<?= $link->url('animal.edit', ['id' => $animal->getId()]) ?>" ...>Upraviť</a>
                <form method="post" action="<?= $link->url('animal.delete') ?>">
                    <input type="hidden" name="id" value="<?= $animal->getId() ?>">
                    <button type="submit" ...>Zmazať</button>
                </form>
            </div>
        </article>
    <?php } ?>
</div>
```
- **Laicky:** Pre každé zviera nakresli jednu kartu s druhom, menom, vekom, mestom a dvomi tlačidlami.
- **Odborne:**
  - `foreach ($animals as $animal) { ... }` – cyklus cez pole; HTML medzi `{ ?>` a `<?php }` sa vypíše pre každé zviera.
  - `<?= ... ?>` = skratka pre `<?php echo ... ?>`.
  - **Upraviť** = odkaz (GET) s `id` v URL. **Zmazať** = malý formulár (POST) so skrytým `id` – kvôli bezpečnosti (viď `delete`).

#### `form.view.php` – spoločný formulár
```php
<form method="post" action="<?= $link->url('animal.save') ?>" class="formular">
    <input type="hidden" name="id" value="<?= $animal->getId() ?>">
    <label for="name">Meno</label>
    <input type="text" name="name" id="name" value="<?= e($animal->getName()) ?>" required>
    ...
    <input type="number" name="age" id="age" min="0" value="<?= $animal->getAge() ?>" required>
    ...
    <button type="submit" class="tlacidlo">Uložiť</button>
    <a href="<?= $link->url('animal.index') ?>" class="tlacidlo tlacidlo-svetle">Späť</a>
</form>
```
- **Laicky:** Jeden formulár na pridanie aj úpravu. Pri pridávaní sú polia prázdne, pri úprave predvyplnené.
- **Odborne:**
  - `method="post"` + `action="?c=animal&a=save"` – kam a ako sa dáta pošlú.
  - `type="hidden" name="id"` – neviditeľné pole. Nové zviera: `value=""`, úprava: `value="2"`. Podľa neho `save()` rozozná INSERT/UPDATE.
  - **`name="..."`** je kľúč, pod ktorým hodnota príde do `$_POST` → musí sa zhodovať s vlastnosťou modelu a s `$fillable`.
  - `id="..."` + `<label for="...">` – prepojenie popisu s poľom (klik na popis = kurzor do poľa, prístupnosť).
  - `type="number" min="0"` – prehliadač pustí len čísla ≥ 0. `required` – pole sa musí vyplniť (kontrola v prehliadači).
  - `value="<?= e(...) ?>"` – `e()` aj tu, lebo úvodzovka v mene by inak „rozbila“ atribút.

#### `add.view.php` / `edit.view.php`
```php
<div class="nadpis-stranky"> <p>Správa zvierat</p> <h1>Pridanie nového zvieraťa</h1> </div>
<?php require 'form.view.php' ?>
```
- **Laicky:** Nadpis + vložený spoločný formulár. Líšia sa len nadpisom.
- **Odborne:** `require 'form.view.php'` vloží súbor na to miesto; má prístup k tým istým premenným (`$animal`, `$link`).
  Princíp **DRY** (Don't Repeat Yourself) – formulár je napísaný raz.

---

## 10. Reservation – rezervácie (Zadanie 7)

**Laicky:** Návštevník si vyberie zvieratko, napíše meno, deň a hodinu. Ak je to zvieratko v tú hodinu už
zarezervované niekým iným, appka povie „vyber si iný termín“. Iné zvieratko v rovnakom čase ísť môže.

### 10.1 Model `App/Models/Reservation.php`

```php
class Reservation extends Model
{
    public const TIMES = ['09:00', '10:00', ..., '16:00'];
    protected static ?array $fillable = ['animalId', 'name', 'reservationDate', 'reservationTime'];
    protected ?int $id = null;
    protected ?int $animalId = null;
    protected string $name = '';
    protected string $reservationDate = '';
    protected string $reservationTime = '';
    ...
}
```

| Prvok | Laicky | Odborne |
|---|---|---|
| `const TIMES` | Ponuka hodín, ktoré sa dajú vybrať. | Verejná konštanta triedy; vo view sa číta `\App\Models\Reservation::TIMES` a generuje `<option>`. Pevné hodiny = zmysluplná kontrola kolízií (nedá sa rezervovať 10:00 a 10:01). |
| `$animalId` | Číslo zvieraťa, ku ktorému rezervácia patrí. | **Cudzí kľúč** (FK). `?int` – nová rezervácia ho ešte nemá. Je vo `$fillable`, lebo sa vyberá vo formulári (úprava prepojenia). |
| `$name` | Kto rezervoval. | `string`, `varchar(100)`. |
| `$reservationDate` | Deň. | `string` vo formáte `YYYY-MM-DD` (tak ho posiela `<input type="date">` aj vracia DB). |
| `$reservationTime` | Hodina. | `string`; z formulára príde `10:00`, z DB `10:00:00`. |

#### `isTermTaken(): bool`
```php
return self::getCount(
    '`animalId` = ? AND `reservationDate` = ? AND `reservationTime` = ? AND `id` <> ?',
    [$this->animalId, $this->reservationDate, $this->reservationTime, (int)$this->id]
) > 0;
```
- **Laicky:** „Je toto zvieratko v tento deň a hodinu už obsadené *niekým iným*?“
- **Odborne:**
  - `self::getCount(...)` – ORM metóda, SQL: `SELECT COUNT(*) FROM reservations WHERE animalId = ? AND ... AND id <> ?`.
  - `?` – zástupné znaky prepared statementu, hodnoty idú v poli v rovnakom poradí.
  - `id <> ?` (≠) – vylúči **samu seba**. Keď upravuješ rezerváciu a termín nemeníš, nesmie sa „zraziť“ sama so sebou.
    Pri novej rezervácii je `id = null` → `(int)null = 0` → žiadna rezervácia nemá id 0, nevylúči sa nič.
  - MariaDB pri porovnaní `time` stĺpca s reťazcom `'10:00'` prevedie reťazec na čas `10:00:00`, takže sa zhodujú.
  - Vracia `true`, ak počet > 0.
  - Je v modeli (nie v controlleri), lebo je to **pravidlo o dátach** – patrí k entite.

#### `getAnimal(): ?Animal`
```php
return $this->getOneRelated(Animal::class);
```
- **Laicky:** Z čísla zvieraťa dotiahne celé zvieratko (aby sme vedeli jeho meno).
- **Odborne:** Strana **N → 1** vzťahu. `Animal::class` je reťazec `'App\Models\Animal'`. FK stĺpec sa odvodí konvenciou (`animalId`).
  Vracia `?Animal` – teoreticky `null`, ak by zviera neexistovalo. Viď kap. 7 (optimalizácia `IN (...)`).

#### `getReservationTime(): string`
```php
return substr($this->reservationTime, 0, 5);
```
- **Laicky:** Z `10:00:00` urobí `10:00`, aby to pekne vyzeralo a sedelo s ponukou hodín.
- **Odborne:** `substr($text, 0, 5)` = prvých 5 znakov. Potrebné aj pre `selected` vo formulári (porovnanie `'10:00' === '10:00'`).

Ostatné gettery/settery (`getId`, `getAnimalId`/`setAnimalId`, `getName`/`setName`, `getReservationDate`/`set...`, `setReservationTime`)
fungujú rovnako ako pri `Animal`.

### 10.2 Controller `App/Controllers/ReservationController.php`

Nemá `authorize()` – použije sa zdedená z `BaseController` (vracia `true`). Funguje rovnako ako `AnimalController`, rozdiely:

#### `index(Request $request): Response`
```php
return $this->html([
    'reservations' => Reservation::getAll(orderBy: '`reservationDate`, `reservationTime`')
]);
```
- **Laicky:** Ukáž všetky rezervácie od najskoršej.
- **Odborne:** GET `?c=reservation`. `orderBy:` je **pomenovaný argument** (PHP 8) – preskočí `$whereClause` a `$whereParams`
  a nastaví rovno `$orderBy`. SQL: `SELECT ... FROM reservations ORDER BY reservationDate, reservationTime`.
  Spätné úvodzovky `` ` `` ohraničujú názov stĺpca v MySQL/MariaDB.

#### `add(Request $request): Response`
```php
return $this->html(['reservation' => new Reservation(), 'animals' => Animal::getAll()]);
```
- **Laicky:** Prázdny formulár + zoznam všetkých zvierat do výberu.
- **Odborne:** GET `?c=reservation&a=add`. Posiela **dve** premenné: `$reservation` a `$animals` (pre `<select>`).

#### `edit(Request $request): Response`
- GET `?c=reservation&a=edit&id=3`. Načíta rezerváciu (`findReservation`, alebo 404) + všetky zvieratá.
  Vo formulári bude predvybraté aktuálne zviera a čas – tým sa **upravuje prepojenie** na pôvodnú entitu.

#### `save(Request $request): Response`
```php
if (!$request->isPost()) { throw new HttpException(405); }
if (Animal::getOne((int)$request->value('animalId')) === null) {
    throw new HttpException(400, 'Vybrané zviera neexistuje.');
}
$reservation = (int)$request->value('id') > 0 ? $this->findReservation($request) : new Reservation();
$reservation->setFromRequest($request);

if ($reservation->isTermTaken()) {
    return $this->html([
        'reservation' => $reservation,
        'animals' => Animal::getAll(),
        'error' => 'Toto zviera je na zvolený dátum a čas už rezervované. Vyberte iný termín.',
    ], $reservation->getId() === null ? 'add' : 'edit');
}
$reservation->save();
return $this->redirect($this->url('reservation.index'));
```
- **Laicky:**
  1. Musí to byť odoslaný formulár.
  2. Vybrané zviera musí existovať.
  3. Nová alebo existujúca rezervácia? Naplň ju z formulára.
  4. Je termín obsadený? → ukáž formulár znova s červenou hláškou (vyplnené údaje ostanú).
  5. Inak ulož a choď na zoznam.
- **Odborne:**
  - POST `?c=reservation&a=save`, telo: `id`, `animalId`, `name`, `reservationDate`, `reservationTime`.
  - Kontrola zvieraťa → **400 Bad Request** namiesto škaredej DB chyby z cudzieho kľúča (napr. keď niekto podvrhne `animalId=999`).
  - Pri obsadenom termíne sa **neukladá** a **nepresmerúva** – vráti `ViewResponse` s druhým parametrom `'add'`/`'edit'`
    → framework z toho spraví `Reservation/add` alebo `Reservation/edit`. Objekt `$reservation` už má údaje z formulára,
    preto sú polia predvyplnené. Premenná `$error` sa zobrazí vo `form.view.php`.
  - `$reservation->getId() === null` – nová rezervácia ešte nemá ID → view `add`, inak `edit`.
  - Úspech → **PRG** presmerovanie na zoznam.

#### `delete(Request $request): Response` a `findReservation(Request $request): Reservation`
- Rovnaké ako pri zvieratách: POST + `id` → `findReservation` (alebo 404) → `delete()` → presmerovanie.

### 10.3 Pohľady `App/Views/Reservation/`

#### `index.view.php`
```php
<?php foreach ($reservations as $reservation) { ?>
    <?php $animal = $reservation->getAnimal(); ?>
    <article class="karta">
        <div class="karta-vrch"><span class="odznak"><?= e($animal?->getName() ?? '') ?></span></div>
        <h3><?= e(date('d.m.Y', strtotime($reservation->getReservationDate()))) ?>
            o <?= e($reservation->getReservationTime()) ?></h3>
        <p class="info">Rezervoval/a: <?= e($reservation->getName()) ?></p>
        ... Upraviť / Zmazať ako pri zvieratách ...
```
- **Laicky:** Karta s menom zvieraťa, dátumom v slovenskom tvare (05.12.2026), hodinou a menom toho, kto rezervoval.
- **Odborne:**
  - `$reservation->getAnimal()` – **zobrazenie prepojenia** (1:N) – meno zvieraťa cez ORM vzťah.
  - `$animal?->getName()` – **nullsafe operátor** `?->`: ak je `$animal` `null`, nezavolá metódu a vráti `null` (nespadne).
  - `?? ''` – **null coalescing**: ak je vľavo `null`, použi `''`.
  - `strtotime('2026-12-05')` prevedie text na časovú pečiatku (sekundy od 1970), `date('d.m.Y', ...)` ju naformátuje → `05.12.2026`.

#### `form.view.php`
```php
<?php if (!empty($error)) { ?>
    <p class="chyba"><?= e($error) ?></p>
<?php } ?>
<form method="post" action="<?= $link->url('reservation.save') ?>" class="formular">
    <input type="hidden" name="id" value="<?= $reservation->getId() ?>">
    <select name="animalId" id="animalId" required>
        <?php foreach ($animals as $animal) { ?>
            <option value="<?= $animal->getId() ?>" <?= $animal->getId() === $reservation->getAnimalId() ? 'selected' : '' ?>>
                <?= e($animal->getName()) ?> (<?= e($animal->getSpecies()) ?>)
            </option>
        <?php } ?>
    </select>
    <input type="text" name="name" ...>
    <input type="date" name="reservationDate" ...>
    <select name="reservationTime" ...>
        <?php foreach (\App\Models\Reservation::TIMES as $time) { ?>
            <option value="<?= $time ?>" <?= $time === $reservation->getReservationTime() ? 'selected' : '' ?>><?= $time ?></option>
        <?php } ?>
    </select>
    ...
```
- **Laicky:** Hore prípadná červená chyba. Potom výber zvieraťa zo zoznamu, meno, kalendár na dátum a výber hodiny.
  Pri úprave je vybraté to, čo už bolo uložené.
- **Odborne:**
  - `!empty($error)` – `$error` existuje len pri obsadenom termíne; `empty()` nehlási chybu ani keď premenná neexistuje.
  - `<select name="animalId">` – do POST pošle `value` vybranej `<option>` = **ID zvieraťa** (nie meno). Takto sa nastavuje cudzí kľúč.
  - `selected` – predvybraná možnosť. `===` je **striktné porovnanie** (hodnota aj typ): `int 2 === int 2`.
    Pri novej rezervácii je `getAnimalId()` `null` → nič nie je `selected` → prehliadač vyberie prvú možnosť.
  - `<input type="date">` – prehliadač ukáže kalendár, odošle `YYYY-MM-DD`.
  - Čas je `<select>` z `TIMES` (nie voľné pole) – používateľ nemôže zadať nezmyselný čas.

#### `add.view.php` / `edit.view.php` – nadpis + `require 'form.view.php'`, ako pri zvieratách.

---

## 11. Layout – spoločná kostra stránky

Súbor: `App/Views/Layouts/root.layout.view.php`

```php
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= App\Configuration::APP_NAME ?></title>
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
</head>
<body>
<header class="hlavicka">
    <div class="kontajner">
        <a href="<?= $link->url('home.index') ?>" class="logo"><span class="logo-ikona">🐾</span> Útulok</a>
        <nav class="menu" aria-label="Hlavné menu">
            <a href="<?= $link->url('home.adopcie') ?>" class="tlacidlo">♡ Adoptuj</a>
            <a href="<?= $link->url('animal.index') ?>" class="tlacidlo tlacidlo-svetle">🐾 Zvieratá</a>
            <a href="<?= $link->url('reservation.index') ?>" class="tlacidlo tlacidlo-svetle">📅 Rezervácie</a>
            <a href="#" class="tlacidlo tlacidlo-svetle">✋ Dobrovoľník</a>
        </nav>
    </div>
</header>
<main class="kontajner">
    <?= $contentHTML ?>
</main>
<footer class="paticka">...</footer>
</body>
</html>
```

**Laicky:** Rám obrazu. Hlavička s logom a menu a pätička sú na každej stránke rovnaké; mení sa len stred (`$contentHTML`).

**Odborne:**
- `<!DOCTYPE html>` – prehliadač má použiť štandardný HTML5 režim.
- `<html lang="sk">` – jazyk stránky (čítačky, preklad, delenie slov).
- `<meta charset="UTF-8">` – kódovanie znakov (diakritika).
- `<meta name="viewport" ...>` – na mobile sa stránka nemá zmenšovať ako na desktope; bez neho by nefungovali `@media` pravidlá.
- `<link rel="stylesheet">` – pripojí CSS súbor.
- `<header>`, `<nav>`, `<main>`, `<footer>` – **sémantické značky** (hovoria, *čo* obsah je, nie ako vyzerá).
- `$contentHTML` – reťazec s vykresleným view (viď kap. 3, bod 7).
- `$link` a `$user` sú v layoute vždy dostupné; `$user` tu nepoužívame.
- „Dobrovoľník“ má `href="#"` – zatiaľ nikam nevedie.

---

## 12. HTML – slovník

| Značka / atribút | Laicky | Odborne |
|---|---|---|
| `<div>` | Krabica na zoskupenie vecí. | Blokový prvok bez významu, slúži na rozloženie (cez triedy CSS). |
| `<span>` | Malá krabička v riadku textu. | Riadkový (inline) prvok bez významu. |
| `<p>` | Odsek textu. | Paragraph. |
| `<h1>`–`<h3>` | Nadpisy (h1 najväčší). | Hierarchia nadpisov; na stránke má byť jeden `<h1>`. |
| `<a href="...">` | Odkaz – klik ťa niekam pošle. | Vytvorí GET požiadavku na adresu v `href`. |
| `<form method action>` | Formulár. | `method` = GET/POST, `action` = kam sa odošle. |
| `<input type="text/number/date/hidden">` | Políčko na vyplnenie. | `type` určuje druh vstupu; `hidden` je neviditeľné. |
| `<select>` + `<option>` | Rozbaľovací zoznam. | Odošle `value` vybranej možnosti; `selected` = predvybratá. |
| `<label for="x">` | Popis políčka. | Prepojený s `id="x"` poľa. |
| `<button type="submit">` | Tlačidlo „odoslať“. | Odošle formulár. `type="button"` neodošle nič, `type="reset"` vymaže polia. |
| `name="..."` | Pod akým menom sa hodnota pošle. | Kľúč v `$_POST` / `$_GET`. |
| `value="..."` | Čo je v poli vyplnené. | Počiatočná hodnota poľa. |
| `required` | Pole je povinné. | HTML5 validácia v prehliadači (dá sa obísť – preto aj kontroly na serveri). |
| `min="0"` | Najmenšie povolené číslo. | Validácia pre `type="number"`. |
| `placeholder` | Šedý napovedajúci text. | Zobrazí sa, kým je pole prázdne. |
| `class="..."` | Meno „štýlu“. | Prepája prvok s pravidlami v CSS (aj viac tried naraz: `class="tlacidlo tlacidlo-male"`). |
| `id="..."` | Jedinečné meno prvku. | Musí byť unikátne na stránke. |
| `<header>/<nav>/<main>/<footer>/<section>/<article>/<aside>` | Časti stránky: hlavička, menu, obsah, pätička, sekcia, samostatný článok, bočný panel. | Sémantické HTML5 – lepšie pre prístupnosť a SEO. |
| `aria-label`, `aria-labelledby` | Popis pre nevidiacich. | Atribúty prístupnosti (WAI-ARIA) pre čítačky obrazovky. |

---

## 13. CSS – celý style.css

**Laicky:** CSS hovorí, *ako* veci vyzerajú – farby, veľkosti, rozloženie. HTML hovorí, *čo* na stránke je.

**Odborne – zápis:** `selektor { vlastnosť: hodnota; }`
- `.trieda` – prvky s `class="trieda"`,
- `.a .b` – prvok `.b` **vnútri** `.a` (potomok),
- `a, b` – rovnaké pravidlo pre viac selektorov,
- `main`, `body`, `a` – podľa názvu značky.

### Základ (riadky 1–34)

| Pravidlo | Čo robí |
|---|---|
| `:root { --modra: #2563eb; ... }` | **CSS premenné** (custom properties). `:root` = celý dokument. Farbu definuješ raz a používaš `var(--modra)`. Keď ju zmeníš, zmení sa všade. `--modra` modrá, `--modra-svetla` bledomodrá, `--text` takmer čierna, `--text-seda` sivá, `--pozadie` sivobiele pozadie, `--ramik` farba rámikov, `--radius` zaoblenie rohov 14 px. |
| `* { box-sizing: border-box; }` | `*` = všetky prvky. Šírka prvku zahŕňa aj `padding` a `border` – ľahšie sa počíta rozloženie. |
| `body { margin: 0; font-family: ...; color; background; line-height: 1.5; }` | Zruší predvolený okraj prehliadača, nastaví písmo, farbu textu, pozadie a výšku riadku (1,5 × veľkosť písma). |
| `a { color: inherit; text-decoration: none; }` | Odkazy zdedia farbu rodiča a nie sú podčiarknuté. |
| `.kontajner { max-width: 1100px; margin: 0 auto; padding: 0 20px; }` | Obsah má najviac 1100 px a je vycentrovaný (`margin: 0 auto` = hore/dole 0, vľavo/vpravo automaticky rovnako). |

### Tlačidlá (36–58)

| Pravidlo | Čo robí |
|---|---|
| `.tlacidlo` | Modré tlačidlo: `display: inline-block` (správa sa ako slovo v riadku, ale dá sa mu dať padding), `padding: 10px 18px` (vnútorný okraj hore/dole 10, vľavo/vpravo 18), `border-radius: 10px` (zaoblené rohy), biely tučný text, `cursor: pointer` (ruka pri prejdení myšou). Funguje na `<a>` aj `<button>`, preto vyzerajú rovnako. |
| `.tlacidlo-svetle` | Variant: biele pozadie, modrý text, sivý rámik. Používa sa **spolu** s `.tlacidlo` – prepíše len farby. |
| `.tlacidlo-male` | Menšie tlačidlo (menší padding a písmo) – na kartách. |

### Hlavička (60–97)

| Pravidlo | Čo robí |
|---|---|
| `.hlavicka` | Biele pozadie, spodná čiara. |
| `.hlavicka .kontajner` | **Flexbox** – `display: flex` uloží deti vedľa seba; `align-items: center` vertikálne na stred; `justify-content: space-between` logo vľavo, menu vpravo; `gap: 16px` medzera. |
| `.logo` | Flex: ikonka a text vedľa seba, veľké tučné písmo. |
| `.logo-ikona` | Modrý štvorček 44 × 44 px so zaoblením, emoji v strede (flex + `align-items` + `justify-content: center`). |
| `.menu` | Flex – tlačidlá menu vedľa seba s medzerou 12 px. |

### Hero (99–145) – momentálne nepoužité

`.hero`, `.hero-box`, `.hero-spodok`, `.hero-odkazy`, `.stitok` – štýly pre veľký úvodný banner (gradient `linear-gradient(135deg, ...)`,
polopriehľadný box `rgba(255,255,255,0.85)`, štítky s `border-radius: 999px` = tvar „pilulky“). Žiadny view ich teraz nepoužíva –
ostali z predchádzajúcej verzie úvodnej stránky. Nič nepokazia, dajú sa zmazať.

### Hlavný obsah a nadpisy (147–166)

| Pravidlo | Čo robí |
|---|---|
| `main { padding: 24px 0 40px; }` | Odstup obsahu od hlavičky a pätičky (hore 24, vľavo/vpravo 0, dole 40). |
| `.nadpis-stranky p` | Malý modrý tučný „nadnadpis“ (napr. *Správa zvierat*). |
| `.nadpis-stranky h1` | Veľký nadpis 2.25 rem (`rem` = násobok základného písma, zvyčajne 16 px → 36 px). |
| `.nadpis-stranky .popis` | Sivý popis pod nadpisom. |

### Filtre (168–216) – úvodná stránka a Adopcie

| Pravidlo | Čo robí |
|---|---|
| `.filtre` | Biely box s rámikom a zaoblením. |
| `.filtre-hlavicka` | Flex: nadpis „Filtre“ vľavo, odkaz vpravo. |
| `.filtre-polia` | **CSS Grid** – `display: grid; grid-template-columns: repeat(4, 1fr)` = 4 rovnako široké stĺpce (`1fr` = jeden diel voľného miesta). |
| `.filtre input, .filtre select` | Polia bez rámika, sivé pozadie, zaoblené, na celú šírku stĺpca. |
| `.filtre-tlacidla` | Flex – tlačidlá vedľa seba. |

### Karty (218–267)

| Pravidlo | Čo robí |
|---|---|
| `.zoznam` | Grid s 3 stĺpcami – karty sa ukladajú do mriežky (zvieratá, rezervácie, úvod). |
| `.karta` | Biely box s rámikom, zaoblením a vnútorným okrajom. |
| `.karta-vrch` | Flex: odznak vľavo, srdiečko vpravo. |
| `.odznak` | Modrý text na bledomodrom pozadí v tvare pilulky (`border-radius: 999px`). Na zvieratách = druh, na rezerváciách = meno zvieraťa. |
| `.srdce` | Modré srdiečko (len na úvodných stránkach). |
| `.karta h3`, `.karta .info` | Meno/dátum a sivý riadok s detailmi. |
| `.karta-spodok` | Flex: mesto vľavo, tlačidlo Detail vpravo (statické stránky). |

### Správa zvierat a rezervácií – CRUD (269–323)

| Pravidlo | Čo robí |
|---|---|
| `.tlacidlo-cervene` | Červené tlačidlo „Zmazať“ (prepíše `background` a `border-color` z `.tlacidlo`). |
| `.karta-akcie` | Flex – Upraviť a Zmazať vedľa seba s medzerou 8 px. |
| `.karta-akcie form { margin: 0; }` | Formulár s tlačidlom Zmazať nemá pridávať okraj. |
| `.formular` | Flex v stĺpci (`flex-direction: column`) – popisy a polia pod sebou, `max-width: 480px`, biely box. |
| `.formular label` | Tučné popisy s odstupom nad nimi. |
| `.formular input, .formular select` | Rovnaký vzhľad polí ako vo filtroch (sivé, zaoblené). |
| `.chyba` | Červená hláška (bledočervené pozadie `#fee2e2`, tmavočervený text) pri obsadenom termíne. |
| `.formular-tlacidla` | Flex – Uložiť a Späť vedľa seba. |

### Stránka Adopcie (325–347)

| Pravidlo | Čo robí |
|---|---|
| `.rozlozenie` | Grid s 2 stĺpcami: `260px 1fr` = bočný panel 260 px, zvyšok zoznam. `align-items: start` – panel sa nenaťahuje do výšky. |
| `.rozlozenie .filtre-polia` | V bočnom paneli sú polia pod sebou (1 stĺpec). |
| `.rozlozenie .filtre-tlacidla` | Tlačidlá pod sebou (`flex-direction: column`). |
| `.rozlozenie .zoznam` | Vedľa panela sú karty len v 2 stĺpcoch. |

### Pätička (349–357)

`.paticka` – biele pozadie, horná čiara, centrovaný sivý menší text.

### Responzivita – `@media` (359–koniec)

**Laicky:** Na menšej obrazovke sa stránka prestaví, aby sa všetko zmestilo.

**Odborne:** `@media (max-width: 900px) { ... }` – pravidlá vnútri platia, len keď je okno **najviac** 900 px široké.
- **≤ 900 px (tablet):** filtre a karty v 2 stĺpcoch, na Adopciách panel nad zoznamom (`.rozlozenie` 1 stĺpec), tlačidlá filtra opäť vedľa seba.
- **≤ 600 px (mobil):** hlavička pod sebou (`flex-direction: column`), tlačidlá menu rovnomerne na celú šírku (`flex: 1`),
  menšie nadpisy, všetky mriežky v 1 stĺpci.

---

## 14. PHP syntax slovník

| Zápis | Laicky | Odborne |
|---|---|---|
| `<?php ... ?>` | Tu začína/končí PHP. | Všetko mimo sa pošle prehliadaču ako text/HTML. |
| `<?= $x ?>` | Vypíš hodnotu. | Skratka pre `<?php echo $x; ?>`. |
| `namespace App\Controllers;` | „Priezvisko“ triedy, aby sa nepomiešali triedy s rovnakým menom. | Menný priestor; zodpovedá priečinku (autoloading). |
| `use App\Models\Animal;` | „Budem používať triedu Animal.“ | Import – potom stačí písať `Animal` namiesto plného mena. |
| `class A extends B` | A je druh B, zdedí od neho všetko. | Dedičnosť. |
| `public / protected / private` | Kto k tomu smie. | Viditeľnosť: všetci / trieda a potomkovia / len táto trieda. |
| `function f(Request $r): Response` | Funkcia, ktorá dostane Request a vráti Response. | Typová deklarácia parametra a návratového typu. |
| `?int`, `?Animal` | Číslo alebo nič. | Nullable typ (`int|null`). |
| `void` | Nič nevracia. | Návratový typ bez hodnoty. |
| `$this->` | „Ja sám“ (tento objekt). | Odkaz na aktuálnu inštanciu. |
| `Animal::getAll()` | Spýtaj sa triedy, nie konkrétneho zvieraťa. | Volanie statickej metódy. |
| `self::`, `static::` | Táto trieda. | `self` = trieda, kde je kód napísaný; `static` = trieda, na ktorej sa metóda volala (neskoré statické viazanie). |
| `Animal::class` | Celé meno triedy ako text. | `'App\Models\Animal'`. |
| `const TIMES = [...]` | Nemenná hodnota. | Konštanta triedy. |
| `new Animal()` | Vyrob nové zviera. | Vytvorenie inštancie. |
| `[ 'a' => 1 ]` | Zoznam s menovkami. | Asociatívne pole. |
| `(int)$x` | Sprav z toho číslo. | Pretypovanie: `"2"` → `2`, `""` → `0`, `null` → `0`. |
| `a ? b : c` | Ak a, tak b, inak c. | Ternárny operátor. |
| `$x ?? 'y'` | Ak $x nie je, použi 'y'. | Null coalescing. |
| `$x?->metoda()` | Zavolaj, len ak $x existuje. | Nullsafe operátor (PHP 8). |
| `===`, `!==` | Presne rovnaké / rôzne. | Striktné porovnanie (hodnota **aj** typ). |
| `f(orderBy: '...')` | Nastav len tento parameter. | Pomenovaný argument (PHP 8). |
| `throw new HttpException(404)` | Stop, nastala chyba. | Vyhodenie výnimky – ukončí metódu, zachytí ju framework. |
| `foreach ($pole as $x) { }` | Pre každý prvok urob… | Cyklus cez pole. |
| `require 'subor.php'` | Vlož sem tento súbor. | Vloží a vykoná súbor; ak neexistuje, fatálna chyba. |
| `/** @var ... */`, `/** ... */` | Poznámka pre ľudí a editor. | PHPDoc komentáre – dokumentácia, na beh nemajú vplyv. |

---

## 15. HTTP

| Pojem | Laicky | Odborne |
|---|---|---|
| **GET** | „Ukáž mi.“ | Získanie dát, parametre v URL (`?c=animal&a=edit&id=2`). Nemá meniť dáta, dá sa uložiť do záložky. |
| **POST** | „Urob zmenu.“ | Odoslanie dát v tele požiadavky (formulár). Používame na `save` a `delete`. |
| **Post/Redirect/Get** | Po uložení ťa pošle na zoznam, aby F5 neuložil znova. | Po POST vrátime presmerovanie, prehliadač urobí GET. |
| **200 OK** | Všetko v poriadku. | Bežná stránka. |
| **301** | „Choď inam.“ | Presmerovanie (framework používa 301) + hlavička `Location`. |
| **400 Bad Request** | Poslal si nezmysel. | Napr. neexistujúce `animalId`. |
| **403 Forbidden** | Nemáš povolenie. | Keby `authorize()` vrátil `false`. |
| **404 Not Found** | Neexistuje. | Neexistujúci controller/akcia/záznam. |
| **405 Method Not Allowed** | Zlý spôsob. | `save`/`delete` cez GET. |
| **500** | Chyba na serveri. | Neošetrená výnimka (napr. chyba SQL). |

---

## 16. Bezpečnosť

| Hrozba | Laicky | Ako sa bránime |
|---|---|---|
| **XSS** (podstrčenie skriptu) | Niekto napíše do mena `<script>` a ten by sa spustil iným ľuďom. | Každý výpis cez `e()`. |
| **SQL injection** | Niekto napíše do poľa kus SQL a zmaže databázu. | ORM používa prepared statements (`?`), hodnoty nikdy nelepíme do SQL. `getAll`/`getCount` podmienky píšeme my, hodnoty idú cez pole parametrov. |
| **Mass assignment** | Niekto do formulára pridá pole navyše (napr. `id`) a prepíše, čo nemá. | `$fillable` – nastavia sa len povolené vlastnosti; `id` nikdy. |
| **Zmena dát cez odkaz** | Otvorenie odkazu by niečo zmazalo. | `save` a `delete` len cez POST (inak 405). |
| **Neexistujúce záznamy** | Niekto zadá `id=999`. | `findAnimal`/`findReservation` → 404, kontrola `animalId` → 400. |
| **Dvojitá rezervácia** | Dvaja si zarezervujú to isté. | `isTermTaken()` v PHP + `UNIQUE KEY` v databáze. |
| **Neplatné odkazy v DB** | Rezervácia na neexistujúce zviera. | Cudzí kľúč + `ON DELETE CASCADE`. |
| **Prístup k súborom** | Stiahnutie `Configuration.php` s heslom. | Webserver servíruje len `public/`. |

---

## 17. Prehľad všetkých URL

| Adresa | Metóda | Controller → akcia | Čo urobí |
|---|---|---|---|
| `/` alebo `?c=home` | GET | `HomeController::index` | Úvodná stránka |
| `?c=home&a=adopcie` | GET | `HomeController::adopcie` | Stránka Adopcie |
| `?c=animal` | GET | `AnimalController::index` | Zoznam zvierat |
| `?c=animal&a=add` | GET | `AnimalController::add` | Formulár nového zvieraťa |
| `?c=animal&a=edit&id=N` | GET | `AnimalController::edit` | Formulár úpravy |
| `?c=animal&a=save` | POST | `AnimalController::save` | Uloží (nové / úprava) → presmeruje na zoznam |
| `?c=animal&a=delete` | POST | `AnimalController::delete` | Zmaže → presmeruje na zoznam |
| `?c=reservation` | GET | `ReservationController::index` | Zoznam rezervácií |
| `?c=reservation&a=add` | GET | `ReservationController::add` | Formulár novej rezervácie |
| `?c=reservation&a=edit&id=N` | GET | `ReservationController::edit` | Formulár úpravy |
| `?c=reservation&a=save` | POST | `ReservationController::save` | Uloží, alebo pri obsadenom termíne ukáže chybu |
| `?c=reservation&a=delete` | POST | `ReservationController::delete` | Zmaže → presmeruje na zoznam |
| `http://localhost:8080` | – | Adminer | Správa databázy |

---

## 18. Otázky na obhajobu

**Kde je v projekte Model, View a Controller?**
`App/Models`, `App/Views`, `App/Controllers` – pozri kap. 1 a 2.

**Ako framework vie, ktorý controller zavolať?**
Z URL parametrov `c` a `a`: `?c=animal&a=edit` → `App\Controllers\AnimalController::edit()`. Bez `c` → `Home`, bez `a` → `index` (kap. 3).

**Čo vracia akcia controllera?**
Vždy objekt `Response` – `html()` vracia `ViewResponse` (vykreslí view), `redirect()` vracia `RedirectResponse` (presmerovanie).

**Ako sa dostanú dáta z controllera do view?**
Cez pole v `$this->html(['animals' => ...])` – kľúč sa vo view stane premennou `$animals`.

**Ako funguje ORM? Kde píšete SQL?**
SQL nepíšeme (okrem DDL skriptov). `Animal::getAll()`, `getOne()`, `save()`, `delete()` zdedené z `Framework\Core\Model` generujú SQL samé;
tabuľka sa odvodí z názvu triedy (`Animal` → `animals`), stĺpce z vlastností.

**Ako `save()` rozozná pridanie od úpravy?**
Objekt načítaný z DB má uložené `_dbId` → UPDATE; nový objekt (`new Animal()`) → INSERT. V controlleri o tom rozhoduje skryté pole `id`.

**Na čo je `$fillable`?**
Zoznam vlastností, ktoré `setFromRequest()` smie nastaviť z formulára – ochrana proti mass assignment. Framework ho vyžaduje (`MODEL_REQUIRE_FILLABLE`).

**Aký vzťah je medzi entitami a ako je zabezpečený?**
1:N – jedno zviera má veľa rezervácií. V tabuľke `reservations` je stĺpec `animalId` s **FOREIGN KEY** na `animals(id)`, `ON DELETE CASCADE`.
V PHP `Reservation::getAnimal()` cez `getOneRelated(Animal::class)`.

**Ako sa zobrazuje a upravuje prepojenie?**
Zobrazenie: meno zvieraťa na karte rezervácie (`getAnimal()`). Úprava: `<select name="animalId">` vo formulári rezervácie s predvybratým zvieraťom.

**Ako ste zabránili dvojitej rezervácii?**
`Reservation::isTermTaken()` – `getCount` s podmienkou zviera + dátum + čas a `id <> vlastné id`. Ak je obsadené, formulár sa zobrazí s chybou.
Druhá poistka je `UNIQUE KEY` v databáze.

**Prečo sa maže cez formulár a nie cez odkaz?**
GET nemá meniť dáta; mazanie je POST, inak 405.

**Prečo po uložení presmerovanie?**
Post/Redirect/Get – F5 neodošle formulár znova a používateľ hneď vidí aktuálny stav.

**Prečo `e()`?**
Ochrana proti XSS – HTML znaky v dátach od používateľa sa vypíšu ako text.

**Ako sa vytvorí databáza?**
Docker pri prvom štarte MariaDB spustí skripty z `docker/sql` (namapované do `/docker-entrypoint-initdb.d`) v abecednom poradí.

---

## 19. JavaScript – filtrovanie a triedenie zvierat (Zadanie 8)

**Laicky:** Na stránke *Zvieratá* je nad kartami panel. Keď píšeš do políčka, vyberieš druh alebo spôsob triedenia, karty sa okamžite (bez obnovenia stránky) skryjú/zoradia a pod panelom sa ukáže „Zobrazené: X z Y“. Tlačidlo *Zrušiť filter* vráti všetko späť.

**Súbory:**
- `public/js/zvierata.js` – samotný JavaScript (≈ 65 riadkov kódu bez komentárov a prázdnych riadkov, žiadna knižnica).
- `App/Views/Layouts/root.layout.view.php` – `<script src="<?= $link->asset('js/zvierata.js') ?>" defer>`; `defer` = skript sa spustí až keď je HTML načítané. `$link->asset()` (z frameworku) vytvorí cestu k súboru v `public`.
- `App/Views/Animal/index.view.php` – panel filtrov (`#hladat`, `#druh`, `#triedit`, `#zrusit`), počítadlo `#pocet`, hláška `#ziadne` a na každej karte `data-*` atribúty (`data-name`, `data-species`, `data-age`, `data-location`) – odtiaľ JS číta údaje.
- `public/css/style.css` – sekcia „Panel filtrov zvierat“.

**Odborne – trieda `AnimalList`:**

| Metóda | Čo robí |
|---|---|
| `constructor(list)` | uloží si kontajner `#zoznam-zvierat`, všetky `.karta` (`querySelectorAll` → `Array.from`) a prvky panela (`getElementById`) |
| `fillSpecies()` | z `card.dataset.species` urobí zoznam bez duplicít (`new Set`), zoradí ho a pre každý druh vytvorí `<option>` cez `document.createElement` + `appendChild` – druhy sa teda neopisujú ručne, berú sa z DB |
| `bindEvents()` | `addEventListener`: `input` na políčku (reaguje na každé písmeno), `change` na oboch selectoch, `click` na tlačidle Zrušiť |
| `matches(card)` | vráti `true`, ak meno alebo mesto obsahuje hľadaný text (bez ohľadu na veľké/malé písmená) a druh sedí (alebo je „Všetky druhy“) |
| `sortCards(cards)` | `Array.sort` podľa veku (čísla sa odčítajú) alebo podľa mena |
| `update()` | vyfiltruje a zoradí karty, nevyhovujúce skryje (`style.display = 'none'`), vyhovujúce presunie v DOM v novom poradí (`appendChild` existujúceho prvku ho presunie), vypíše počet a prípadne ukáže „Žiadne zviera nevyhovuje filtru“ |
| `reset()` | vyprázdni políčka a zavolá `update()` |

- Funkcia `compareText(a, b)` – `localeCompare(b, 'sk')` porovná texty podľa slovenskej abecedy (aby „Č“ nebolo až za „Z“).
- `DOMContentLoaded` – po načítaní stránky sa vytvorí objekt `AnimalList`. Skript je v layoute, teda na každej stránke, ale ak `#zoznam-zvierat` neexistuje, hneď skončí (`return`), takže ostatné stránky neovplyvní.
- Dáta sa nemenia v databáze – JS mení iba to, čo je zobrazené. CRUD (pridať/upraviť/zmazať) funguje ďalej cez PHP ako predtým.

**Na obhajobu:** *Kde je práca s DOM?* – `querySelectorAll`, `getElementById`, `createElement`, `appendChild`, `dataset`, `style.display`, `textContent`, `hidden`. *Kde sú udalosti?* – `input`, `change`, `click`, `DOMContentLoaded`.
