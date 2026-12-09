<?php
/**
 * Validation côté serveur d'un départ (la seule validation qui fait foi : celle du navigateur se contourne).
 * Retourne ['errors' => [champ => message], 'data' => valeurs nettoyées prêtes pour la base].
 * $original = le départ existant (modification) ou null (création).
 */
class DepartValidator {

  public static function validate(array $in, DepartRepository $repo, ?array $original = null): array {
    $e  = [];
    $id = (int)($original['id'] ?? 0);

    $idTrajet    = (int)($in['id_trajet'] ?? 0);
    $idVehicule  = (int)($in['id_vehicule'] ?? 0);
    $idChauffeur = (int)($in['id_chauffeur'] ?? 0);
    $date        = trim((string)($in['date_depart'] ?? ''));
    $heure       = trim((string)($in['heure_depart'] ?? ''));
    // À la création le statut est toujours « Planifié » ; il ne se choisit qu'en modification.
    $statut      = $original ? trim((string)($in['statut'] ?? '')) : 'PLANIFIE';

    // --- Trajet (= catégorie) ---
    $trajetChange = !$original || $idTrajet !== (int)$original['id_trajet'];
    if ($idTrajet <= 0) {
      $e['id_trajet'] = 'Choisissez un trajet.';
    } elseif ($original && $trajetChange && $repo->nbReservations($id) > 0) {
      $e['id_trajet'] = 'Impossible de changer le trajet : des réservations existent déjà pour ce départ.';
    } elseif ($trajetChange && !$repo->trajetExiste($idTrajet)) {
      $e['id_trajet'] = 'Ce trajet est introuvable ou inactif.';
    }

    // --- Véhicule (= stock : sa capacité) ---
    $vehiculeChange = !$original || $idVehicule !== (int)$original['id_vehicule'];
    $capacite = null;
    if ($idVehicule <= 0) {
      $e['id_vehicule'] = 'Choisissez un véhicule.';
    } else {
      $capacite = $repo->vehiculeCapacite($idVehicule);
      if ($capacite === null && !$vehiculeChange) $capacite = (int)$original['capacite']; // véhicule désormais inactif mais inchangé
      if ($capacite === null) {
        $e['id_vehicule'] = 'Ce véhicule est introuvable ou n\'est pas actif.';
      } elseif ($original) {
        $pris = $repo->placesPrises($id);
        if ($pris > $capacite) {
          $e['id_vehicule'] = "Ce véhicule n'a que $capacite places alors que $pris sont déjà réservées.";
        }
      }
    }

    // --- Chauffeur ---
    $chauffeurChange = !$original || $idChauffeur !== (int)$original['id_chauffeur'];
    if ($idChauffeur <= 0) {
      $e['id_chauffeur'] = 'Choisissez un chauffeur.';
    } elseif ($chauffeurChange && !$repo->chauffeurExiste($idChauffeur)) {
      $e['id_chauffeur'] = 'Ce chauffeur est introuvable ou inactif.';
    }

    // --- Date ---
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if ($date === '') {
      $e['date_depart'] = 'La date est obligatoire.';
    } elseif (!$d || $d->format('Y-m-d') !== $date) {
      $e['date_depart'] = 'Date invalide.';
    } else {
      $dateChange = !$original || $date !== substr((string)$original['date_depart'], 0, 10);
      if ($dateChange && $date < date('Y-m-d')) {
        $e['date_depart'] = 'La date ne peut pas être dans le passé.';
      }
    }

    // --- Heure ---
    if ($heure === '') {
      $e['heure_depart'] = "L'heure est obligatoire.";
    } elseif (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $heure)) {
      $e['heure_depart'] = 'Heure invalide (format HH:MM).';
    }

    // --- Statut ---
    if (!isset(DepartRepository::STATUTS[$statut])) {
      $e['statut'] = 'Statut invalide.';
    }

    // --- Conflits : même véhicule / même chauffeur, même date et même heure ---
    // (règle volontairement simple : on ne tient pas compte de la durée du trajet)
    if (!$e && $statut !== 'ANNULE') {
      $h = $heure . ':00';
      if ($repo->enConflit('id_vehicule', $idVehicule, $date, $h, $id)) {
        $e['id_vehicule'] = 'Ce véhicule est déjà affecté à un autre départ à cette date et à cette heure.';
      }
      if ($repo->enConflit('id_chauffeur', $idChauffeur, $date, $h, $id)) {
        $e['id_chauffeur'] = 'Ce chauffeur est déjà affecté à un autre départ à cette date et à cette heure.';
      }
    }

    return [
      'errors' => $e,
      'data'   => [
        'id_trajet' => $idTrajet, 'id_vehicule' => $idVehicule, 'id_chauffeur' => $idChauffeur,
        'date_depart' => $date, 'heure_depart' => $heure . ':00', 'statut' => $statut,
      ],
    ];
  }
}
