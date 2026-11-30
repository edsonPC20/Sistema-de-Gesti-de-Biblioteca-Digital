<?php
namespace App\Models;

/**
 * Prestec: relaciona un material amb un usuari i calcula retards i multes.
 */
class Prestec
{
    private \DateTime $dataPrestec;
    private ?\DateTime $dataRetorn = null;

    public function __construct(
        private Material $material,
        private Usuari $usuari,
        private int $diesLimitPrestec = 14,
        ?\DateTime $dataPrestec = null // Si és null, la data actual
    ) {
        $this->dataPrestec = $dataPrestec ?? new \DateTime();
    }

    // Tanca el préstec amb la data actual
    public function retornar(): void
    {
        $this->dataRetorn = new \DateTime();
    }

    public function estaActiu(): bool
    {
        return $this->dataRetorn === null;
    }

    // Dies passats del límit (fins al retorn, o fins avui si està actiu). 0 si no n'hi ha
    public function calcularDiesRetard(): int
    {
        $fi = $this->dataRetorn ?? new \DateTime();
        $diesTranscorreguts = (int) $this->dataPrestec->diff($fi)->days;
        return max(0, $diesTranscorreguts - $this->diesLimitPrestec);
    }

    // La multa depèn del tipus de material
    public function calcularMulta(): float
    {
        return $this->material->calcularMulta($this->calcularDiesRetard());
    }

    public function estaVencut(): bool
    {
        return $this->calcularDiesRetard() > 0;
    }

    // Dies que queden (negatiu si està vençut)
    public function getDiesPendents(): int
    {
        $fi = $this->dataRetorn ?? new \DateTime();
        $diesTranscorreguts = (int) $this->dataPrestec->diff($fi)->days;
        return $this->diesLimitPrestec - $diesTranscorreguts;
    }

    public function getMaterial(): Material
    {
        return $this->material;
    }

    public function getUsuari(): Usuari
    {
        return $this->usuari;
    }

    public function getDataPrestec(): \DateTime
    {
        return $this->dataPrestec;
    }

    public function getDataRetorn(): ?\DateTime
    {
        return $this->dataRetorn;
    }

    public function getDiesLimitPrestec(): int
    {
        return $this->diesLimitPrestec;
    }
}
