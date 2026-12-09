<?php
include __DIR__ . '/../partials/header.php';
$s = DepartRepository::STATUTS[$depart['statut']] ?? ['label' => $depart['statut'], 'badge' => 'bg-secondary'];
$statutsRes = ['CONFIRMEE' => 'bg-success', 'EN_ATTENTE' => 'bg-warning text-dark', 'ANNULEE' => 'bg-secondary'];
?>

<p class="mb-2"><a href="/departs">← Retour aux départs</a></p>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
  <h1 class="h3 mb-0">
    <?= h($depart['ville_depart']) ?> → <?= h($depart['ville_arrivee']) ?>
    <span class="badge <?= h($s['badge']) ?> fs-6 align-middle"><?= h($s['label']) ?></span>
  </h1>
  <?php if (Auth::can('depart.edit')): ?>
    <a href="/departs/<?= (int)$depart['id'] ?>/modifier" class="btn btn-outline-primary">Modifier</a>
  <?php endif; ?>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6">
    <section class="card h-100">
      <h2 class="h5">Départ</h2>
      <dl class="mb-0">
        <dt>Date et heure</dt><dd><?= h(fdate($depart['date_depart'])) ?> à <?= h(fheure($depart['heure_depart'])) ?></dd>
        <dt>Trajet</dt>
        <dd><?= h($depart['ville_depart']) ?> → <?= h($depart['ville_arrivee']) ?>
          <?php if ($depart['distance_km']): ?>· <?= h($depart['distance_km']) ?> km<?php endif; ?>
          <?php if ($depart['duree_estimee']): ?>· <?= h($depart['duree_estimee']) ?><?php endif; ?></dd>
        <dt>Tarif par place</dt><dd><?= h(ar($depart['tarif_base'])) ?></dd>
      </dl>
    </section>
  </div>
  <div class="col-md-6">
    <section class="card h-100">
      <h2 class="h5">Véhicule et chauffeur</h2>
      <dl class="mb-0">
        <dt>Véhicule</dt><dd><?= h($depart['immatriculation']) ?> · <?= h($depart['marque']) ?> <?= h($depart['modele']) ?></dd>
        <dt>Places</dt>
        <dd>
          <?= (int)$depart['places_prises'] ?> réservée<?= $depart['places_prises'] > 1 ? 's' : '' ?> sur <?= (int)$depart['capacite'] ?>
          <?php if ((int)$depart['places_dispo'] <= 0): ?><span class="badge bg-danger">Complet</span>
          <?php else: ?>(<?= (int)$depart['places_dispo'] ?> libre<?= $depart['places_dispo'] > 1 ? 's' : '' ?>)<?php endif; ?>
        </dd>
        <dt>Chauffeur</dt><dd><?= h(trim($depart['chauffeur_prenom'] . ' ' . $depart['chauffeur_nom'])) ?><?= $depart['chauffeur_tel'] ? ' · ' . h($depart['chauffeur_tel']) : '' ?></dd>
      </dl>
    </section>
  </div>
</div>

<section class="card list-card">
  <h2 class="h5">Réservations (<?= count($reservations) ?>)</h2>

  <?php if (!$reservations): ?>
    <p class="text-muted mb-0">Aucune réservation pour ce départ.</p>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr><th>N°</th><th>Client</th><th>Téléphone</th><th class="text-end">Places</th><th>Statut</th></tr>
        </thead>
        <tbody>
          <?php foreach ($reservations as $r): ?>
          <tr>
            <td><?= h($r['numero_reservation']) ?></td>
            <td><?= h(trim($r['prenom'] . ' ' . $r['nom'])) ?></td>
            <td><?= h($r['telephone']) ?></td>
            <td class="text-end"><?= (int)$r['nombre_places'] ?></td>
            <td><span class="badge <?= h($statutsRes[$r['statut']] ?? 'bg-secondary') ?>"><?= h($r['statut']) ?></span></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>
