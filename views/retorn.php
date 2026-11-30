<?php
// Vista: retorna un material (?material_id=X) i mostra la multa si n'hi ha
$titolPagina = 'Retorn';
$materialId = (int) ($_GET['material_id'] ?? 0);

// Busquem l'usuari del préstec actiu abans de tancar-lo (per a la notificació)
$usuari = null;
foreach ($biblioteca->llistarPrestecsActius() as $p) {
    if ($p->getMaterial()->getId() === $materialId) {
        $usuari = $p->getUsuari();
    }
}
$material = $biblioteca->cercarPerId($materialId);
$multa = $biblioteca->retornarMaterial($materialId);
$usuari?->afegirNotificacio('Material retornat: ' . $material->getTitol());
require __DIR__ . '/_capcalera.php';
?>
<h1>↩️ Retorn</h1>
<?php foreach ($usuari?->obtenirNotificacions() ?? [] as $n): ?>
    <div class="missatge"><?= e($n) ?></div>
<?php endforeach; ?>
<?php if ($multa > 0): ?>
    <div class="error">Retorn amb retard. Multa a pagar: <strong><?= number_format($multa, 2, ',', '.') ?> €</strong></div>
<?php else: ?>
    <div class="missatge">Retornat a temps. Multa: 0,00 €</div>
<?php endif; ?>
<p><?= e($material) ?></p>
<?php require __DIR__ . '/_peu.php'; ?>
