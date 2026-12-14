<?php ob_start(); ?>
<h1>Motos et pannes</h1>
<?php if (!empty($error)): ?><p style="color:#b00"><?= htmlspecialchars($error) ?></p><?php endif; ?>
 
<h2>Déclarer une panne</h2>
<form method="post" action="/pannes">
  <label for="moto">Moto</label>
  <select name="moto" id="moto" required>
    <option value="">Choisir une moto</option>
    <?php foreach ($motos as $m): ?>
      <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
    <?php endforeach; ?>
  </select>
  <label for="date_debut">Début</label>
  <input type="date" name="date_debut" id="date_debut" required>
  <label for="date_fin">Fin (vide si en cours)</label>
  <input type="date" name="date_fin" id="date_fin">
  <button type="submit">Enregistrer</button>
</form>
 
<h2>Motos disponibles</h2>
<form method="get" action="/motos">
  <label for="jour">Date</label>
  <input type="date" name="jour" id="jour" value="<?= htmlspecialchars($jour) ?>">
  <input type="hidden" name="mois" value="<?= htmlspecialchars($mois) ?>">
  <button type="submit">Voir</button>
</form>
<?php if (empty($disponibles)): ?>
  <p>Aucune moto disponible.</p>
<?php else: ?>
  <ul>
    <?php foreach ($disponibles as $d): ?>
      <li><?= htmlspecialchars($d['immatriculation']) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
 
<h2>Taux de pannes du mois</h2>
<form method="get" action="/motos">
  <label for="mois">Mois</label>
  <input type="month" name="mois" id="mois" value="<?= htmlspecialchars($mois) ?>">
  <input type="hidden" name="jour" value="<?= htmlspecialchars($jour) ?>">
  <button type="submit">Voir</button>
</form>
<table border="1" cellpadding="6">
  <tr><th>Moto</th><th>Jours en panne</th><th>Taux</th></tr>
  <?php foreach ($taux as $t): ?>
    <tr>
      <td><?= htmlspecialchars($t['immatriculation']) ?></td>
      <td><?= $t['jours'] ?></td>
      <td><?= number_format($t['taux'], 1, ',', ' ') ?> %</td>
    </tr>
  <?php endforeach; ?>
</table>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
 