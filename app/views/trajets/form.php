<?php
include __DIR__ . '/../partials/header.php';
$editing = $trajet !== null;
$action  = $editing ? '/trajets/' . (int)$trajet['id'] . '/modifier' : '/trajets';
$val = fn(string $k) => (string)($values[$k] ?? '');
$err = fn(string $k) => $errors[$k] ?? null;
$cls = fn(string $k) => 'form-control' . ($err($k) ? ' is-invalid' : '');
$clsSel = fn(string $k) => 'form-select' . ($err($k) ? ' is-invalid' : '');
?>

<p class="mb-2"><a href="/trajets">← Annuler</a></p>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <section class="card">
      <h1 class="h4 mb-4"><?= $editing ? 'Modifier le trajet' : 'Nouveau trajet' ?></h1>

      <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">Le formulaire contient des erreurs. Corrigez les champs signalés.</div>
      <?php endif; ?>

      <form method="post" action="<?= h($action) ?>" novalidate data-once>
        <?= csrf_field() ?>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="id_ville_depart" class="form-label">Ville de départ</label>
            <select id="id_ville_depart" name="id_ville_depart" class="<?= $clsSel('id_ville_depart') ?>" required>
              <option value="">— Choisir —</option>
              <?php foreach ($villes as $v): ?>
                <option value="<?= (int)$v['id'] ?>" <?= $val('id_ville_depart') === (string)$v['id'] ? 'selected' : '' ?>><?= h($v['nom_ville']) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if ($err('id_ville_depart')): ?><div class="invalid-feedback"><?= h($err('id_ville_depart')) ?></div><?php endif; ?>
          </div>
          <div class="col-md-6 mb-3">
            <label for="id_ville_arrivee" class="form-label">Ville d'arrivée</label>
            <select id="id_ville_arrivee" name="id_ville_arrivee" class="<?= $clsSel('id_ville_arrivee') ?>" required>
              <option value="">— Choisir —</option>
              <?php foreach ($villes as $v): ?>
                <option value="<?= (int)$v['id'] ?>" <?= $val('id_ville_arrivee') === (string)$v['id'] ? 'selected' : '' ?>><?= h($v['nom_ville']) ?></option>
              <?php endforeach; ?>
            </select>
            <?php if ($err('id_ville_arrivee')): ?><div class="invalid-feedback"><?= h($err('id_ville_arrivee')) ?></div><?php endif; ?>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4 mb-3">
            <label for="tarif_base" class="form-label">Tarif par place (Ar)</label>
            <input type="text" inputmode="numeric" id="tarif_base" name="tarif_base" class="<?= $cls('tarif_base') ?>" value="<?= h($val('tarif_base')) ?>" required>
            <?php if ($err('tarif_base')): ?><div class="invalid-feedback"><?= h($err('tarif_base')) ?></div><?php endif; ?>
          </div>
          <div class="col-md-4 mb-3">
            <label for="distance_km" class="form-label">Distance (km)</label>
            <input type="text" inputmode="decimal" id="distance_km" name="distance_km" class="<?= $cls('distance_km') ?>" value="<?= h($val('distance_km')) ?>">
            <?php if ($err('distance_km')): ?><div class="invalid-feedback"><?= h($err('distance_km')) ?></div><?php endif; ?>
          </div>
          <div class="col-md-4 mb-3">
            <label for="duree_estimee" class="form-label">Durée estimée</label>
            <input type="text" id="duree_estimee" name="duree_estimee" class="<?= $cls('duree_estimee') ?>" maxlength="50" placeholder="ex. 9 heures" value="<?= h($val('duree_estimee')) ?>">
            <?php if ($err('duree_estimee')): ?><div class="invalid-feedback"><?= h($err('duree_estimee')) ?></div><?php endif; ?>
          </div>
        </div>

        <div class="form-check mb-4">
          <input type="checkbox" id="actif" name="actif" value="1" class="form-check-input" <?= $val('actif') !== '' ? 'checked' : '' ?>>
          <label for="actif" class="form-check-label">Trajet actif (proposé pour de nouveaux départs)</label>
        </div>

        <button type="submit" class="btn btn-primary w-100"><?= $editing ? 'Enregistrer les modifications' : 'Créer le trajet' ?></button>
      </form>
    </section>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
