<?php
namespace App\Models;

use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoPrestatException;
use App\Exceptions\MaterialNoTrobatException;
use App\Exceptions\UsuariNoTrobatException;
use App\Interfaces\Reservable;
use DateTime;

/**
 * Biblioteca: classe de gestió. Guarda materials, usuaris i préstecs
 * i implementa totes les operacions del sistema.
 */
class Biblioteca
{
    private array $materials = []; // indexat per ID del material
    private array $usuaris = [];   // indexat per ID de l'usuari
    private array $prestecs = [];  // tots els Prestec (actius i retornats)

    public function __construct(private string $nom) {}

    // ---------- Gestió de materials ----------

    public function afegirMaterial(Material $material): void
    {
        $this->materials[$material->getId()] = $material;
    }

    public function eliminarMaterial(int $id): bool
    {
        if (!isset($this->materials[$id])) {
            return false;
        }
        unset($this->materials[$id]);
        return true;
    }

    public function cercarPerId(int $id): ?Material
    {
        return $this->materials[$id] ?? null;
    }

    public function cercarPerTitol(string $titol): array
    {
        return array_filter(
            $this->materials,
            fn(Material $m) => stripos($m->getTitol(), $titol) !== false
        );
    }

    public function cercarPerAutor(string $autor): array
    {
        return array_filter(
            $this->materials,
            fn(Material $m) => stripos($m->getAutor(), $autor) !== false
        );
    }

    // ---------- Llistats ----------

    public function llistarDisponibles(): array
    {
        return array_filter($this->materials, fn(Material $m) => $m->isDisponible());
    }

    public function llistarPrestats(): array
    {
        return array_filter($this->materials, fn(Material $m) => !$m->isDisponible());
    }

    public function llistarPerTipus(string $tipus): array
    {
        return array_filter($this->materials, fn(Material $m) => $m->getTipus() === $tipus);
    }

    public function llistarPrestecsActius(): array
    {
        return array_filter($this->prestecs, fn(Prestec $p) => $p->estaActiu());
    }

    // Materials reservats: només els Reservable poden estar-ho
    public function llistarReserves(): array
    {
        return array_filter(
            $this->materials,
            fn(Material $m) => $m instanceof Reservable && $m->estaReservat()
        );
    }

    // Tots els préstecs d'un usuari, actius i retornats
    public function llistarPrestecsUsuari(int $usuariId): array
    {
        return array_filter(
            $this->prestecs,
            fn(Prestec $p) => $p->getUsuari()->id === $usuariId
        );
    }

    // ---------- Gestió d'usuaris ----------

    public function afegirUsuari(Usuari $usuari): void
    {
        $this->usuaris[$usuari->id] = $usuari;
    }

    // Union type: int -> cerca per ID, string -> cerca per nom
    public function cercarUsuari(int|string $identificador): ?Usuari
    {
        if (is_int($identificador)) {
            return $this->usuaris[$identificador] ?? null;
        }
        foreach ($this->usuaris as $usuari) {
            if (mb_strtolower($usuari->nom) === mb_strtolower($identificador)) {
                return $usuari;
            }
        }
        return null;
    }

    // ---------- Préstecs i reserves ----------

    public function prestarMaterial(int $materialId, int $usuariId, ?DateTime $dataPrestec = null): Prestec
    {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID $materialId");
        }
        $usuari = $this->cercarUsuari($usuariId);
        if ($usuari === null) {
            throw new UsuariNoTrobatException("No existeix cap usuari amb ID $usuariId");
        }
        if (!$material->isDisponible()) {
            throw new MaterialNoDisponibleException($materialId, "El material ja està prestat");
        }
        if ($material instanceof Reservable && $material->estaReservat()) {
            if ($material->getUsuariReserva() !== $usuari->nom) {
                throw new MaterialNoDisponibleException($materialId, "El material està reservat per un altre usuari");
            }
            $material->cancelarReserva(); // El reserva el mateix usuari: es presta i la reserva es cancel·la
        }

        $material->prestar();
        $prestec = new Prestec($material, $usuari, 14, $dataPrestec);
        $this->prestecs[] = $prestec;
        $usuari->afegirPrestec($material);
        return $prestec;
    }

    // Tanca el préstec actiu del material i retorna la multa (0 si no n'hi ha)
    public function retornarMaterial(int $materialId): float
    {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID $materialId");
        }
        foreach ($this->prestecs as $prestec) {
            if ($prestec->estaActiu() && $prestec->getMaterial()->getId() === $materialId) {
                $prestec->retornar();
                $material->retornar();
                $prestec->getUsuari()->eliminarPrestec($materialId);
                return $prestec->calcularMulta();
            }
        }
        throw new MaterialNoPrestatException("El material amb ID $materialId no estava prestat");
    }

    public function reservarMaterial(int $materialId, int $usuariId): bool
    {
        $material = $this->cercarPerId($materialId);
        if ($material === null) {
            throw new MaterialNoTrobatException("No existeix cap material amb ID $materialId");
        }
        $usuari = $this->cercarUsuari($usuariId);
        if ($usuari === null) {
            throw new UsuariNoTrobatException("No existeix cap usuari amb ID $usuariId");
        }
        if (!($material instanceof Reservable)) {
            throw new MaterialNoDisponibleException($materialId, "Les revistes no es poden reservar");
        }
        return $material->reservar($usuari->nom);
    }

    // ---------- Mètode màgic __call ----------
    // Permet getLlibres(), getRevistes(), getDVDs(), getMaterials(), getUsuaris() i getNom()
    // sense haver-los definit. Qualsevol altre mètode llança BadMethodCallException.
    public function __call(string $nom, array $arguments): mixed
    {
        return match ($nom) {
            'getLlibres'   => $this->llistarPerTipus('Llibre'),
            'getRevistes'  => $this->llistarPerTipus('Revista'),
            'getDVDs'      => $this->llistarPerTipus('DVD'),
            'getMaterials' => $this->materials,
            'getUsuaris'   => $this->usuaris,
            'getNom'       => $this->nom,
            default        => throw new \BadMethodCallException("El mètode $nom() no existeix a Biblioteca"),
        };
    }

    // ---------- Estadístiques ----------

    public function obtenirEstadistiques(): array
    {
        $multes = 0.0;
        foreach ($this->llistarPrestecsActius() as $prestec) {
            $multes += $prestec->calcularMulta();
        }
        return [
            'total'         => count($this->materials),
            'disponibles'   => count($this->llistarDisponibles()),
            'prestats'      => count($this->llistarPrestats()),
            'reservats'     => count($this->llistarReserves()),
            'perTipus'      => [
                'Llibre'  => count($this->llistarPerTipus('Llibre')),
                'Revista' => count($this->llistarPerTipus('Revista')),
                'DVD'     => count($this->llistarPerTipus('DVD')),
            ],
            'multesPendents' => $multes,
        ];
    }
}
