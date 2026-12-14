<?php ob_start(); ?>
<h1>Bénéfices</h1>
 
<h2>Par moto</h2>
<table border="1" cellpadding="6">
  <tr><th>Moto</th><th>Bénéfice (Ar)</th></tr>
  <?php foreach ($parMoto as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['immatriculation']) ?></td>
      <td><?= number_format($l['benefice'], 0, ',', ' ') ?></td>
    </tr>
  <?php endforeach; ?>
</table>
 
<h2>Par jour</h2>
<table border="1" cellpadding="6">
  <tr><th>Jour</th><th>Bénéfice (Ar)</th></tr>
  <?php foreach ($parJour as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['jour']) ?></td>
      <td><?= number_format($l['benefice'], 0, ',', ' ') ?></td>
    </tr>
  <?php endforeach; ?>
</table>
 
<h2>Tournée la plus rentable de chaque jour</h2>
<table border="1" cellpadding="6">
  <tr><th>Jour</th><th>Heure</th><th>Moto</th><th>Livreur</th><th>Zone</th><th>Bénéfice (Ar)</th></tr>
  <?php foreach ($meilleures as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['jour']) ?></td>
      <td><?= htmlspecialchars($l['heure']) ?></td>
      <td><?= htmlspecialchars($l['immatriculation']) ?></td>
      <td><?= htmlspecialchars($l['nom']) ?></td>
      <td><?= htmlspecialchars($l['zone']) ?></td>
      <td><?= number_format($l['benefice'], 0, ',', ' ') ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
 