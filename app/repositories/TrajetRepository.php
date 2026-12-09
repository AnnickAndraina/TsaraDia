<?php
class TrajetRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function listActiveTrajets() {
    $st = $this->pdo->prepare("
      SELECT t.rowid AS id_trajet, ville_depart.nom_ville AS ville_depart,
             ville_arrivee.nom_ville AS ville_arrivee,
             t.distance_km, t.tarif_base
      FROM trajet t
      JOIN ville ville_depart ON ville_depart.rowid = t.id_ville_depart
      JOIN ville ville_arrivee ON ville_arrivee.rowid = t.id_ville_arrivee
      WHERE t.actif = TRUE
        AND ville_depart.actif = TRUE
        AND ville_arrivee.actif = TRUE
      ORDER BY t.rowid
    ");
    $st->execute();
    return $st->fetchAll();
  }
}
