<?php

namespace App\Entity;

use DateTime;

/**
 * Entita Sklad - kde se schovávají všechny naše poklady!
 * 
 * @Entity
 * @Table(name="sklady")
 */
class Sklad
{
    /**
     * @Id
     * @GeneratedValue
     * @Column(type="integer")
     */
    private int $id;

    /**
     * @Column(type="string", length=255)
     */
    private string $nazev;

    /**
     * @Column(type="string", length=500)
     */
    private string $adresa;

    /**
     * @Column(type="integer")
     */
    private int $kapacita; // maximální počet položek

    /**
     * @Column(type="integer")
     */
    private int $aktualniNaplnenost;

    /**
     * @Column(type="boolean")
     */
    private bool $jeAktivni;

    /**
     * @Column(type="datetime")
     */
    private DateTime $datumOtevreni;

    /**
     * @Column(type="array")
     */
    private array $odpovediPracovnici; // jména pracovníků

    /**
     * @Column(type="float")
     */
    private float $teplota; // skladovací teplota ve °C

    /**
     * @Column(type="json")
     */
    private array $provozniDoby; // dny v týdnu a časy

    /**
     * @Column(type="string", length=50)
     */
    private string $typSkladu; // "chladírenský", "suchý", "univerzální", "luxusní" 😄

    public function __construct(
        string $nazev,
        string $adresa,
        int $kapacita,
        string $typSkladu = "univerzální"
    ) {
        $this->nazev = $nazev;
        $this->adresa = $adresa;
        $this->kapacita = $kapacita;
        $this->typSkladu = $typSkladu;
        $this->aktualniNaplnenost = 0;
        $this->jeAktivni = true;
        $this->datumOtevreni = new DateTime();
        $this->odpovediPracovnici = [];
        $this->teplota = 20.0; // pokojová teplota
        $this->provozniDoby = $this->getVychoziProvozniDoby();
    }

    private function getVychoziProvozniDoby(): array
    {
        return [
            'pondeli' => ['od' => '08:00', 'do' => '16:00'],
            'utery' => ['od' => '08:00', 'do' => '16:00'],
            'streda' => ['od' => '08:00', 'do' => '16:00'],
            'ctvrtek' => ['od' => '08:00', 'do' => '16:00'],
            'patek' => ['od' => '08:00', 'do' => '14:00'],
            'sobota' => ['od' => '09:00', 'do' => '12:00'],
            'nedele' => 'zavřeno'
        ];
    }

    // Gettery a settery

    public function getId(): int
    {
        return $this->id;
    }

    public function getNazev(): string
    {
        return $this->nazev;
    }

    public function setNazev(string $nazev): self
    {
        $this->nazev = $nazev;
        return $this;
    }

    public function getAdresa(): string
    {
        return $this->adresa;
    }

    public function setAdresa(string $adresa): self
    {
        $this->adresa = $adresa;
        return $this;
    }

    public function getKapacita(): int
    {
        return $this->kapacita;
    }

    public function setKapacita(int $kapacita): self
    {
        if ($kapacita < $this->aktualniNaplnenost) {
            throw new \InvalidArgumentException("Kapacita nemůže být menší než aktuální naplněnost! Kam s tím všim dáme?");
        }
        $this->kapacita = $kapacita;
        return $this;
    }

    public function getAktualniNaplnenost(): int
    {
        return $this->aktualniNaplnenost;
    }

    public function setAktualniNaplnenost(int $naplnenost): self
    {
        if ($naplnenost > $this->kapacita) {
            throw new \InvalidArgumentException("Sklad přetéká! Kapacita: {$this->kapacita}, snažíte se narvat: {$naplnenost}");
        }
        $this->aktualniNaplnenost = $naplnenost;
        return $this;
    }

    public function jeAktivni(): bool
    {
        return $this->jeAktivni;
    }

    public function setJeAktivni(bool $aktivni): self
    {
        $this->jeAktivni = $aktivni;
        return $this;
    }

    public function getDatumOtevreni(): DateTime
    {
        return $this->datumOtevreni;
    }

    public function setDatumOtevreni(DateTime $datum): self
    {
        $this->datumOtevreni = $datum;
        return $this;
    }

    public function getOdpovediPracovnici(): array
    {
        return $this->odpovediPracovnici;
    }

    public function setOdpovediPracovnici(array $pracovnici): self
    {
        $this->odpovediPracovnici = $pracovnici;
        return $this;
    }

    public function pridejPracovnika(string $jmeno): self
    {
        if (!in_array($jmeno, $this->odpovediPracovnici)) {
            $this->odpovediPracovnici[] = $jmeno;
        }
        return $this;
    }

    public function getTeplota(): float
    {
        return $this->teplota;
    }

    public function setTeplota(float $teplota): self
    {
        if ($teplota < -30 || $teplota > 50) {
            throw new \InvalidArgumentException("Teplota {$teplota}°C je podezřelá! Jste na Marsu nebo v peci?");
        }
        $this->teplota = $teplota;
        return $this;
    }

    public function getProvozniDoby(): array
    {
        return $this->provozniDoby;
    }

    public function setProvozniDoby(array $doby): self
    {
        $this->provozniDoby = $doby;
        return $this;
    }

    public function getTypSkladu(): string
    {
        return $this->typSkladu;
    }

    public function setTypSkladu(string $typ): self
    {
        $this->typSkladu = $typ;
        return $this;
    }

    /**
     * Kouzelná metoda pro výpis skladu
     */
    public function __toString(): string
    {
        $status = $this->jeAktivni ? "Aktivní" : "Neaktivní";
        $obsazenost = round(($this->aktualniNaplnenost / $this->kapacita) * 100, 1);
        return "{$this->nazev} ({$this->typSkladu}) - {$status} - Obsazeno: {$obsazenost}%";
    }

    /**
     * Kontrola, zda je ještě místo na skladu
     */
    public function maMisto(int $pocetPolozek = 1): bool
    {
        return ($this->aktualniNaplnenost + $pocetPolozek) <= $this->kapacita;
    }

    /**
     * Přidání položek na sklad
     */
    public function pridejPolozky(int $pocet): self
    {
        if (!$this->maMisto($pocet)) {
            throw new \RuntimeException("Nedostatek místa na skladu!");
        }
        $this->aktualniNaplnenost += $pocet;
        return $this;
    }

    /**
     * Odebrání položek ze skladu
     */
    public function odeberPolozky(int $pocet): self
    {
        if ($pocet > $this->aktualniNaplnenost) {
            throw new \RuntimeException("Na skladu není tolik položek! Co kradete?");
        }
        $this->aktualniNaplnenost -= $pocet;
        return $this;
    }

    /**
     * Vypočítá procentuální obsazenost skladu
     */
    public function getObsazenostProcenta(): float
    {
        if ($this->kapacita === 0) {
            return 0.0;
        }
        return round(($this->aktualniNaplnenost / $this->kapacita) * 100, 2);
    }

    /**
     * Je sklad plný?
     */
    public function jePlny(): bool
    {
        return $this->aktualniNaplnenost >= $this->kapacita;
    }

    /**
     * Je sklad téměř plný? (nad 90%)
     */
    public function jeTemeřPlny(): bool
    {
        return $this->getObsazenostProcenta() >= 90;
    }

    /**
     * Kolik let je sklad v provozu?
     */
    public function getVekVLetech(): int
    {
        $dnes = new DateTime();
        return (int) $dnes->diff($this->datumOtevreni)->format('%y');
    }
}
