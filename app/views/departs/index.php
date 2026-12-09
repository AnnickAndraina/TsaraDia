<?php
include __DIR__ . '/../partials/header.php';

$rows  = $res['rows'];
$total = $res['total'];
$hasFilter = ($q !== '' || $statut !== '' || $trajet > 0);
$params = ['q' => $q, 'statut' => $statut, 'trajet' => $trajet ?: '', 'tri' => $tri, 'ordre' => $ordre];
$link   = fn(array $m = []) => list_url('/departs', $params, $m);
$reset  = list_url('/departs', ['tri' => $tri, 'ordre' => $ordre]);
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <div>
    <h1 class="h3 mb-0">Départs</h1>
    <p class="text-muted mb-0"><?= $total ?> départ<?= $total > 1 ? 's' : '' ?><?= $hasFilter ? ' trouvé' . ($total > 1 ? 's' : '') : '' ?></p>
  </div>
  <?php if (Auth::can('depart.edit')): ?>
    <a href="/departs/nouveau" class="btn btn-primary">Nouveau départ</a>
  <?php endif; ?>
</div>

<section class="card list-card">

  <form method="get" action="/departs" class="row g-2 align-items-end mb-4" role="search">
    <input type="hidden" name="tri" value="<?= h($tri) ?>">
    <input type="hidden" name="ordre" value="<?= h($ordre) ?>">

    <div class="col-12 col-md-4">
      <label for="q" class="form-label">Rechercher</label>
      <input type="search" id="q" name="q" class="form-control" maxlength="100"
             placeholder="Ville, véhicule ou chauffeur" value="<?= h($q) ?>">
    </div>
    <div class="col-6 col-md-3">
      <label for="trajet" class="form-label">Trajet</label>
      <select id="trajet" name="trajet" class="form-select">
        <option value="">Tous les trajets</option>
        <?php foreach ($trajets as $t): ?>
          <option value="<?= (int)$t['id'] ?>" <?= $trajet === (int)$t['id'] ? 'selected' : '' ?>><?= h($t['label']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-6 col-md-2">
      <label for="statut" class="form-label">Statut</label>
      <select id="statut" name="statut" class="form-select">
        <option value="">Tous</option>
        <?php foreach (DepartRepository::STATUTS as $k => $s): ?>
          <option value="<?= h($k) ?>" <?= $statut === $k ? 'selected' : '' ?>><?= h($s['label']) ?></option>
        <?php endforeach; ?>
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
        <p class="h5">Aucun départ pour le moment</p>
        <p class="text-muted mb-0">Les départs planifiés apparaîtront ici.</p>
      <?php else: ?>
        <p class="h5">Aucun résultat</p>
        <p class="text-muted">Aucun départ ne correspond à votre recherche.</p>
        <a href="<?= h($reset) ?>" class="btn btn-outline-secondary">Voir tous les départs</a>
      <?php endif; ?>
    </div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <?= sort_th('Trajet', 'trajet', '/departs', $params, $tri, $ordre) ?>
            <?= sort_th('Date', 'date', '/departs', $params, $tri, $ordre) ?>
            <th scope="col">Heure</th>
            <th scope="col">Véhicule</th>
            <?= sort_th('Places libres', 'places', '/departs', $params, $tri, $ordre, 'text-end') ?>
            <?= sort_th('Tarif', 'tarif', '/departs', $params, $tri, $ordre, 'text-end') ?>
            <th scope="col">Statut</th>
            <th scope="col"><span class="visually-hidden">Actions</span></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $d):
            $s = DepartRepository::STATUTS[$d['statut']] ?? ['label' => $d['statut'], 'badge' => 'bg-secondary'];
          ?>
          <tr>
            <td><a href="/departs/<?= (int)$d['id'] ?>"><?= h($d['ville_depart']) ?> → <?= h($d['ville_arrivee']) ?></a></td>
            <td><?= h(fdate($d['date_depart'])) ?></td>
            <td><?= h(fheure($d['heure_depart'])) ?></td>
            <td><?= h($d['immatriculation']) ?></td>
            <td class="text-end">
              <?php if ((int)$d['places_dispo'] <= 0): ?>
                <span class="badge bg-danger">Complet</span>
              <?php else: ?>
                <?= (int)$d['places_dispo'] ?> / <?= (int)$d['capacite'] ?>
              <?php endif; ?>
            </td>
            <td class="text-end"><?= h(ar($d['tarif_base'])) ?></td>
            <td><span class="badge <?= h($s['badge']) ?>"><?= h($s['label']) ?></span></td>
            <td class="text-end text-nowrap">
              <a href="/departs/<?= (int)$d['id'] ?>" class="btn btn-sm btn-outline-primary">Voir</a>
              <?php if (Auth::can('depart.edit')): ?>
                <a href="/departs/<?= (int)$d['id'] ?>/modifier" class="btn btn-sm btn-outline-secondary">Modifier</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php $pgRes = $res; $pgLink = $link; $pgLabel = 'départs'; include __DIR__ . '/../partials/pagination.php'; ?>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
