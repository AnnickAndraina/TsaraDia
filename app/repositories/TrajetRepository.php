<?php
/** Trajet = la « catégorie » du cahier des charges : il regroupe plusieurs départs et porte le tarif. */
class TrajetRepository {
  private $pdo;

  public const SORTS = [
    'trajet'   => ['vd.nom_ville', 'va.nom_ville'],
    'distance' => ['t.distance_km'],
    'tarif'    => ['t.tarif_base'],
    'departs'  => ['nb_departs'],
  ];

  private const SELECT = "
    SELECT t.id_trajet AS id, t.id_ville_depart, t.id_ville_arrivee,
           vd.nom_ville AS ville_depart, va.nom_ville AS ville_arrivee,
           t.distance_km, t.duree_estimee, t.tarif_base, t.actif,
           COALESCE(dp.nb, 0) AS nb_departs ";

  private const FROM = "
    FROM trajet t
    JOIN ville vd ON vd.id_ville = t.id_ville_depart
    JOIN ville va ON va.id_ville = t.id_ville_arrivee
    LEFT JOIN (SELECT id_trajet, COUNT(*) AS nb FROM depart GROUP BY id_trajet) dp ON dp.id_trajet = t.id_trajet ";

  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  /** $opts : q, actif ('oui'|'non'|''), tri, ordre, page, parPage */
  public function paginate(array $opts): array {
    $q       = (string)($opts['q'] ?? '');
    $actif   = (string)($opts['actif'] ?? '');
    $cols    = self::SORTS[$opts['tri'] ?? ''] ?? self::SORTS['trajet'];
    $dir     = (($opts['ordre'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
    $parPage = max(1, (int)($opts['parPage'] ?? 10));
    $page    = max(1, (int)($opts['page'] ?? 1));

    $where = []; $params = [];
    if ($q !== '') {
      $where[] = "(vd.nom_ville LIKE :q ESCAPE '\\' OR va.nom_ville LIKE :q ESCAPE '\\')";
      $params[':q'] = '%' . addcslashes($q, '%_\\') . '%';
    }
    if ($actif === 'oui') $where[] = "t.actif = 1";
    if ($actif === 'non') $where[] = "t.actif = 0";
    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $st = $this->pdo->prepare("SELECT COUNT(*) " . self::FROM . $whereSql);
    $st->execute($params);
    $total = (int)$st->fetchColumn();

    $pages  = max(1, (int)ceil($total / $parPage));
    $page   = min($page, $pages);
    $offset = ($page - 1) * $parPage;

    $orderBy = implode(', ', array_map(fn($c) => "$c $dir", $cols)) . ', t.id_trajet ASC';
    $st = $this->pdo->prepare(self::SELECT . self::FROM . $whereSql . " ORDER BY $orderBy LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v) $st->bindValue($k, $v);
    $st->bindValue(':limit', $parPage, PDO::PARAM_INT);
    $st->bindValue(':offset', $offset, PDO::PARAM_INT);
    $st->execute();

    return ['rows' => $st->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages, 'parPage' => $parPage];
  }

  public function countAll(): int {
    return (int)$this->pdo->query("SELECT COUNT(*) FROM trajet")->fetchColumn();
  }

  public function find(int $id): ?array {
    $st = $this->pdo->prepare(self::SELECT . self::FROM . "WHERE t.id_trajet = :id");
    $st->execute([':id' => $id]);
    return $st->fetch() ?: null;
  }

  public function villes(): array {
    return $this->pdo->query("SELECT id_ville AS id, nom_ville, province FROM ville WHERE actif = 1 ORDER BY nom_ville")->fetchAll();
  }

  public function villeExiste(int $id): bool {
    $st = $this->pdo->prepare("SELECT 1 FROM ville WHERE id_ville = ? AND actif = 1");
    $st->execute([$id]);
    return (bool)$st->fetchColumn();
  }

  /** Existe-t-il déjà un trajet actif entre ces deux villes (autre que $excludeId) ? */
  public function doublon(int $depart, int $arrivee, int $excludeId = 0): bool {
    $st = $this->pdo->prepare("SELECT 1 FROM trajet WHERE id_ville_depart = ? AND id_ville_arrivee = ? AND actif = 1 AND id_trajet <> ?");
    $st->execute([$depart, $arrivee, $excludeId]);
    return (bool)$st->fetchColumn();
  }

  public function insert(array $d): int {
    $st = $this->pdo->prepare("
      INSERT INTO trajet (id_ville_depart, id_ville_arrivee, distance_km, duree_estimee, tarif_base, actif)
      VALUES (:dep, :arr, :dist, :duree, :tarif, :actif)");
    $st->execute([':dep' => $d['id_ville_depart'], ':arr' => $d['id_ville_arrivee'], ':dist' => $d['distance_km'],
                  ':duree' => $d['duree_estimee'], ':tarif' => $d['tarif_base'], ':actif' => $d['actif']]);
    return (int)$this->pdo->lastInsertId();
  }

  public function update(int $id, array $d): void {
    $st = $this->pdo->prepare("
      UPDATE trajet SET id_ville_depart = :dep, id_ville_arrivee = :arr, distance_km = :dist,
                        duree_estimee = :duree, tarif_base = :tarif, actif = :actif
      WHERE id_trajet = :id");
    $st->execute([':dep' => $d['id_ville_depart'], ':arr' => $d['id_ville_arrivee'], ':dist' => $d['distance_km'],
                  ':duree' => $d['duree_estimee'], ':tarif' => $d['tarif_base'], ':actif' => $d['actif'], ':id' => $id]);
  }
}
