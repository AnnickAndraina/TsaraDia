<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trajets disponibles</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <main class="container py-5">
        <h1 class="mb-4 text-dark fw-semibold">Trajets disponibles</h1>

        <?php if (empty($trajets)): ?>
            <p class="alert alert-info">Aucun trajet disponible pour le moment.</p>
        <?php else: ?>
            <section class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" aria-label="Liste des trajets disponibles">
                <?php foreach ($trajets as $trajet): ?>
                    <div class="col">
                        <article class="card h-100 border-0 shadow-sm" id="trajet-<?= (int) $trajet['id_trajet'] ?>">
                            <div class="card-body d-flex flex-column">
                                <p class="text-secondary mb-4">
                                    Distance :
                                    <?php if ($trajet['distance_km'] === null): ?>
                                        Non renseignée
                                    <?php else: ?>
                                        <?= htmlspecialchars((string) $trajet['distance_km'], ENT_QUOTES, 'UTF-8') ?> km
                                    <?php endif; ?>
                                </p>

                                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mt-auto">
                                    <div>
                                        <span class="d-block text-secondary small">Tarif</span>
                                        <span class="fs-5 fw-semibold text-primary"><?= number_format((float) $trajet['tarif_base'], 0, ',', ' ') ?> Ar</span>
                                    </div>
                                    <p class="mb-1 text-end fw-medium">
                                        <?= htmlspecialchars($trajet['ville_depart'], ENT_QUOTES, 'UTF-8') ?>
                                        <span class="text-primary">&rarr;</span>
                                        <?= htmlspecialchars($trajet['ville_arrivee'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
