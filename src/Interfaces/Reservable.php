<?php
namespace App\Interfaces;

/**
 * Contracte per als materials que es poden reservar (Llibre i DVD).
 */
interface Reservable
{
    public function reservar(string $nomUsuari): bool;   // false si ja està reservat
    public function cancelarReserva(): bool;             // false si no hi ha reserva
    public function estaReservat(): bool;
    public function getUsuariReserva(): ?string;         // nom de l'usuari o null
}
