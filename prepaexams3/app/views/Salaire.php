<?php ob_start(); ?>
<h1>Salaire journalier des livreurs</h1>
<table border="1" cellpadding="6">
  <tr>
    <th>Jour</th><th>Livreur</th><th>Moto</th><th>Versement (Ar)</th>
    <th>Minimum (Ar)</th><th>Taux</th><th>Salaire (Ar)</th>
  </tr>
  <?php foreach ($salaires as $s): ?>
    <tr>
      <td><?= htmlspecialchars($s['jour']) ?></td>
      <td><?= htmlspecialchars($s['nom']) ?></td>
      <td><?= htmlspecialchars($s['immatriculation']) ?></td>
      <td><?= number_format($s['versement'], 0, ',', ' ') ?></td>
      <td><?= number_format((float) $s['minimum'], 0, ',', ' ') ?></td>
      <td><?= $s['pourcentage'] ?> %</td>
      <td><?= number_format($s['salaire'], 0, ',', ' ') ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
 