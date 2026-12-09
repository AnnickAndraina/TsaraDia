<?php include __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <section class="card text-center">
      <h1 class="h4">Accès refusé</h1>
      <p class="mb-4"><?= h($message ?? "Votre rôle ne vous permet pas d'ouvrir cette page.") ?></p>
      <a href="/accueil" class="btn btn-primary">Retour à l'accueil</a>
    </section>
  </div>
</div>

<?php include __DIR__ . '/../partials/footer.php'; ?>
