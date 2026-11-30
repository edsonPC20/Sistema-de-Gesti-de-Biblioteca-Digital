<?php
// Demo: serialize() d'un usuari i comprovació que $notificacions no es guarda
$titolPagina = 'Demo serialització';
require __DIR__ . '/_capcalera.php';

$usuari = new \App\Models\Usuari(98, 'Usuari Serialitzat', 'serial@mail.com');
$usuari->afegirNotificacio('Aquesta notificació no s\'ha de guardar');

$serialitzat = serialize($usuari);
$recuperat = unserialize($serialitzat); // Aquí s'executa __wakeup()
// Els bytes nuls de les propietats privades es mostren com a ~ per poder-los veure
$visible = str_replace("\0", '~', $serialitzat);
$conteNotificacions = str_contains($serialitzat, 'notificacions');
?>
<h1>🔧 Demo: serialització</h1>
<h2>serialize($usuari)</h2>
<pre><?= e($visible) ?></pre>
<ul class="list-group">
    <li class="list-item">Conté "notificacions"? <strong><?= $conteNotificacions ? 'SÍ (error)' : 'NO (correcte)' ?></strong></li>
    <li class="list-item">Notificacions de l'objecte original: <?= count($usuari->obtenirNotificacions()) ?></li>
    <li class="list-item">Notificacions després d'unserialize() (__wakeup): <?= count($recuperat->obtenirNotificacions()) ?></li>
    <li class="list-item">Usuari recuperat: <?= e($recuperat) ?></li>
</ul>
<?php require __DIR__ . '/_peu.php'; ?>
