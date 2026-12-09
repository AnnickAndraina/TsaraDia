<?php
include __DIR__ . '/../partials/header.php';

$rows  = $res['rows'];
$total = $res['total'];
$hasFilter = ($q !== '' || $actif !== '');
$params = ['q' => $q, 'actif' => $actif, 'tri' => $tri, 'ordre' => $ordre];
$link   = fn(array $m = []) => list_url('/trajets', $params, $m);
$reset  = list_url('/trajets', ['tri' => $tri, 'ordre' => $ordre]);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <div>
    <h1 class="h3 mb-0">Trajets</h1>
    <p class="text-muted mb-0"><?= $total ?> trajet<?= $total > 1 ? 's' : '' ?><?= $hasFilter ? ' trouvé' . ($total > 1 ? 's' : '') : '' ?></p>
  </div>
  <?php if (Auth::can('trajet.edit')): ?>
    <a href="/trajets/nouveau" class="btn btn-primary">Nouveau trajet</a>
  <?php endif; ?>
</div>

<section class="card list-card">

  <form method="get" action="/trajets" class="row g-2 align-items-end mb-4" role="search">
    <input type="hidden" name="tri" value="<?= h($tri) ?>">
    <input type="hidden" name="ordre" value="<?= h($ordre) ?>">

    <div class="col-12 col-md-6">
      <label for="q" class="form-label">Rechercher</label>
      <input type="search" id="q" name="q" class="form-control" maxlength="100" placeholder="Ville de départ ou d'arrivée" value="<?= h($q) ?>">
    </div>
    <div class="col-12 col-md-3">
      <label for="actif" class="form-label">État</label>
      <select id="actif" name="actif" class="form-select">
        <option value="">Tous</option>
        <option value="oui" <?= $actif === 'oui' ? 'selected' : '' ?>>Actifs</option>
        <option value="non" <?= $actif === 'non' ? 'selected' : '' ?>>Inactifs</option>
      </select>
    </div>
    <div class="col-12 col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-primary flex-grow-1">Appliquer</button>
      <?php if ($hasFilter): ?><a href="<?= h($reset) ?>" class="btn btn-outline-secondary">Réinitialiser</a><?php endif; ?>
    </div>
  </form>

  <?php if ($total === 0): ?>
    <div class="text-center py-5">
      <?php if ($totalAll === 0): ?>
        <p class="h5">Aucun trajet pour le moment</p>
      <?php else: ?>
        <p class="h5">Aucun résultat</p>
        <p class="text-muted">Aucun trajet ne correspond à votre recherche.</p>
        <a href="<?= h($reset) ?>" class="btn btn-outline-secondary">Voir tous les trajets</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <?= sort_th('Trajet', 'trajet', '/trajets', $params, $tri, $ordre) ?>
            <?= sort_th('Distance', 'distance', '/trajets', $params, $tri, $ordre, 'text-end') ?>
            <th scope="col">Durée</th>
            <?= sort_th('Tarif', 'tarif', '/trajets', $params, $tri, $ordre, 'text-end') ?>
            <?= sort_th('Départs', 'departs', '/trajets', $params, $tri, $ordre, 'text-end') ?>
            <th scope="col">État</th>
            <th scope="col"><span class="visually-hidden">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $t): ?>
          <tr>
            <td><?= h($t['ville_depart']) ?> → <?= h($t['ville_arrivee']) ?></td>
            <td class="text-end"><?= $t['distance_km'] !== null ? h(rtrim(rtrim(number_format((float)$t['distance_km'], 2, ',', ' '), '0'), ',')) . ' km' : '—' ?></td>
            <td><?= h($t['duree_estimee'] ?: '—') ?></td>
            <td class="text-end"><?= h(ar($t['tarif_base'])) ?></td>
            <td class="text-end">
              <?php if ((int)$t['nb_departs'] > 0): ?>
                <a href="/departs?trajet=<?= (int)$t['id'] ?>"><?= (int)$t['nb_departs'] ?></a>
              <?php else: ?><span class="text-muted">0</span><?php endif; ?>
            </td>
            <td><span class="badge <?= $t['actif'] ? 'bg-success' : 'bg-secondary' ?>"><?= $t['actif'] ? 'Actif' : 'Inactif' ?></span></td>
            <td class="text-end">
              <?php if (Auth::can('trajet.edit')): ?>
                <a href="/trajets/<?= (int)$t['id'] ?>/modifier" class="btn btn-sm btn-outline-secondary">Modifier</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php $pgRes = $res; $pgLink = $link; $pgLabel = 'trajets'; include __DIR__ . '/../partials/pagination.php'; ?>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
