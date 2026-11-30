<?php
// Vista: llistat de reserves actives
$titolPagina = 'Reserves';
require __DIR__ . '/_capcalera.php';
?>
<h1>📝 Reserves actives</h1>
<table class="table">
    <thead><tr><th>ID</th><th>Tipus</th><th>Títol</th><th>Reservat per</th></tr></thead>
    <tbody>
    <?php foreach ($biblioteca->llistarReserves() as $m): ?>
        <tr>
            <td><?= $m->getId() ?></td>
            <td><?= e($m->getTipus()) ?></td>
            <td><?= e($m->getTitol()) ?></td>
            <td><?= e($m->getUsuariReserva()) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($biblioteca->llistarReserves())): ?>
        <tr><td colspan="4">No hi ha reserves actives.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/_peu.php'; ?>
