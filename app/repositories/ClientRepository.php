<?php
class ClientRepository {
  private $pdo;

  // Liste blanche : seules ces colonnes peuvent servir au tri (on ne met JAMAIS
  // une valeur venant de l'URL directement dans un ORDER BY).
  public const SORTS = [
    'nom'          => 'c.nom',
    'prenom'       => 'c.prenom',
    'telephone'    => 'c.telephone',
    'reservations' => 'nb_reservations',
  ];

  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  /**
   * Une page de clients, avec recherche, filtre et tri, calculés côté serveur.
   * $opts : q, filtre ('avec'|'sans'|''), tri, ordre ('asc'|'desc'), page, parPage
   * Retourne : rows, total, page, pages, parPage
   */
  public function paginate(array $opts): array {
    $q       = (string)($opts['q'] ?? '');
    $filtre  = (string)($opts['filtre'] ?? '');
    $tri     = self::SORTS[$opts['tri'] ?? ''] ?? self::SORTS['nom'];
    $ordre   = (($opts['ordre'] ?? 'asc') === 'desc') ? 'DESC' : 'ASC';
    $parPage = max(1, (int)($opts['parPage'] ?? 10));
    $page    = max(1, (int)($opts['page'] ?? 1));

    // Le nombre de réservations est calculé en UNE requête (LEFT JOIN + GROUP BY),
    // pas une requête par client (problème N+1).
    $from = "FROM client c
             LEFT JOIN (SELECT id_client, COUNT(*) AS nb
                        FROM reservation GROUP BY id_client) r
                    ON r.id_client = c.id_client";

    $where  = [];
    $params = [];

    if ($q !== '') {
      // On neutralise % et _ saisis par l'utilisateur pour qu'ils soient cherchés tels quels.
      $like = '%' . addcslashes($q, '%_\\') . '%';
      $where[] = "(c.nom LIKE :q ESCAPE '\\' OR c.prenom LIKE :q ESCAPE '\\' OR c.telephone LIKE :q ESCAPE '\\')";
      $params[':q'] = $like;
    }
    if ($filtre === 'avec') $where[] = "COALESCE(r.nb, 0) > 0";
    if ($filtre === 'sans') $where[] = "COALESCE(r.nb, 0) = 0";

    $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    // 1) combien au total ?
    $st = $this->pdo->prepare("SELECT COUNT(*) $from $whereSql");
    $st->execute($params);
    $total = (int)$st->fetchColumn();

    // 2) page demandée, ramenée dans les limites si l'URL est trop haute
    $pages = max(1, (int)ceil($total / $parPage));
    $page  = min($page, $pages);
    $offset = ($page - 1) * $parPage;

    // 3) les lignes de cette page seulement
    $sql = "SELECT c.id_client AS id, c.nom, c.prenom, c.telephone,
                   COALESCE(r.nb, 0) AS nb_reservations
            $from $whereSql
            ORDER BY $tri $ordre, c.id_client ASC
            LIMIT :limit OFFSET :offset";
    $st = $this->pdo->prepare($sql);
    foreach ($params as $k => $v) $st->bindValue($k, $v);
    $st->bindValue(':limit', $parPage, PDO::PARAM_INT);
    $st->bindValue(':offset', $offset, PDO::PARAM_INT);
    $st->execute();

    return [
      'rows'    => $st->fetchAll(),
      'total'   => $total,
      'page'    => $page,
      'pages'   => $pages,
      'parPage' => $parPage,
    ];
  }

  /** Nombre total de clients, sans aucun filtre (pour distinguer « vide » de « aucun résultat »). */
  public function countAll(): int {
    return (int)$this->pdo->query("SELECT COUNT(*) FROM client")->fetchColumn();
  }
}
