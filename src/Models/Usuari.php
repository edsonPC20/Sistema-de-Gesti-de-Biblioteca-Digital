<?php
namespace App\Models;

use App\Exceptions\EmailInvalidException;

/**
 * Usuari de la biblioteca. Usa mètodes màgics per accedir a les dades
 * i per controlar la serialització a la sessió.
 */
class Usuari
{
    private int $id;
    private string $nom;
    private string $email;
    private array $materialsPrestats = []; // objectes Material, indexats per ID
    private \DateTime $dataRegistre;
    private array $notificacions = [];     // missatges temporals per a la web

    public function __construct(int $id, string $nom, string $email)
    {
        if (!$this->validarEmail($email)) {
            throw new EmailInvalidException("L'email '$email' no té un format vàlid");
        }
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->dataRegistre = new \DateTime();
    }

    // Permet llegir id, nom, email i dataRegistre; la resta retorna null
    public function __get(string $propietat): mixed
    {
        return match ($propietat) {
            'id'           => $this->id,
            'nom'          => $this->nom,
            'email'        => $this->email,
            'dataRegistre' => $this->dataRegistre,
            default        => null,
        };
    }

    // Només es pot modificar l'email (amb validació)
    public function __set(string $propietat, mixed $valor): void
    {
        if ($propietat !== 'email') {
            throw new \LogicException("La propietat '$propietat' no es pot modificar");
        }
        if (!is_string($valor) || !$this->validarEmail($valor)) {
            throw new EmailInvalidException("L'email no té un format vàlid");
        }
        $this->email = $valor;
    }

    // Serialitza tot excepte les notificacions (són temporals)
    public function __sleep(): array
    {
        return ['id', 'nom', 'email', 'materialsPrestats', 'dataRegistre'];
    }

    // En recuperar l'objecte, les notificacions tornen a començar buides
    public function __wakeup(): void
    {
        $this->notificacions = [];
    }

    public function __toString(): string
    {
        $n = count($this->materialsPrestats);
        $text = $n === 1 ? 'préstec' : 'préstecs';
        return "{$this->nom} <{$this->email}> - $n $text";
    }

    public function afegirPrestec(Material $material): void
    {
        $this->materialsPrestats[$material->getId()] = $material;
    }

    public function eliminarPrestec(int $materialId): void
    {
        unset($this->materialsPrestats[$materialId]);
    }

    public function getMaterialsPrestats(): array
    {
        return $this->materialsPrestats;
    }

    public function getNumeroMaterialsPrestats(): int
    {
        return count($this->materialsPrestats);
    }

    public function afegirNotificacio(string $missatge): void
    {
        $this->notificacions[] = $missatge;
    }

    // Retorna les notificacions i després les buida
    public function obtenirNotificacions(): array
    {
        $n = $this->notificacions;
        $this->notificacions = [];
        return $n;
    }

    private function validarEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}
