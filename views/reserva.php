<?php
// Vista: crea una reserva (?material_id=X&usuari_id=Y)
// Si el material no és Reservable (revista), es llança una excepció
$titolPagina = 'Reserva';
$materialId = (int) ($_GET['material_id'] ?? 0);
$usuariId = (int) ($_GET['usuari_id'] ?? 0);
$ok = $biblioteca->reservarMaterial($materialId, $usuariId);
$material = $biblioteca->cercarPerId($materialId);
$usuari = $biblioteca->cercarUsuari($usuariId);
require __DIR__ . '/_capcalera.php';
?>
<h1>📝 Reserva</h1>
<?php if ($ok): ?>
    <div class="missatge">Reserva creada per a <?= e($usuari->nom) ?>.</div>
<?php else: ?>
    <div class="error">Aquest material ja està reservat.</div>
<?php endif; ?>
<p><?= e($material) ?></p>
<?php require __DIR__ . '/_peu.php'; ?>
