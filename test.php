<?php

// Načteme naše entity
require_once 'Produkt.php';
require_once 'Sklad.php';

use App\Entity\Produkt;
use App\Entity\Sklad;

echo "=== TEST PHP ENTIT ===\n\n";

// ----- TEST PRODUKTU -----
echo "--- PRODUKT ---\n";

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

echo "Produkt: " . $cokolada . "\n";
echo "Alergeny: " . implode(", ", $cokolada->getAllergeny()) . "\n";
echo "Je čerstvý? " . ($cokolada->jeCerstvy() ? "ANO" : "NE") . "\n";
echo "Datum výroby: " . $cokolada->getDatumVyroby()->format('d.m.Y') . "\n";

// Test slev
echo "\nCeny se slevami:\n";
echo "- 1 kus: " . $cokolada->getCenaSeSlevou(1) . " Kč\n";
echo "- 5 kusů: " . $cokolada->getCenaSeSlevou(5) . " Kč (sleva 10%)\n";
echo "- 10 kusů: " . $cokolada->getCenaSeSlevou(10) . " Kč (sleva 15%)\n";

// Test validace
echo "\nTest validace ceny:\n";
try {
    $cokolada->setCena(-10);
} catch (Exception $e) {
    echo "Chyba: " . $e->getMessage() . "\n";
}

echo "\n";

// ----- TEST SKLADU -----
echo "--- SKLAD ---\n";

// Vytvoření skladu
$sklad = new Sklad(
    "Sklad Praha 1",
    "Vodičkova 123, Praha 1",
    10000,
    "chladírenský"
);

$sklad->setTeplota(8.0);
$sklad->pridejPracovnika("Jan Novák");
$sklad->pridejPracovnika("Marie Svobodová");
$sklad->pridejPracovnika("Petr Dvořák");

echo "Sklad: " . $sklad . "\n";
echo "Adresa: " . $sklad->getAdresa() . "\n";
echo "Kapacita: " . $sklad->getKapacita() . " položek\n";
echo "Teplota: " . $sklad->getTeplota() . "°C\n";
echo "Pracovníci: " . implode(", ", $sklad->getOdpovediPracovnici()) . "\n";

// Test přidávání zboží
echo "\nPřidání zboží na sklad:\n";
$sklad->pridejPolozky(150);
echo "Po přidání 150 ks: " . $sklad->getObsazenostProcenta() . "% obsazeno\n";

$sklad->pridejPolozky(8850);
echo "Po přidání dalších 8850 ks: " . $sklad->getObsazenostProcenta() . "% obsazeno\n";

echo "Je téměř plný (>90%)? " . ($sklad->jeTemeřPlny() ? "ANO" : "NE") . "\n";

// Test odebírání
echo "\nOdebírání zboží:\n";
$sklad->odeberPolozky(1000);
echo "Po odebrání 1000 ks: " . $sklad->getObsazenostProcenta() . "% obsazeno\n";

// Test validací
echo "\nTest validace kapacity:\n";
try {
    $sklad->setKapacita(5000); // Menší než aktuální naplněnost
} catch (Exception $e) {
    echo "Chyba: " . $e->getMessage() . "\n";
}

echo "\nTest validace teploty:\n";
try {
    $sklad->setTeplota(100); // Příliš vysoká teplota
} catch (Exception $e) {
    echo "Chyba: " . $e->getMessage() . "\n";
}

echo "\nTest přetečení skladu:\n";
try {
    $sklad->pridejPolozky(5000); // Překročení kapacity
} catch (Exception $e) {
    echo "Chyba: " . $e->getMessage() . "\n";
}

// Info o provozních dobách
echo "\nProvozní doby:\n";
foreach ($sklad->getProvozniDoby() as $den => $cas) {
    if (is_array($cas)) {
        echo "- $den: {$cas['od']} - {$cas['do']}\n";
    } else {
        echo "- $den: $cas\n";
    }
}

echo "\n=== KONEC TESTU ===\n";
