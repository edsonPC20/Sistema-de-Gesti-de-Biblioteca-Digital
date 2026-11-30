<?php
// Vista: llistat de préstecs actius (els vençuts es destaquen en vermell)
$titolPagina = 'Préstecs';
require __DIR__ . '/_capcalera.php';
?>
<h1>🔄 Préstecs actius</h1>
<table class="table">
    <thead><tr><th>Material</th><th>Usuari</th><th>Data</th><th>Dies pendents</th><th>Multa</th><th>Accions</th></tr></thead>
    <tbody>
    <?php foreach ($biblioteca->llistarPrestecsActius() as $p): ?>
        <tr class="<?= $p->estaVencut() ? 'vencut' : '' ?>">
            <td><?= e($p->getMaterial()->getTitol()) ?></td>
            <td><?= e($p->getUsuari()->nom) ?></td>
            <td><?= $p->getDataPrestec()->format('d/m/Y') ?></td>
            <td><?= $p->getDiesPendents() ?><?= $p->estaVencut() ? ' (VENÇUT)' : '' ?></td>
            <td><?= number_format($p->calcularMulta(), 2, ',', '.') ?> €</td>
            <td><a href="index.php?page=retorn&material_id=<?= $p->getMaterial()->getId() ?>">Retornar</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($biblioteca->llistarPrestecsActius())): ?>
        <tr><td colspan="6">No hi ha préstecs actius.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/_peu.php'; ?>
