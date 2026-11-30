<?php
// Demo: classes de l'espai de noms App\ carregades per l'autoloader PSR-4
$titolPagina = 'Demo autoload';
require __DIR__ . '/_capcalera.php';

$classes = array_filter(get_declared_classes(), fn($c) => str_starts_with($c, 'App\\'));
sort($classes);
?>
<h1>🔧 Demo: autoloading PSR-4</h1>
<p>Classes carregades a aquesta petició: <?= count($classes) ?></p>
<ul class="list-group">
<?php foreach ($classes as $c): ?>
    <li class="list-item"><?= e($c) ?></li>
<?php endforeach; ?>
</ul>
<?php require __DIR__ . '/_peu.php'; ?>
