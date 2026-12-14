<?php ob_start(); ?>
<h1>Formulaire de tournee</h1>
<?php if (!empty($success)): ?><p style="color:#070"><?= htmlspecialchars($success) ?></p><?php endif; ?>
<?php if (!empty($error)): ?><p style="color:#b00"><?= htmlspecialchars($error) ?></p><?php endif; ?>
 
<form method="post" action="/tourneeForm">
 
  <p>
    <label for="motoid">Moto</label>
    <select name="moto" id="motoid" required>
      <option value="">Choisir une moto</option>
      <?php foreach ($moto as $m): ?>
        <option value="<?= $m['id'] ?>" <?= ($_POST['moto'] ?? '') == $m['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($m['immatriculation']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </p>
 
  <p>
    <label for="livreurid">Livreur</label>
    <select name="livreur" id="livreurid" required>
      <option value="">Choisir un livreur</option>
      <?php foreach ($livreur as $l): ?>
        <option value="<?= $l['id'] ?>" <?= ($_POST['livreur'] ?? '') == $l['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($l['nom']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </p>
 
  <p>
    <label for="trajetid">Trajet</label>
    <select name="trajet" id="trajetid" required>
      <option value="">Choisir un trajet</option>
      <?php foreach ($trajet as $t): ?>
        <option value="<?= $t['id'] ?>" <?= ($_POST['trajet'] ?? '') == $t['id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($t['depot'] . ' - ' . $t['zone'] . ' (' . $t['distance_km'] . ' km)') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </p>
 
  <p>
    <label for="debut">Début</label>
    <input type="datetime-local" name="date_heure_debut" id="debut" required
           value="<?= htmlspecialchars($_POST['date_heure_debut'] ?? '') ?>">
  </p>
 
  <p>
    <label for="fin">Fin</label>
    <input type="datetime-local" name="date_heure_fin" id="fin" required
           value="<?= htmlspecialchars($_POST['date_heure_fin'] ?? '') ?>">
  </p>
 
  <p>
    <label for="recette">Recette (Ar)</label>
    <input type="number" name="recette" id="recette" min="0" required
           value="<?= htmlspecialchars($_POST['recette'] ?? '') ?>">
  </p>
 
  <p>
    <label for="carburant">Carburant (Ar)</label>
    <input type="number" name="carburant" id="carburant" min="0" required
           value="<?= htmlspecialchars($_POST['carburant'] ?? '') ?>">
  </p>
 
  <button type="submit">Enregistrer</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php'; 
 