<?php
// Demo: provoca i captura cadascuna de les 5 excepcions personalitzades
$titolPagina = 'Demo excepcions';
require __DIR__ . '/_capcalera.php';

// Biblioteca nova, perquè la demo no modifiqui les dades de la sessió
$demo = \App\Data\DataGenerator::crear();

$proves = [
    'MaterialNoTrobatException'     => fn() => $demo->prestarMaterial(999, 1),
    'UsuariNoTrobatException'       => fn() => $demo->prestarMaterial(2, 999),
    'MaterialNoDisponibleException' => fn() => $demo->reservarMaterial(5, 1), // 5 és una revista
    'MaterialNoPrestatException'    => fn() => $demo->retornarMaterial(2),     // el 2 no està prestat
    'EmailInvalidException'         => fn() => new \App\Models\Usuari(9, 'Proves', 'email-incorrecte'),
];
?>
<h1>🔧 Demo: excepcions</h1>
<table class="table">
    <thead><tr><th>Excepció esperada</th><th>Capturada</th><th>Missatge</th></tr></thead>
    <tbody>
    <?php foreach ($proves as $nom => $prova): ?>
        <?php
        try {
            $prova();
            $capturada = '(cap excepció)';
            $missatge = '';
        } catch (\App\Exceptions\MaterialNoDisponibleException $e) {
            $capturada = (new \ReflectionClass($e))->getShortName();
            $missatge = (string) $e; // __toString() personalitzat
        } catch (\Exception $e) {
            $capturada = (new \ReflectionClass($e))->getShortName();
            $missatge = $e->getMessage();
        }
        ?>
        <tr><td><?= e($nom) ?></td><td><?= e($capturada) ?></td><td><?= e($missatge) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/_peu.php'; ?>
