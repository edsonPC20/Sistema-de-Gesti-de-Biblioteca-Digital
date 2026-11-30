<?php
namespace App\Data;

use App\Models\Biblioteca;
use App\Models\DVD;
use App\Models\Llibre;
use App\Models\Revista;
use App\Models\Usuari;

/**
 * Genera una biblioteca amb dades d'exemple per poder provar el sistema.
 */
class DataGenerator
{
    public static function crear(): Biblioteca
    {
        $b = new Biblioteca("Biblioteca Digital");

        // 4 llibres
        $b->afegirMaterial(new Llibre(1, "El nom de la rosa", "Umberto Eco", 1980, 512));
        $b->afegirMaterial(new Llibre(2, "Cien años de soledad", "Gabriel García Márquez", 1967, 471));
        $b->afegirMaterial(new Llibre(3, "1984", "George Orwell", 1949, 328));
        $b->afegirMaterial(new Llibre(4, "Pedra de tartera", "Maria Barbal", 1985, 144));

        // 3 revistes
        $b->afegirMaterial(new Revista(5, "National Geographic", "National Geographic Society", 2024, 45));
        $b->afegirMaterial(new Revista(6, "Sàpiens", "Sàpiens Publicacions", 2023, 112));
        $b->afegirMaterial(new Revista(7, "Time", "Time USA", 2024, 12));

        // 3 DVDs
        $b->afegirMaterial(new DVD(8, "El Padrí", "Francis Ford Coppola", 1972, 175));
        $b->afegirMaterial(new DVD(9, "Matrix", "Lana i Lilly Wachowski", 1999, 136));
        $b->afegirMaterial(new DVD(10, "Inception", "Christopher Nolan", 2010, 148));

        // 4 usuaris
        $b->afegirUsuari(new Usuari(1, "Anna Puig", "anna@mail.com"));
        $b->afegirUsuari(new Usuari(2, "Marc Soler", "marc@mail.com"));
        $b->afegirUsuari(new Usuari(3, "Laia Vidal", "laia@mail.com"));
        $b->afegirUsuari(new Usuari(4, "Pau Ferrer", "pau@mail.com"));

        // Préstec vençut: el llibre 1 fa 20 dies (límit 14 dies -> 6 dies de retard)
        $b->prestarMaterial(1, 1, new \DateTime('-20 days'));
        // Préstec actiu normal: la revista 5 d'avui
        $b->prestarMaterial(5, 2);

        // 1 reserva: el llibre 4 reservat per Pau Ferrer
        $b->reservarMaterial(4, 4);

        return $b;
    }
}
