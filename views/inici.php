<?php
// Vista: Dashboard amb el resum del sistema
$titolPagina = 'Inici';
require __DIR__ . '/_capcalera.php';
$stats = $biblioteca->obtenirEstadistiques();
?>
<h1>📖 <?= e($biblioteca->getNom()) ?></h1>
<div class="stats-grid">
    <div class="stat-card"><h3>Total materials</h3><span class="number"><?= $stats['total'] ?></span></div>
    <div class="stat-card"><h3>Disponibles</h3><span class="number"><?= $stats['disponibles'] ?></span></div>
    <div class="stat-card"><h3>Prestats</h3><span class="number"><?= $stats['prestats'] ?></span></div>
    <div class="stat-card"><h3>Usuaris</h3><span class="number"><?= count($biblioteca->getUsuaris()) ?></span></div>
</div>
<p>Préstecs actius: <?= count($biblioteca->llistarPrestecsActius()) ?> · Reserves: <?= $stats['reservats'] ?></p>
<?php require __DIR__ . '/_peu.php'; ?>
