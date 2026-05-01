# AI Log – SalesAutopilot mini integration

Ez a dokumentum a fejlesztés során használt AI eszközökből származó fontosabb beszélgetéseket és döntési pontokat tartalmazza.

Nem minden interakció szerepel benne, csak a lényegesebb technikai irányváltások és hibajavítások.

---

## 1. Refaktorálás – PHPStorm AI Assistant

A kezdeti verzióban minden logika az index.php-ben volt (routing, API hívás, filter, sort).

A PHPStorm AI Assistant segítségével átalakítottam a struktúrát:
- külön AppService került bevezetésre
- routing logika külön lett választva (FastRoute alapokon)
- controller jellegű index.php vékonyabb lett

Cél: felelősségek szétválasztása és átláthatóbb kód.

---

## 2. UI / CSS fejlesztés – ChatGPT

A felhasználói felület alap CSS-e egyszerű volt, ezért ChatGPT segítségével:
- filter-bar layout (bal/jobb elosztás)
- modern table design (border, hover, spacing)
- badge UI (active/inactive státusz)
- egységes gomb design (reset / submit / back link)

Cél: “mini SaaS admin panel” kinézet elérése.

---

## 3. Bugfixek – PHPStorm AI Assistant

PHPStorm AI Assistant segítségével javított hibák:
- `static closure + $this` hiba usort-nál
- Composer autoload namespace probléma (Service\AppService nem található)
- routing hibák Apache / rewrite miatt

A hibák nagy része namespace vagy scope problémából adódott.

---

## 4. API / SalesAutopilot ismeretlen rész

A SalesAutopilot API kulcs generálás és autentikáció kapcsán:
- SAPI chatrobotot használtam
- dokumentáció hiányos részeit pontosítottam vele
- tisztáztam az access-token endpoint működését

---

## 5. Apache / .htaccess konfiguráció – ChatGPT

A routing működéséhez szükség volt Apache rewrite szabályokra (.htaccess), mivel az alkalmazás front controller pattern-t használ (index.php kezeli az összes route-ot).

ChatGPT segítségével pontosította, hogy milyen Apache mod_rewrite beállítás szükséges Docker környezetben

## Összegzés

Az AI eszközöket főként:
- architektúra refaktorálásra
- UI fejlesztésre
- hibakeresésre
  használtam.

A legtöbb esetben az AI irányt adott, de a végső implementációt manuálisan pontosítottam.