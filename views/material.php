<?php
// Vista: detall d'un material amb el seu historial d'auditoria
$titolPagina = 'Detall del material';
$id = (int) ($_GET['id'] ?? 0);
$m = $biblioteca->cercarPerId($id);
if ($m === null) {
    throw new \App\Exceptions\MaterialNoTrobatException("No existeix cap material amb ID $id");
}
require __DIR__ . '/_capcalera.php';
?>
<h1><?= e($m->getTitol()) ?></h1>
<ul class="list-group">
    <li class="list-item">ID: <?= $m->getId() ?></li>
    <li class="list-item">Tipus: <?= e($m->getTipus()) ?></li>
    <li class="list-item">Autor: <?= e($m->getAutor()) ?></li>
    <li class="list-item">Any de publicació: <?= $m->getAnyPublicacio() ?></li>
    <li class="list-item">Estat: <?= estatMaterial($m) ?></li>
    <?php if ($m instanceof \App\Models\Llibre): ?>
        <li class="list-item">Pàgines: <?= $m->getNumeroPagines() ?></li>
    <?php elseif ($m instanceof \App\Models\Revista): ?>
        <li class="list-item">Número d'edició: <?= $m->getNumeroEdicio() ?></li>
    <?php elseif ($m instanceof \App\Models\DVD): ?>
        <li class="list-item">Durada: <?= e($m->getDuracioFormatada()) ?></li>
    <?php endif; ?>
    <?php if ($m instanceof \App\Interfaces\Reservable): ?>
        <li class="list-item">Reservat per: <?= e($m->getUsuariReserva() ?? 'ningú') ?></li>
    <?php endif; ?>
    <li class="list-item">Multa per dia de retard: <?= number_format($m->calcularMulta(1), 2, ',', '.') ?> €</li>
</ul>

<h2>Accions</h2>
<?php if (!$m->isDisponible()): ?>
    <p><a href="index.php?page=retorn&material_id=<?= $m->getId() ?>">Retornar aquest material</a></p>
<?php endif; ?>
<ul class="list-group">
<?php foreach ($biblioteca->getUsuaris() as $u): ?>
    <li class="list-item">
        <?= e($u->nom) ?>:
        <a href="index.php?page=prestec&material_id=<?= $m->getId() ?>&usuari_id=<?= $u->id ?>">Prestar</a> |
        <a href="index.php?page=reserva&material_id=<?= $m->getId() ?>&usuari_id=<?= $u->id ?>">Reservar</a>
    </li>
<?php endforeach; ?>
</ul>

<h2>Historial d'auditoria</h2>
<table class="table">
    <thead><tr><th>Data</th><th>Acció</th><th>Detalls</th></tr></thead>
    <tbody>
    <?php foreach ($m->obtenirHistorial() as $entrada): ?>
        <tr><td><?= e($entrada['data']) ?></td><td><?= e($entrada['accio']) ?></td><td><?= e($entrada['detalls']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (empty($m->obtenirHistorial())): ?>
        <tr><td colspan="3">Encara no hi ha accions registrades.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/_peu.php'; ?>
