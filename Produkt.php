<?php

namespace App\Entity;

use DateTime;

/**
 * Entita Produkt - protože život bez čokolády nemá smysl!
 * 
 * @Entity
 * @Table(name="produkty")
 */
class Produkt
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
     * @Column(type="decimal", precision=10, scale=2)
     */
    private float $cena;

    /**
     * @Column(type="integer")
     */
    private int $mnozstviNaSkladu;

    /**
     * @Column(type="boolean")
     */
    private bool $jeVyprodan;

    /**
     * @Column(type="datetime")
     */
    private DateTime $datumVyroby;

    /**
     * @Column(type="array")
     */
    private array $alergeny;

    /**
     * @Column(type="text", nullable=true)
     */
    private ?string $popis;

    /**
     * @Column(type="float")
     */
    private float $hmotnost; // v gramech

    public function __construct(
        string $nazev,
        float $cena,
        int $mnozstviNaSkladu = 0,
        float $hmotnost = 100.0
    ) {
        $this->nazev = $nazev;
        $this->cena = $cena;
        $this->mnozstviNaSkladu = $mnozstviNaSkladu;
        $this->hmotnost = $hmotnost;
        $this->jeVyprodan = $mnozstviNaSkladu === 0;
        $this->datumVyroby = new DateTime();
        $this->alergeny = [];
        $this->popis = null;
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

    public function getCena(): float
    {
        return $this->cena;
    }

    public function setCena(float $cena): self
    {
        if ($cena < 0) {
            throw new \InvalidArgumentException("Cena nemůže být záporná! To bychom platili zákazníkům?");
        }
        $this->cena = $cena;
        return $this;
    }

    public function getMnozstviNaSkladu(): int
    {
        return $this->mnozstviNaSkladu;
    }

    public function setMnozstviNaSkladu(int $mnozstvi): self
    {
        $this->mnozstviNaSkladu = $mnozstvi;
        $this->jeVyprodan = $mnozstvi === 0;
        return $this;
    }

    public function jeVyprodan(): bool
    {
        return $this->jeVyprodan;
    }

    public function getDatumVyroby(): DateTime
    {
        return $this->datumVyroby;
    }

    public function setDatumVyroby(DateTime $datum): self
    {
        $this->datumVyroby = $datum;
        return $this;
    }

    public function getAllergeny(): array
    {
        return $this->alergeny;
    }

    public function setAlergeny(array $alergeny): self
    {
        $this->alergeny = $alergeny;
        return $this;
    }

    public function pridejAlergen(string $alergen): self
    {
        if (!in_array($alergen, $this->alergeny)) {
            $this->alergeny[] = $alergen;
        }
        return $this;
    }

    public function getPopis(): ?string
    {
        return $this->popis;
    }

    public function setPopis(?string $popis): self
    {
        $this->popis = $popis;
        return $this;
    }

    public function getHmotnost(): float
    {
        return $this->hmotnost;
    }

    public function setHmotnost(float $hmotnost): self
    {
        $this->hmotnost = $hmotnost;
        return $this;
    }

    /**
     * Kouzelná metoda pro výpis produktu
     */
    public function __toString(): string
    {
        $status = $this->jeVyprodan ? "VYPRODÁNO" : "Skladem: {$this->mnozstviNaSkladu} ks";
        return "{$this->nazev} - {$this->cena} Kč ({$this->hmotnost}g) - {$status}";
    }

    /**
     * Metoda pro získání slevy na základě množství
     */
    public function getCenaSeSlevou(int $pocetKusu): float
    {
        $celkovaCena = $this->cena * $pocetKusu;
        
        // Sleva za množství
        if ($pocetKusu >= 10) {
            return $celkovaCena * 0.85; // 15% sleva
        } elseif ($pocetKusu >= 5) {
            return $celkovaCena * 0.90; // 10% sleva
        }
        
        return $celkovaCena;
    }

    /**
     * Je produkt čerstvý? (mladší než 30 dní)
     */
    public function jeCerstvy(): bool
    {
        $dnes = new DateTime();
        $rozdil = $dnes->diff($this->datumVyroby);
        return $rozdil->days < 30;
    }
}
