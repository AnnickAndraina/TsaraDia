<?php
include __DIR__ . '/../partials/header.php';
$editing = $depart !== null;
$action  = $editing ? '/departs/' . (int)$depart['id'] . '/modifier' : '/departs';
$val = fn(string $k) => (string)($values[$k] ?? '');
$err = fn(string $k) => $errors[$k] ?? null;
$cls = fn(string $k) => 'form-control' . ($err($k) ? ' is-invalid' : '');
$clsSel = fn(string $k) => 'form-select' . ($err($k) ? ' is-invalid' : '');
?>

<p class="mb-2"><a href="<?= $editing ? '/departs/' . (int)$depart['id'] : '/departs' ?>">← Annuler</a></p>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <section class="card">
      <h1 class="h4 mb-4"><?= $editing ? 'Modifier le départ' : 'Nouveau départ' ?></h1>

      <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">Le formulaire contient des erreurs. Corrigez les champs signalés.</div>
      <?php endif; ?>

      <form method="post" action="<?= h($action) ?>" novalidate data-once>
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="id_trajet" class="form-label">Trajet</label>
          <select id="id_trajet" name="id_trajet" class="<?= $clsSel('id_trajet') ?>" required>
            <option value="">— Choisir —</option>
            <?php foreach ($trajets as $t): ?>
              <option value="<?= (int)$t['id'] ?>" <?= $val('id_trajet') === (string)$t['id'] ? 'selected' : '' ?>>
                <?= h($t['label']) ?> (<?= h(ar($t['tarif_base'])) ?>)
              </option>
            <?php endforeach; ?>
          </select>
          <?php if ($err('id_trajet')): ?><div class="invalid-feedback"><?= h($err('id_trajet')) ?></div><?php endif; ?>
          <div class="form-text">Le tarif vient du trajet : pour le changer, modifiez le trajet.</div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="id_vehicule" class="form-label">Véhicule</label>
            <select id="id_vehicule" name="id_vehicule" class="<?= $clsSel('id_vehicule') ?>" required>
              <option value="">— Choisir —</option>
              <?php foreach ($vehicules as $v): ?>
                <option value="<?= (int)$v['id'] ?>" <?= $val('id_vehicule') === (string)$v['id'] ? 'selected' : '' ?>>
                  <?= h($v['immatriculation']) ?> · <?= h($v['marque']) ?> (<?= (int)$v['capacite'] ?> places)
                </option>
              <?php endforeach; ?>
            </select>
            <?php if ($err('id_vehicule')): ?><div class="invalid-feedback"><?= h($err('id_vehicule')) ?></div><?php endif; ?>
          </div>

          <div class="col-md-6 mb-3">
            <label for="id_chauffeur" class="form-label">Chauffeur</label>
            <select id="id_chauffeur" name="id_chauffeur" class="<?= $clsSel('id_chauffeur') ?>" required>
              <option value="">— Choisir —</option>
              <?php foreach ($chauffeurs as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= $val('id_chauffeur') === (string)$c['id'] ? 'selected' : '' ?>>
                  <?= h(trim($c['prenom'] . ' ' . $c['nom'])) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if ($err('id_chauffeur')): ?><div class="invalid-feedback"><?= h($err('id_chauffeur')) ?></div><?php endif; ?>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label for="date_depart" class="form-label">Date</label>
            <input type="date" id="date_depart" name="date_depart" class="<?= $cls('date_depart') ?>"
                   value="<?= h($val('date_depart')) ?>" required>
            <?php if ($err('date_depart')): ?><div class="invalid-feedback"><?= h($err('date_depart')) ?></div><?php endif; ?>
          </div>
          <div class="col-md-6 mb-3">
            <label for="heure_depart" class="form-label">Heure</label>
            <input type="time" id="heure_depart" name="heure_depart" class="<?= $cls('heure_depart') ?>"
                   value="<?= h($val('heure_depart')) ?>" required>
            <?php if ($err('heure_depart')): ?><div class="invalid-feedback"><?= h($err('heure_depart')) ?></div><?php endif; ?>
          </div>
        </div>

        <?php if ($editing): ?>
        <div class="mb-3">
          <label for="statut" class="form-label">Statut</label>
          <select id="statut" name="statut" class="<?= $clsSel('statut') ?>">
            <?php foreach (DepartRepository::STATUTS as $k => $s): ?>
              <option value="<?= h($k) ?>" <?= $val('statut') === $k ? 'selected' : '' ?>><?= h($s['label']) ?></option>
            <?php endforeach; ?>
          </select>
          <?php if ($err('statut')): ?><div class="invalid-feedback"><?= h($err('statut')) ?></div><?php endif; ?>
        </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary w-100"><?= $editing ? 'Enregistrer les modifications' : 'Créer le départ' ?></button>
      </form>
    </section>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
