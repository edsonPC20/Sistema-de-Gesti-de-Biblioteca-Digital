<?php
// Vista: llistat de materials (amb filtre opcional ?type=llibre|revista|dvd)
$titolPagina = 'Materials';
require __DIR__ . '/_capcalera.php';

// match per traduir el paràmetre type al tipus de material
$tipus = match ($_GET['type'] ?? '') {
    'llibre'  => 'Llibre',
    'revista' => 'Revista',
    'dvd'     => 'DVD',
    default   => null,
};
$materials = $tipus === null ? $biblioteca->getMaterials() : $biblioteca->llistarPerTipus($tipus);
?>
<h1>📚 Materials<?= $tipus ? ' - ' . e($tipus) : '' ?></h1>
<p>
    <a href="index.php?page=materials">Tots</a> |
    <a href="index.php?page=materials&type=llibre">Llibres</a> |
    <a href="index.php?page=materials&type=revista">Revistes</a> |
    <a href="index.php?page=materials&type=dvd">DVDs</a>
</p>
<table class="table">
    <thead>
        <tr><th>ID</th><th>Tipus</th><th>Títol</th><th>Autor</th><th>Any</th><th>Estat</th><th>Accions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($materials as $m): ?>
        <tr>
            <td><?= $m->getId() ?></td>
            <td><?= e($m->getTipus()) ?></td>
            <td><?= e($m->getTitol()) ?></td>
            <td><?= e($m->getAutor()) ?></td>
            <td><?= $m->getAnyPublicacio() ?></td>
            <td><?= estatMaterial($m) ?></td>
            <td><a href="index.php?page=material&id=<?= $m->getId() ?>">Detall</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/_peu.php'; ?>
