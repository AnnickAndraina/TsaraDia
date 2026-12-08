<?php
function e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function cls_invalid($errors, $field){ return ($errors[$field] ?? '') !== '' ? 'is-invalid' : ''; }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion</title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header text-center"><h4>Connexion</h4></div>
        <div class="card-body">

          <?php if (!empty($error_auth)): ?>
            <div class="alert alert-danger">Email ou mot de passe incorrect ❌</div>
          <?php endif; ?>

          <form method="post" action="/login" novalidate>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input id="email" name="email" type="email" value="patrick@gmail.com" class="form-control <?= cls_invalid($errors,'email') ?>" value="<?= e($values['email'] ?? '') ?>" required>
              <div class="invalid-feedback" id="emailError"><?= e($errors['email'] ?? '') ?></div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Mot de passe</label>
              <input id="password" name="password" type="password" value="hash_test_03" class="form-control <?= cls_invalid($errors,'password') ?>" required>
              <div class="invalid-feedback" id="passwordError"><?= e($errors['password'] ?? '') ?></div>
            </div>

            <button class="btn btn-primary w-100" type="submit">Se connecter</button>
          </form>

          <hr>
          <p class="text-center">
            Pas encore inscrit? <a href="/register">S'inscrire ici</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
