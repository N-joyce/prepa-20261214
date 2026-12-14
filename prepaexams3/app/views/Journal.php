<?php ob_start(); ?>
<h1>Journal par jour</h1>
 
<form method="get" action="/Journal">
  <label for="jour">Date</label>
  <input type="date" name="jour" id="jour" value="<?= htmlspecialchars($jour) ?>">
  <button type="submit">Filtrer</button>
  <a href="/journal">Tout afficher</a>
</form>
 
<?php if (empty($lignes)): ?>
  <p>Aucune tournée pour cette date.</p>
<?php else: ?>
  <table border="1" cellpadding="6">
    <tr>
      <th>Jour</th><th>Moto</th><th>Livreur</th>
      <th>Km</th><th>Recette (Ar)</th><th>Carburant (Ar)</th>
    </tr>
    <?php foreach ($lignes as $l): ?>
      <tr>
        <td><?= htmlspecialchars($l['jour']) ?></td>
        <td><?= htmlspecialchars($l['immatriculation']) ?></td>
        <td><?= htmlspecialchars($l['nom']) ?></td>
        <td><?= $l['km'] ?></td>
        <td><?= number_format($l['recette'], 0, ',', ' ') ?></td>
        <td><?= number_format($l['carburant'], 0, ',', ' ') ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
 