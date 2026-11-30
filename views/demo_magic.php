<?php
// Demo: __toString, __call, __get i __set (incloent-hi un __set no permès)
$titolPagina = 'Demo mètodes màgics';
require __DIR__ . '/_capcalera.php';

$material = $biblioteca->cercarPerId(1);
$usuari = new \App\Models\Usuari(99, 'Usuari Demo', 'demo@mail.com'); // usuari temporal, no toca la sessió
?>
<h1>🔧 Demo: mètodes màgics</h1>

<h2>__toString</h2>
<pre><?= e($material) ?>

<?= e($usuari) ?></pre>

<h2>__call (Biblioteca)</h2>
<pre>getNom():       <?= e($biblioteca->getNom()) ?>

getLlibres():   <?= count($biblioteca->getLlibres()) ?> llibres
getRevistes():  <?= count($biblioteca->getRevistes()) ?> revistes
getDVDs():      <?= count($biblioteca->getDVDs()) ?> DVDs
getMaterials(): <?= count($biblioteca->getMaterials()) ?> materials
getUsuaris():   <?= count($biblioteca->getUsuaris()) ?> usuaris
<?php
try {
    $biblioteca->getInexistent();
} catch (\BadMethodCallException $e) {
    echo 'getInexistent(): BadMethodCallException -> ' . e($e->getMessage());
}
?></pre>

<h2>__get (Usuari)</h2>
<pre>nom:   <?= e($usuari->nom) ?>

email: <?= e($usuari->email) ?>

id:    <?= e($usuari->id) ?>

propietat inexistent: <?= var_export($usuari->inexistent, true) ?></pre>

<h2>__set (Usuari)</h2>
<pre><?php
$usuari->email = 'nou@mail.com';
echo "email canviat correctament: " . e($usuari->email) . "\n";
try {
    $usuari->nom = 'Un altre nom'; // No permès
} catch (\LogicException $e) {
    echo 'Canviar nom -> LogicException: ' . e($e->getMessage()) . "\n";
}
try {
    $usuari->email = 'correu-incorrecte'; // Email invàlid
} catch (\App\Exceptions\EmailInvalidException $e) {
    echo 'Email invàlid -> EmailInvalidException: ' . e($e->getMessage());
}
?></pre>
<?php require __DIR__ . '/_peu.php'; ?>
