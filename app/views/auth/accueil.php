<?php
$pageTitle = 'Accueil';
$active    = 'accueil';
$nomComplet = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));
$info = Auth::roleInfo($user['role'] ?? null);
include __DIR__ . '/../partials/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <section class="card">
      <header class="card-header text-center">
        <h1 class="h4">Bienvenue <?= h($nomComplet) ?> !</h1>
      </header>
      <div class="card-body">
        <p class="text-center">
          Vous êtes connecté en tant que
          <span class="badge <?= h($info['badge']) ?>"><?= h($info['label']) ?></span>
        </p>
        <?php if ($info['msg'] !== ''): ?>
          <p class="text-center text-muted"><?= h($info['msg']) ?></p>
        <?php endif; ?>

        <ul class="list-group list-group-flush mb-4">
          <li class="list-group-item"><strong>Email :</strong> <?= h($user['email'] ?? '') ?></li>
          <li class="list-group-item"><strong>Téléphone :</strong> <?= h($user['telephone'] ?? '') ?></li>
        </ul>

        <div class="d-grid gap-2">
          <?php if (Auth::can('depart.view')): ?><a href="/departs" class="btn btn-primary">Voir les départs</a><?php endif; ?>
          <?php if (Auth::can('trajet.view')): ?><a href="/trajets" class="btn btn-outline-primary">Voir les trajets</a><?php endif; ?>
          <?php if (Auth::can('client.view')): ?><a href="/clients" class="btn btn-outline-primary">Voir les clients</a><?php endif; ?>
        </div>
      </div>
    </section>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
