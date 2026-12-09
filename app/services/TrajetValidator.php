<?php
/** Validation côté serveur d'un trajet (= catégorie, porte le tarif). */
class TrajetValidator {

  public static function validate(array $in, TrajetRepository $repo, ?array $original = null): array {
    $e  = [];
    $id = (int)($original['id'] ?? 0);

    $dep   = (int)($in['id_ville_depart'] ?? 0);
    $arr   = (int)($in['id_ville_arrivee'] ?? 0);
    $dist  = trim((string)($in['distance_km'] ?? ''));
    $duree = trim((string)($in['duree_estimee'] ?? ''));
    $tarif = trim((string)($in['tarif_base'] ?? ''));
    $actif = isset($in['actif']) ? 1 : 0;

    if ($dep <= 0)                          $e['id_ville_depart']  = 'Choisissez la ville de départ.';
    elseif (!$repo->villeExiste($dep))      $e['id_ville_depart']  = 'Ville de départ introuvable.';
    if ($arr <= 0)                          $e['id_ville_arrivee'] = "Choisissez la ville d'arrivée.";
    elseif (!$repo->villeExiste($arr))      $e['id_ville_arrivee'] = "Ville d'arrivée introuvable.";

    if (!isset($e['id_ville_depart']) && !isset($e['id_ville_arrivee'])) {
      if ($dep === $arr) {
        $e['id_ville_arrivee'] = "La ville d'arrivée doit être différente de la ville de départ.";
      } elseif ($actif && $repo->doublon($dep, $arr, $id)) {
        $e['id_ville_arrivee'] = 'Un trajet actif existe déjà entre ces deux villes.';
      }
    }

    // Distance : facultative, nombre positif
    $distN = null;
    if ($dist !== '') {
      $distN = str_replace(',', '.', $dist);
      if (!is_numeric($distN) || (float)$distN <= 0 || (float)$distN > 5000) {
        $e['distance_km'] = 'Distance invalide (nombre entre 1 et 5000).';
      } else {
        $distN = (float)$distN;
      }
    }

    // Durée : texte libre facultatif (« 9 heures »)
    if (mb_strlen($duree) > 50) $e['duree_estimee'] = '50 caractères maximum.';

    // Tarif : obligatoire, nombre strictement positif (espaces tolérés : « 35 000 »)
    $tarifN = str_replace([' ', "\u{00A0}", ','], ['', '', '.'], $tarif);
    if ($tarif === '') {
      $e['tarif_base'] = 'Le tarif est obligatoire.';
    } elseif (!is_numeric($tarifN) || (float)$tarifN <= 0 || (float)$tarifN > 10000000) {
      $e['tarif_base'] = 'Tarif invalide (nombre positif, en Ariary).';
    }

    return [
      'errors' => $e,
      'data'   => [
        'id_ville_depart' => $dep, 'id_ville_arrivee' => $arr,
        'distance_km' => $distN, 'duree_estimee' => $duree === '' ? null : $duree,
        'tarif_base' => is_numeric($tarifN) ? (float)$tarifN : 0, 'actif' => $actif,
      ],
    ];
  }
}
