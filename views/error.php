<?php
// Vista: mostra l'error capturat pel router ($error), sense cap Fatal error
$titolPagina = 'Error';
require __DIR__ . '/_capcalera.php';
?>
<h1>⚠️ Error</h1>
<div class="error"><?= e($error) ?></div>
<p><a href="index.php">Tornar a l'inici</a></p>
<?php require __DIR__ . '/_peu.php'; ?>
