<?php
namespace App\Traits;

/**
 * Trait Reserves (millora): codi de reserves compartit per Llibre i DVD,
 * així no es duplica. Necessita registrarAccio() del trait Auditoria (via Material).
 */
trait Reserves
{
    private ?string $usuariReserva = null;

    public function reservar(string $nomUsuari): bool
    {
        if ($this->usuariReserva !== null) {
            return false;
        }
        $this->usuariReserva = $nomUsuari;
        $this->registrarAccio('reservat', "Reservat per $nomUsuari");
        return true;
    }

    public function cancelarReserva(): bool
    {
        if ($this->usuariReserva === null) {
            return false;
        }
        $nom = $this->usuariReserva;
        $this->usuariReserva = null;
        $this->registrarAccio('reserva_cancel·lada', "Reserva de $nom cancel·lada");
        return true;
    }

    public function estaReservat(): bool
    {
        return $this->usuariReserva !== null;
    }

    public function getUsuariReserva(): ?string
    {
        return $this->usuariReserva;
    }
}
