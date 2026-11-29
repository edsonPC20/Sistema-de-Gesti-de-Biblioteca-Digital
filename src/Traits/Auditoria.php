<?php
namespace App\Traits;

/**
 * Trait Auditoria: guarda l'historial d'accions d'un objecte.
 */
trait Auditoria
{
    private array $historial = [];

    // Afegeix una entrada a l'historial amb data, acció i detalls
    public function registrarAccio(string $accio, string $detalls = ''): void
    {
        $this->historial[] = [
            'data'    => date('Y-m-d H:i:s'),
            'accio'   => $accio,
            'detalls' => $detalls,
        ];
    }

    public function obtenirHistorial(): array
    {
        return $this->historial;
    }

    // Retorna l'última acció o null si no n'hi ha cap
    public function obtenirUltimaAccio(): ?array
    {
        if (empty($this->historial)) {
            return null;
        }
        return $this->historial[array_key_last($this->historial)];
    }

    public function netejarHistorial(): void
    {
        $this->historial = [];
    }
}
