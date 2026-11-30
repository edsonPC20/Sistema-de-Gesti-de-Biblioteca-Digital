<?php
// index.php - Únic punt d'entrada (router) de la Biblioteca Digital
require_once __DIR__ . '/vendor/autoload.php'; // Sempre ABANS de session_start()

use App\Data\DataGenerator;
use App\Exceptions\MaterialNoDisponibleException;
use App\Models\Material;

session_start();

// page=reset: destrueix la sessió i torna a l'inici per regenerar les dades
if (($_GET['page'] ?? '') === 'reset') {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Persistència: la biblioteca es guarda a la sessió (PHP la serialitza sol)
if (!isset($_SESSION['biblioteca'])) {
    $_SESSION['biblioteca'] = DataGenerator::crear();
}
$biblioteca = $_SESSION['biblioteca'];

// ---- Funcions auxiliars per a les vistes ----

// Escapa text per mostrar-lo de manera segura a l'HTML
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// Estat d'un material: Disponible, Prestat o Reservat
function estatMaterial(Material $m): string
{
    if (!$m->isDisponible()) {
        return 'Prestat';
    }
    if ($m instanceof \App\Interfaces\Reservable && $m->estaReservat()) {
        return 'Reservat';
    }
    return 'Disponible';
}

// ---- Router ----
$page = $_GET['page'] ?? 'inici';

ob_start(); // Així, si hi ha una excepció, no es mostra una pàgina a mitges
try {
    $vista = match ($page) {
        'inici'              => 'views/inici.php',
        'materials'          => 'views/materials.php',
        'material'           => 'views/material.php',
        'usuaris'            => 'views/usuaris.php',
        'usuari'             => 'views/usuari.php',
        'prestec'            => 'views/prestec.php',
        'retorn'             => 'views/retorn.php',
        'prestecs'           => 'views/prestecs.php',
        'reserva'            => 'views/reserva.php',
        'reserves'           => 'views/reserves.php',
        'estadistiques'      => 'views/estadistiques.php',
        'auditoria'          => 'views/auditoria.php',
        'demo_magic'         => 'views/demo_magic.php',
        'demo_serialization' => 'views/demo_serialization.php',
        'demo_exceptions'    => 'views/demo_exceptions.php',
        'demo_autoload'      => 'views/demo_autoload.php',
        default              => 'views/404.php',
    };
    require __DIR__ . '/' . $vista;
    ob_end_flush();
} catch (MaterialNoDisponibleException $e) {
    ob_end_clean();
    $error = (string) $e; // Usa el __toString() personalitzat
    require __DIR__ . '/views/error.php';
} catch (Exception $e) {
    ob_end_clean();
    $error = $e->getMessage();
    require __DIR__ . '/views/error.php';
} catch (\Throwable $e) { // Errors de tipus, etc.: l'usuari mai veu un Fatal error
    ob_end_clean();
    $error = 'Error inesperat: ' . $e->getMessage();
    require __DIR__ . '/views/error.php';
}
