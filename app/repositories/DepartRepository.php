<?php
/**
 * Départ = le « produit » du cahier des charges.
 *   - catégorie = le trajet (Antananarivo -> Fianarantsoa…)
 *   - prix      = trajet.tarif_base
 *   - stock     = places disponibles = capacité du véhicule - places réservées (hors annulées)
 *     (calculé à la volée, jamais stocké : une valeur stockée finirait par être fausse)
 */
class DepartRepository {
  private $pdo;

  public const STATUTS = [
    'PLANIFIE' => ['label' => 'Planifié', 'badge' => 'bg-primary'],
    'EN_COURS' => ['label' => 'En cours', 'badge' => 'bg-info text-dark'],
    'TERMINE'  => ['label' => 'Terminé',  'badge' => 'bg-secondary'],
    'ANNULE'   => ['label' => 'Annulé',   'badge' => 'bg-danger'],
  ];

  // Liste blanche des tris : clé de l'URL => colonnes SQL (jamais de valeur brute de l'URL dans ORDER BY)
  public const SORTS = [
    'date'   => ['d.date_depart', 'd.heure_depart'],
    'trajet' => ['vd.nom_ville', 'va.nom_ville'],
    'tarif'  => ['t.tarif_base'],
    'places' => ['places_dispo'],
  ];

  // SELECT + jointures communs à la liste et au détail.
  // La ville apparaît 2 fois (départ et arrivée) : on la joint sous 2 alias (vd, va).
  // Les places prises sont calculées en UNE sous-requête groupée, pas une requête par départ (N+1).
  private const SELECT = "
    SELECT d.id_depart AS id, d.id_trajet, d.id_vehicule, d.id_chauffeur,
           d.date_depart, d.heure_depart, d.statut,
           vd.nom_ville AS ville_depart, va.nom_ville AS ville_arrivee,
           t.tarif_base, t.distance_km, t.duree_estimee,
           v.immatriculation, v.marque, v.modele, v.capacite,
           ch.nom AS chauffeur_nom, ch.prenom AS chauffeur_prenom, ch.telephone AS chauffeur_tel,
           COALESCE(p.pris, 0) AS places_prises,
           v.capacite - COALESCE(p.pris, 0) AS places_dispo ";

