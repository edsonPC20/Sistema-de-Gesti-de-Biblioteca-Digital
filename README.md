# Biblioteca Digital

Projecte del mòdul **M0613-B2 - PHP orientat a objectes** (TASCA-01).
Sistema de gestió de biblioteca amb interfície web, fet amb POO en PHP 8:
classes abstractes, interfícies, traits, mètodes màgics, excepcions personalitzades,
namespaces amb autoloading PSR-4 i persistència a la sessió.

## Instal·lació

```
composer install
```

## Execució

```
php -S localhost:8000
```

Després obre `http://localhost:8000/index.php` al navegador.

## URLs

| URL | Què fa |
|-----|--------|
| `index.php` | Dashboard amb resum del sistema |
| `index.php?page=materials` | Llistat de tots els materials |
| `index.php?page=materials&type=llibre` | Només llibres (també `type=revista` i `type=dvd`) |
| `index.php?page=material&id=X` | Detall d'un material amb el seu historial d'auditoria |
| `index.php?page=usuaris` | Llistat d'usuaris |
| `index.php?page=usuari&id=X` | Perfil de l'usuari amb els préstecs actius |
| `index.php?page=usuari&id=X&action=prestecs` | Historial de préstecs de l'usuari |
| `index.php?page=prestec&material_id=X&usuari_id=Y` | Realitza un préstec |
| `index.php?page=retorn&material_id=X` | Retorna un material (mostra la multa, si n'hi ha) |
| `index.php?page=prestecs` | Préstecs actius, destacant els vençuts |
| `index.php?page=reserva&material_id=X&usuari_id=Y` | Crea una reserva |
| `index.php?page=reserves` | Reserves actives |
| `index.php?page=estadistiques` | Dashboard d'estadístiques |
| `index.php?page=auditoria` | Historial d'accions de tots els materials |
| `index.php?page=demo_magic` | Demo de `__toString`, `__call`, `__get` i `__set` (inclou un `__set` no permès) |
| `index.php?page=demo_serialization` | Mostra el `serialize()` d'un usuari i comprova que `$notificacions` no s'hi guarda |
| `index.php?page=demo_exceptions` | Provoca i captura les 5 excepcions |
| `index.php?page=demo_autoload` | Mostra les classes `App\` carregades |
| `index.php?page=reset` | Reinicia les dades de la sessió |

## Decisions de disseny i millores

- **Millora "Per pensar":** el codi de reserves de `Llibre` i `DVD` és idèntic, així que
  l'he posat al trait `App\Traits\Reserves` (`src/Traits/Reserves.php`) i les dues classes
  l'utilitzen. Així no hi ha codi duplicat.
- Les vistes comparteixen una capçalera i un peu (`views/_capcalera.php` i `views/_peu.php`).
- `index.php` fa servir `ob_start()` perquè, si hi ha una excepció, no es vegi mai
  una pàgina a mitges ni un *Fatal error*.
- Les dades de la demo (`DataGenerator`): el llibre 1 està prestat des de fa 20 dies (vençut,
  multa de 3,00 €), la revista 5 està prestada i el llibre 4 està reservat.
- Les notificacions de l'usuari es mostren a la mateixa petició (no es guarden a la sessió,
  perquè `__sleep()` les exclou).

# Link del video de presentación

* https://youtu.be/Qmb1mYI_g7U  *
