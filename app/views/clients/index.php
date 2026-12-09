<?php
include __DIR__ . '/../partials/header.php';

$rows  = $res['rows'];
$total = $res['total'];
$cur   = $res['page'];
$pages = $res['pages'];
$hasFilter = ($q !== '' || $filtre !== '');

// URL de la liste avec les paramètres actuels (+ modifications demandées)
$params = ['q' => $q, 'filtre' => $filtre, 'tri' => $tri, 'ordre' => $ordre];
$link = function (array $merge = []) use ($params) {
  $p = array_filter(array_merge($params, $merge), fn($v) => $v !== '' && $v !== null);
  return '/clients' . ($p ? '?' . http_build_query($p) : '');
};

// En-tête de colonne triable : un clic trie, un second clic inverse l'ordre
$sortLink = function (string $col) use ($tri, $ordre, $link) {
  $next = ($tri === $col && $ordre === 'asc') ? 'desc' : 'asc';
  return $link(['tri' => $col, 'ordre' => $next, 'page' => 1]);
};
$ariaSort = fn(string $col) => $tri === $col ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none';
$arrow    = fn(string $col) => $tri === $col ? ($ordre === 'asc' ? ' ▲' : ' ▼') : '';

$from = $total === 0 ? 0 : ($cur - 1) * $res['parPage'] + 1;
$to   = $from === 0 ? 0 : $from + count($rows) - 1;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <div>
    <h1 class="h3 mb-0">Clients</h1>
    <p class="text-muted mb-0"><?= $total ?> client<?= $total > 1 ? 's' : '' ?><?= $hasFilter ? ' trouvé' . ($total > 1 ? 's' : '') : '' ?></p>
  </div>
</div>

<section class="card list-card">

  <!-- Recherche + filtre (envoyés en GET : l'URL est partageable et fonctionne avec « Précédent ») -->
  <form method="get" action="/clients" class="row g-2 align-items-end mb-4" role="search">
    <input type="hidden" name="tri" value="<?= h($tri) ?>">
    <input type="hidden" name="ordre" value="<?= h($ordre) ?>">

    <div class="col-12 col-md-6">
      <label for="q" class="form-label">Rechercher</label>
      <input type="search" id="q" name="q" class="form-control" maxlength="100"
             placeholder="Nom, prénom ou téléphone" value="<?= h($q) ?>">
    </div>

    <div class="col-12 col-md-3">
      <label for="filtre" class="form-label">Réservations</label>
      <select id="filtre" name="filtre" class="form-select">
        <option value="">Tous les clients</option>
        <option value="avec" <?= $filtre === 'avec' ? 'selected' : '' ?>>Avec réservation</option>
        <option value="sans" <?= $filtre === 'sans' ? 'selected' : '' ?>>Sans réservation</option>
      </select>
    </div>

    <div class="col-12 col-md-3 d-flex gap-2">
      <button type="submit" class="btn btn-primary flex-grow-1">Appliquer</button>
      <?php if ($hasFilter): ?>
        <a href="<?= h($link(['q' => '', 'filtre' => '', 'page' => 1])) ?>" class="btn btn-outline-secondary">Réinitialiser</a>
      <?php endif; ?>
    </div>
  </form>

  <?php if ($total === 0): ?>

    <!-- État vide -->
    <div class="text-center py-5">
      <?php if ($totalAll === 0): ?>
        <p class="h5">Aucun client pour le moment</p>
        <p class="text-muted mb-0">Les clients enregistrés apparaîtront ici.</p>
      <?php else: ?>
        <p class="h5">Aucun résultat</p>
        <p class="text-muted">Aucun client ne correspond à votre recherche.</p>
        <a href="<?= h($link(['q' => '', 'filtre' => '', 'page' => 1])) ?>" class="btn btn-outline-secondary">Voir tous les clients</a>
      <?php endif; ?>
    </div>

  <?php else: ?>

    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead>
          <tr>
            <th scope="col" aria-sort="<?= $ariaSort('nom') ?>"><a href="<?= h($sortLink('nom')) ?>" class="th-sort">Nom<?= $arrow('nom') ?></a></th>
            <th scope="col" aria-sort="<?= $ariaSort('prenom') ?>"><a href="<?= h($sortLink('prenom')) ?>" class="th-sort">Prénom<?= $arrow('prenom') ?></a></th>
            <th scope="col" aria-sort="<?= $ariaSort('telephone') ?>"><a href="<?= h($sortLink('telephone')) ?>" class="th-sort">Téléphone<?= $arrow('telephone') ?></a></th>
            <th scope="col" class="text-end" aria-sort="<?= $ariaSort('reservations') ?>"><a href="<?= h($sortLink('reservations')) ?>" class="th-sort">Réservations<?= $arrow('reservations') ?></a></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $c): ?>
          <tr>
            <td><?= h($c['nom']) ?></td>
            <td><?= h($c['prenom']) ?></td>
            <td><?= h($c['telephone']) ?></td>
            <td class="text-end">
              <?php if ((int)$c['nb_reservations'] > 0): ?>
                <span class="badge bg-primary"><?= (int)$c['nb_reservations'] ?></span>
              <?php else: ?>
                <span class="text-muted">0</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mt-4 gap-2">
      <p class="text-muted mb-0">Affichage de <?= $from ?> à <?= $to ?> sur <?= $total ?></p>

      <?php if ($pages > 1):
        $start = max(1, $cur - 2);
        $end   = min($pages, $cur + 2);
      ?>
      <nav aria-label="Pagination des clients">
        <ul class="pagination mb-0">
          <li class="page-item <?= $cur <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= h($link(['page' => max(1, $cur - 1)])) ?>" <?= $cur <= 1 ? 'tabindex="-1" aria-disabled="true"' : '' ?>>Précédent</a>
          </li>

          <?php if ($start > 1): ?>
            <li class="page-item"><a class="page-link" href="<?= h($link(['page' => 1])) ?>">1</a></li>
            <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
          <?php endif; ?>

          <?php for ($i = $start; $i <= $end; $i++): ?>
            <li class="page-item <?= $i === $cur ? 'active' : '' ?>">
              <a class="page-link" href="<?= h($link(['page' => $i])) ?>" <?= $i === $cur ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            </li>
          <?php endfor; ?>

          <?php if ($end < $pages): ?>
            <?php if ($end < $pages - 1): ?><li class="page-item disabled"><span class="page-link">…</span></li><?php endif; ?>
            <li class="page-item"><a class="page-link" href="<?= h($link(['page' => $pages])) ?>"><?= $pages ?></a></li>
          <?php endif; ?>

          <li class="page-item <?= $cur >= $pages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= h($link(['page' => min($pages, $cur + 1)])) ?>" <?= $cur >= $pages ? 'tabindex="-1" aria-disabled="true"' : '' ?>>Suivant</a>
          </li>
        </ul>
      </nav>
      <?php endif; ?>
    </div>

  <?php endif; ?>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