  private const FROM = "
    FROM depart d
    JOIN trajet t    ON t.id_trajet = d.id_trajet
    JOIN ville vd    ON vd.id_ville = t.id_ville_depart
    JOIN ville va    ON va.id_ville = t.id_ville_arrivee
    JOIN vehicule v  ON v.id_vehicule = d.id_vehicule
    JOIN chauffeur ch ON ch.id_chauffeur = d.id_chauffeur
    LEFT JOIN (SELECT id_depart, SUM(nombre_places) AS pris
               FROM reservation WHERE statut <> 'ANNULEE'
               GROUP BY id_depart) p ON p.id_depart = d.id_depart ";

  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  /** Page de départs. $opts : q, statut, trajet (id), tri, ordre, page, parPage */
  public function paginate(array $opts): array {
    $q       = (string)($opts['q'] ?? '');
    $statut  = (string)($opts['statut'] ?? '');
    $trajet  = (int)($opts['trajet'] ?? 0);
    $cols    = self::SORTS[$opts['tri'] ?? ''] ?? self::SORTS['date'];
    $dir     = (($opts['ordre'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
    $parPage = max(1, (int)($opts['parPage'] ?? 10));
    $page    = max(1, (int)($opts['page'] ?? 1));

    $where = []; $params = [];
    if ($q !== '') {
      $like = '%' . addcslashes($q, '%_\\') . '%';
      $where[] = "(vd.nom_ville LIKE :q ESCAPE '\\' OR va.nom_ville LIKE :q ESCAPE '\\'
                   OR v.immatriculation LIKE :q ESCAPE '\\'
                   OR ch.nom LIKE :q ESCAPE '\\' OR ch.prenom LIKE :q ESCAPE '\\')";
      $params[':q'] = $like;
    }
    if (isset(self::STATUTS[$statut])) { $where[] = "d.statut = :statut"; $params[':statut'] = $statut; }
    if ($trajet > 0)                   { $where[] = "d.id_trajet = :trajet"; $params[':trajet'] = $trajet; }
    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $st = $this->pdo->prepare("SELECT COUNT(*) " . self::FROM . $whereSql);
    $st->execute($params);
    $total = (int)$st->fetchColumn();

    $pages  = max(1, (int)ceil($total / $parPage));
    $page   = min($page, $pages);
    $offset = ($page - 1) * $parPage;

    $orderBy = implode(', ', array_map(fn($c) => "$c $dir", $cols)) . ', d.id_depart ASC';
    $st = $this->pdo->prepare(self::SELECT . self::FROM . $whereSql . " ORDER BY $orderBy LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v) $st->bindValue($k, $v);
    $st->bindValue(':limit', $parPage, PDO::PARAM_INT);
    $st->bindValue(':offset', $offset, PDO::PARAM_INT);
    $st->execute();

    return ['rows' => $st->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages, 'parPage' => $parPage];
  }

  public function countAll(): int {
    return (int)$this->pdo->query("SELECT COUNT(*) FROM depart")->fetchColumn();
  }

  /** Un départ par son identifiant, ou null s'il n'existe pas. */
  public function find(int $id): ?array {
    $st = $this->pdo->prepare(self::SELECT . self::FROM . "WHERE d.id_depart = :id");
    $st->execute([':id' => $id]);
    $row = $st->fetch();
    return $row ?: null;
  }

  /** Réservations d'un départ avec leur client, en une seule requête (JOIN). */
  public function reservations(int $idDepart): array {
    $st = $this->pdo->prepare("
      SELECT r.id_reservation, r.numero_reservation, r.nombre_places, r.statut, r.date_reservation,
             c.id_client, c.nom, c.prenom, c.telephone
      FROM reservation r
      JOIN client c ON c.id_client = r.id_client
      WHERE r.id_depart = :id
      ORDER BY r.date_reservation, r.id_reservation");
    $st->execute([':id' => $idDepart]);
    return $st->fetchAll();
  }

  // ---------- Listes pour les menus déroulants des formulaires ----------
  // On garde aussi l'élément actuel s'il est devenu inactif (sinon le formulaire d'édition le perdrait).

  public function optionsTrajets(int $currentId = 0): array {
    $st = $this->pdo->prepare("
      SELECT t.id_trajet AS id, vd.nom_ville || ' → ' || va.nom_ville AS label, t.tarif_base
      FROM trajet t
      JOIN ville vd ON vd.id_ville = t.id_ville_depart
      JOIN ville va ON va.id_ville = t.id_ville_arrivee
      WHERE t.actif = 1 OR t.id_trajet = :cur
      ORDER BY vd.nom_ville, va.nom_ville");
    $st->execute([':cur' => $currentId]);
    return $st->fetchAll();
  }

  public function optionsVehicules(int $currentId = 0): array {
    $st = $this->pdo->prepare("
      SELECT id_vehicule AS id, immatriculation, marque, modele, capacite
      FROM vehicule
      WHERE etat = 'ACTIF' OR id_vehicule = :cur
      ORDER BY immatriculation");
    $st->execute([':cur' => $currentId]);
    return $st->fetchAll();
  }

  public function optionsChauffeurs(int $currentId = 0): array {
    $st = $this->pdo->prepare("
      SELECT id_chauffeur AS id, nom, prenom
      FROM chauffeur
      WHERE actif = 1 OR id_chauffeur = :cur
      ORDER BY nom, prenom");
    $st->execute([':cur' => $currentId]);
    return $st->fetchAll();
  }

  // ---------- Vérifications utilisées par le validateur ----------

  public function trajetExiste(int $id): bool {
    return $this->exists("SELECT 1 FROM trajet WHERE id_trajet = ? AND actif = 1", $id);
  }
  public function chauffeurExiste(int $id): bool {
    return $this->exists("SELECT 1 FROM chauffeur WHERE id_chauffeur = ? AND actif = 1", $id);
  }
  public function vehiculeCapacite(int $id): ?int {
    $st = $this->pdo->prepare("SELECT capacite FROM vehicule WHERE id_vehicule = ? AND etat = 'ACTIF'");
    $st->execute([$id]);
    $c = $st->fetchColumn();
    return $c === false ? null : (int)$c;
  }
  public function placesPrises(int $idDepart): int {
    $st = $this->pdo->prepare("SELECT COALESCE(SUM(nombre_places),0) FROM reservation WHERE id_depart = ? AND statut <> 'ANNULEE'");
    $st->execute([$idDepart]);
    return (int)$st->fetchColumn();
  }
  public function nbReservations(int $idDepart): int {
    $st = $this->pdo->prepare("SELECT COUNT(*) FROM reservation WHERE id_depart = ?");
    $st->execute([$idDepart]);
    return (int)$st->fetchColumn();
  }
  /** Le véhicule (ou le chauffeur) est-il déjà pris sur un autre départ non annulé, à la même date et heure ? */
  public function enConflit(string $colonne, int $valeur, string $date, string $heure, int $excludeId = 0): bool {
    if (!in_array($colonne, ['id_vehicule', 'id_chauffeur'], true)) throw new InvalidArgumentException('colonne');
    $st = $this->pdo->prepare("SELECT 1 FROM depart WHERE $colonne = :v AND date_depart = :d AND heure_depart = :h
                               AND statut <> 'ANNULE' AND id_depart <> :ex LIMIT 1");
    $st->execute([':v' => $valeur, ':d' => $date, ':h' => $heure, ':ex' => $excludeId]);
    return (bool)$st->fetchColumn();
  }
  private function exists(string $sql, int $id): bool {
    $st = $this->pdo->prepare($sql);
    $st->execute([$id]);
    return (bool)$st->fetchColumn();
  }

  // ---------- Écriture ----------

  public function insert(array $d): int {
    $st = $this->pdo->prepare("
      INSERT INTO depart (id_trajet, id_vehicule, id_chauffeur, date_depart, heure_depart, statut)
      VALUES (:id_trajet, :id_vehicule, :id_chauffeur, :date_depart, :heure_depart, :statut)");
    $st->execute([
      ':id_trajet' => $d['id_trajet'], ':id_vehicule' => $d['id_vehicule'], ':id_chauffeur' => $d['id_chauffeur'],
      ':date_depart' => $d['date_depart'], ':heure_depart' => $d['heure_depart'], ':statut' => $d['statut'],
    ]);
    return (int)$this->pdo->lastInsertId();
  }

  public function update(int $id, array $d): void {
    $st = $this->pdo->prepare("
      UPDATE depart SET id_trajet = :id_trajet, id_vehicule = :id_vehicule, id_chauffeur = :id_chauffeur,
                        date_depart = :date_depart, heure_depart = :heure_depart, statut = :statut
      WHERE id_depart = :id");
    $st->execute([
      ':id_trajet' => $d['id_trajet'], ':id_vehicule' => $d['id_vehicule'], ':id_chauffeur' => $d['id_chauffeur'],
      ':date_depart' => $d['date_depart'], ':heure_depart' => $d['heure_depart'], ':statut' => $d['statut'],
      ':id' => $id,
    ]);
  }
}
