<?php
// Vista: historial d'accions (trait Auditoria) de tots els materials
$titolPagina = 'Auditoria';
require __DIR__ . '/_capcalera.php';
?>
<h1>🗂 Auditoria</h1>
<table class="table">
    <thead><tr><th>Material</th><th>Data</th><th>Acció</th><th>Detalls</th></tr></thead>
    <tbody>
    <?php $hiHaAccions = false; ?>
    <?php foreach ($biblioteca->getMaterials() as $m): ?>
        <?php foreach ($m->obtenirHistorial() as $entrada): ?>
            <?php $hiHaAccions = true; ?>
            <tr>
                <td>#<?= $m->getId() ?> <?= e($m->getTitol()) ?></td>
                <td><?= e($entrada['data']) ?></td>
                <td><?= e($entrada['accio']) ?></td>
                <td><?= e($entrada['detalls']) ?></td>
            </tr>
        <?php endforeach; ?>
    <?php endforeach; ?>
    <?php if (!$hiHaAccions): ?>
        <tr><td colspan="4">Encara no hi ha accions registrades.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/_peu.php'; ?>
