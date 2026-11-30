<?php
// Vista: realitza un préstec (?material_id=X&usuari_id=Y)
// Si hi ha un error, prestarMaterial() llança una excepció que captura index.php
$titolPagina = 'Préstec';
$materialId = (int) ($_GET['material_id'] ?? 0);
$usuariId = (int) ($_GET['usuari_id'] ?? 0);
$prestec = $biblioteca->prestarMaterial($materialId, $usuariId);
$usuari = $prestec->getUsuari();
$usuari->afegirNotificacio('Préstec realitzat: ' . $prestec->getMaterial()->getTitol());
require __DIR__ . '/_capcalera.php';
?>
<h1>🔄 Préstec realitzat</h1>
<?php foreach ($usuari->obtenirNotificacions() as $n): ?>
    <div class="missatge"><?= e($n) ?></div>
<?php endforeach; ?>
<ul class="list-group">
    <li class="list-item">Material: <?= e($prestec->getMaterial()) ?></li>
    <li class="list-item">Usuari: <?= e($usuari) ?></li>
    <li class="list-item">Data: <?= $prestec->getDataPrestec()->format('d/m/Y H:i') ?></li>
    <li class="list-item">Dies de límit: <?= $prestec->getDiesLimitPrestec() ?></li>
</ul>
<p><a href="index.php?page=usuari&id=<?= $usuari->id ?>">Veure el perfil de <?= e($usuari->nom) ?></a></p>
<?php require __DIR__ . '/_peu.php'; ?>
