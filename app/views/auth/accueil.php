<?php
$pageTitle = 'Accueil';
$active = 'accueil';
include __DIR__ . '/../partials/header.php';

$nomComplet = trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? ''));
$role = $user['role'] ?? 'Non défini';

$roles = [
  'UTILISATEUR'    => ['label' => 'Utilisateur',    'badge' => 'bg-primary',   'msg' => "Vous pouvez consulter les départs et effectuer des réservations."],
  'GESTIONNAIRE'   => ['label' => 'Gestionnaire',   'badge' => 'bg-warning text-dark', 'msg' => "Vous pouvez gérer les départs, les véhicules et les réservations."],
  'ADMINISTRATEUR' => ['label' => 'Administrateur', 'badge' => 'bg-danger',    'msg' => "Vous avez un accès complet à l'administration de TsaraDia."],
];
$info = $roles[$role] ?? ['label' => $role, 'badge' => 'bg-secondary', 'msg' => ''];
?>

<section class="card">
  <header class="card-header text-center">
    <h1 class="h4">Bienvenue <?= htmlspecialchars($nomComplet, ENT_QUOTES, 'UTF-8') ?> !</h1>
  </header>
  <div class="card-body">
    <p class="text-center">
      Vous êtes connecté en tant que
      <span class="badge <?= $info['badge'] ?>"><?= htmlspecialchars($info['label'], ENT_QUOTES, 'UTF-8') ?></span>
    </p>
    <?php if ($info['msg'] !== ''): ?>
      <p class="text-center text-muted"><?= htmlspecialchars($info['msg'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <ul class="list-group list-group-flush mb-4">
      <li class="list-group-item"><strong>Email :</strong> <?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
      <li class="list-group-item"><strong>Téléphone :</strong> <?= htmlspecialchars($user['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
    <a href="/logout" class="btn btn-danger w-100">Se déconnecter</a>
  </div>
</section>

<?php include __DIR__ . '/../partials/footer.php'; ?>