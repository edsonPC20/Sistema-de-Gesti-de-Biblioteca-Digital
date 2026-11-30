<?php
namespace App\Models;

use App\Traits\Auditoria;

/**
 * Classe abstracta base de tots els materials de la biblioteca.
 * Usa el trait Auditoria, així totes les classes filles l'hereten.
 */
abstract class Material
{
    use Auditoria;

    protected bool $disponible = true;

    public function __construct(
        protected int $id,
        protected string $titol,
        protected string $autor,
        protected int $anyPublicacio
    ) {}

    // Cada tipus de material calcula la multa de manera diferent
    abstract public function calcularMulta(int $diesRetard): float;

    // "Llibre", "Revista" o "DVD"
    abstract public function getTipus(): string;

    // Presta el material si està disponible; retorna false si no ho està
    public function prestar(): bool
    {
        if (!$this->disponible) {
            return false;
        }
        $this->disponible = false;
        $this->registrarAccio('prestat', "Material prestat: {$this->titol}");
        return true;
    }

    // Marca el material com a disponible un altre cop
    public function retornar(): void
    {
        $this->disponible = true;
        $this->registrarAccio('retornat', "Material retornat: {$this->titol}");
    }

    public function __toString(): string
    {
        $estat = $this->disponible ? 'Disponible' : 'No disponible';
        return "[{$this->getTipus()}] #{$this->id} - {$this->titol} ({$this->autor}, {$this->anyPublicacio}) - {$estat}";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getTitol(): string
    {
        return $this->titol;
    }

    public function getAutor(): string
    {
        return $this->autor;
    }

    public function getAnyPublicacio(): int
    {
        return $this->anyPublicacio;
    }

    public function isDisponible(): bool
    {
        return $this->disponible;
    }
}
