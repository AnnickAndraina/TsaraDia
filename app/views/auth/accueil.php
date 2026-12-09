<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trajets disponibles</title>
</head>
<body>
    <main>
        <h1>Trajets disponibles</h1>

        <?php if (empty($trajets)): ?>
            <p>Aucun trajet disponible pour le moment.</p>
        <?php else: ?>
            <?php foreach ($trajets as $trajet): ?>
                <article class="trajet-card" id="trajet-<?= (int) $trajet['id_trajet'] ?>">
                    <h2>
                        <?= htmlspecialchars($trajet['ville_depart'], ENT_QUOTES, 'UTF-8') ?>
                        &rarr;
                        <?= htmlspecialchars($trajet['ville_arrivee'], ENT_QUOTES, 'UTF-8') ?>
                    </h2>
                    <p>Trajet #<?= (int) $trajet['id_trajet'] ?></p>
                    <dl>
                        <dt>Point de départ</dt>
                        <dd><?= htmlspecialchars($trajet['ville_depart'], ENT_QUOTES, 'UTF-8') ?></dd>

                        <dt>Point d’arrivée</dt>
                        <dd><?= htmlspecialchars($trajet['ville_arrivee'], ENT_QUOTES, 'UTF-8') ?></dd>

                        <dt>Distance</dt>
                        <dd>
                            <?php if ($trajet['distance_km'] === null): ?>
                                Non renseignée
                            <?php else: ?>
                                <?= htmlspecialchars((string) $trajet['distance_km'], ENT_QUOTES, 'UTF-8') ?> km
                            <?php endif; ?>
                        </dd>

                        <dt>Tarif</dt>
                        <dd><?= number_format((float) $trajet['tarif_base'], 0, ',', ' ') ?> Ar</dd>
                    </dl>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>
