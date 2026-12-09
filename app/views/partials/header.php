<?php
// Variables optionnelles : $pageTitle (titre de l'onglet), $active (lien du menu à surligner)
$authUser  = Auth::user();
$pageTitle = $pageTitle ?? 'TsaraDia';
$active    = $active ?? '';
$roleInfo  = Auth::roleInfo($authUser['role'] ?? null);

// Menu : [clé, adresse, libellé, permission requise (null = tout utilisateur connecté)]
// Un lien n'apparaît que si le rôle a le droit : MAIS la vraie protection reste dans les contrôleurs.
$menu = [
  ['accueil', '/accueil', 'Accueil',  null],
  ['clients', '/clients', 'Clients',  'client.view'],
  ['departs', '/departs', 'Départs',  'depart.view'],
  ['trajets', '/trajets', 'Trajets',  'trajet.view'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($pageTitle) ?> · TsaraDia</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="/css/app.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-md navbar-dark navbar-tsaradia bg-primary" aria-label="Navigation principale">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="/accueil">TsaraDia</a>

    <button class="navbar-toggler" type="button" id="navToggle"
            aria-controls="mainNav" aria-expanded="false" aria-label="Afficher le menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-md-0">
        <?php foreach ($menu as [$key, $url, $label, $perm]): ?>
          <?php if ($authUser && ($perm === null || Auth::can($perm))): ?>
          <li class="nav-item">
            <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= $url ?>"
               <?= $active === $key ? 'aria-current="page"' : '' ?>><?= h($label) ?></a>
          </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>

      <?php if ($authUser): ?>
      <div class="d-flex align-items-center gap-3 navbar-user">
        <span class="text-white">
          <?= h(trim($authUser['prenom'] . ' ' . $authUser['nom'])) ?>
          <span class="badge <?= h($roleInfo['badge']) ?> ms-1"><?= h($roleInfo['label']) ?></span>
        </span>
        <a class="btn btn-sm btn-outline-light" href="/logout">Déconnexion</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</nav>

<main class="container py-4">

<?php foreach (flash_pull() as $f): ?>
  <div class="alert alert-<?= h($f['type']) ?>" role="status"><?= h($f['message']) ?></div>
<?php endforeach; ?>
