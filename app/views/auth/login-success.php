<?php
function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion réussie</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header text-center"><h4>Connexion réussie ✅</h4></div>
        <div class="card-body">
          <div class="alert alert-success">
            Bienvenue <?= e($user['prenom'] ?? '') ?> <?= e($user['nom'] ?? '') ?>!
          </div>

          <div class="card bg-light">
            <div class="card-body">
              <h6>Vos informations:</h6>
              <ul class="list-unstyled">
                <li><strong>Email:</strong> <?= e($user['email'] ?? '') ?></li>
                <li><strong>Nom:</strong> <?= e($user['nom'] ?? '') ?></li>
                <li><strong>Prénom:</strong> <?= e($user['prenom'] ?? '') ?></li>
                <li><strong>Téléphone:</strong> <?= e($user['telephone'] ?? '') ?></li>
              </ul>
            </div>
          </div>

          <div class="mt-3">
            <a href="/logout" class="btn btn-danger w-100">Se déconnecter</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
