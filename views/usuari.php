<?php
// Vista: perfil de l'usuari (préstecs actius) o historial de préstecs (&action=prestecs)
$titolPagina = 'Perfil d\'usuari';
$id = (int) ($_GET['id'] ?? 0);
$u = $biblioteca->cercarUsuari($id);
if ($u === null) {
    throw new \App\Exceptions\UsuariNoTrobatException("No existeix cap usuari amb ID $id");
}
$historial = ($_GET['action'] ?? '') === 'prestecs';
$prestecs = $historial
    ? $biblioteca->llistarPrestecsUsuari($id)
    : array_filter($biblioteca->llistarPrestecsUsuari($id), fn($p) => $p->estaActiu());
require __DIR__ . '/_capcalera.php';
?>
<h1>👤 <?= e($u->nom) ?></h1>
<?php foreach ($u->obtenirNotificacions() as $n): ?>
    <div class="missatge"><?= e($n) ?></div>
<?php endforeach; ?>
<ul class="list-group">
    <li class="list-item">ID: <?= $u->id ?></li>
    <li class="list-item">Email: <?= e($u->email) ?></li>
    <li class="list-item">Data de registre: <?= $u->dataRegistre->format('d/m/Y H:i') ?></li>
    <li class="list-item">Resum: <?= e((string) $u) ?></li>
</ul>

<h2><?= $historial ? 'Historial de préstecs' : 'Préstecs actius' ?></h2>
<p>
    <a href="index.php?page=usuari&id=<?= $u->id ?>">Préstecs actius</a> |
    <a href="index.php?page=usuari&id=<?= $u->id ?>&action=prestecs">Historial de préstecs</a>
</p>
<table class="table">
    <thead><tr><th>Material</th><th>Data préstec</th><th>Retorn</th><th>Estat</th><th>Accions</th></tr></thead>
    <tbody>
    <?php foreach ($prestecs as $p): ?>
        <tr class="<?= $p->estaActiu() && $p->estaVencut() ? 'vencut' : '' ?>">
            <td><?= e($p->getMaterial()->getTitol()) ?></td>
            <td><?= $p->getDataPrestec()->format('d/m/Y') ?></td>
            <td><?= $p->getDataRetorn() ? $p->getDataRetorn()->format('d/m/Y') : '-' ?></td>
            <td><?= $p->estaActiu() ? ($p->estaVencut() ? 'Vençut' : 'Actiu') : 'Retornat' ?></td>
            <td>
                <?php if ($p->estaActiu()): ?>
                    <a href="index.php?page=retorn&material_id=<?= $p->getMaterial()->getId() ?>">Retornar</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (empty($prestecs)): ?>
        <tr><td colspan="5">No hi ha préstecs.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<?php require __DIR__ . '/_peu.php'; ?>
