# Domácí úkol 9 - PHP Entity pro katalog produktů

## Popis projektu

Tento projekt obsahuje **2 PHP entity** pro katalog produktů s použitím ORM (Doctrine):

### 1. **Produkt.php**
Entita reprezentující produkt v katalogu (zaměřeno na čokoládu, protože... proč ne?)

**Atributy (9 kusů, 7 datových typů):**
- `id` - **int** (primární klíč)
- `nazev` - **string** (název produktu)
- `cena` - **float** (decimal, cena v Kč)
- `mnozstviNaSkladu` - **int** (počet kusů)
- `jeVyprodan` - **bool** (true/false)
- `datumVyroby` - **DateTime** (datum výroby)
- `alergeny` - **array** (pole alergenů)
- `popis` - **string|null** (volitelný popis)
- `hmotnost` - **float** (hmotnost v gramech)

**Bonusové metody s humorem:**
- `getCenaSeSlevou()` - slevy za množství (5+ ks = 10%, 10+ ks = 15%)
- `jeCerstvy()` - kontrola, zda je produkt mladší než 30 dní
- `__toString()` - pěkný výpis s emoji

### 2. **Sklad.php**
Entita reprezentující skladovací prostor

**Atributy (10 kusů, 7 datových typů):**
- `id` - **int** (primární klíč)
- `nazev` - **string** (název skladu)
- `adresa` - **string** (adresa skladu)
- `kapacita` - **int** (maximální kapacita)
- `aktualniNaplnenost` - **int** (aktuální počet položek)
- `jeAktivni` - **bool** (aktivní/neaktivní)
- `datumOtevreni` - **DateTime** (datum otevření)
- `odpovediPracovnici` - **array** (jména pracovníků)
- `teplota` - **float** (skladovací teplota)
- `provozniDoby` - **array** (JSON s provozními dobami)
- `typSkladu` - **string** (typ skladu)

**Bonusové metody s humorem:**
- `maMisto()` - kontrola volné kapacity
- `pridejPolozky()` / `odeberPolozky()` - správa zásob s validací
- `getObsazenostProcenta()` - procentuální obsazenost
- `jeTemeřPlny()` - varování při 90%+ obsazenosti
- `getVekVLetech()` - kolik let je sklad v provozu

## Splnění požadavků

- **2 entity** - Produkt a Sklad
- **Minimálně 5 atributů** - Produkt má 9, Sklad má 10
- **Minimálně 3 datové typy** - použito 7 různých typů:
  - `int`
  - `string`
  - `float` (decimal)
  - `bool`
  - `DateTime`
  - `array`
  - `string|null` (nullable)
- **Originalita** - téma čokolády, české komentáře, humor v chybových hláškách
- **Bonus: úsměv** - vtipné validace, české hlášky

## Příklad použití

```php
// Vytvoření produktu
$cokolada = new Produkt(
    "Milka Alpské mléko", 
    45.90, 
    150, 
    100.0
);
$cokolada->pridejAlergen("mléko");
$cokolada->pridejAlergen("sója");
$cokolada->setPopis("Nejlepší čokoláda na světě!");

echo $cokolada; // Milka Alpské mléko - 45.9 Kč (100g) - Skladem: 150 ks

// Výpočet ceny se slevou
echo $cokolada->getCenaSeSlevou(10); // 15% sleva za 10+ kusů

// Vytvoření skladu
$sklad = new Sklad(
    "Sklad Praha 1",
    "Vodičkova 123, Praha 1",
    10000,
    "chladírenský"
);
$sklad->setTeplota(8.0); // ideální pro čokoládu
$sklad->pridejPracovnika("Jan Novák");
$sklad->pridejPracovnika("Marie Svobodová");

echo $sklad; // Sklad Praha 1 (chladírenský) - Aktivní - Obsazeno: 0%

// Přidání zboží
$sklad->pridejPolozky(150);
echo $sklad->getObsazenostProcenta(); // 1.5%
```

## Poznámky

- Kód je připraven pro Doctrine ORM
- Obsahuje validace s vtipnými chybovými hláškami
- Všechny metody mají fluent interface (vrací `$this`)
- České komentáře pro lepší pochopení

---

**Vytvořeno s láskou a úsměvem**

*P.S. Čokoláda řeší všechno!*
