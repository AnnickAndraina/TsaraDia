<?php
class TrajetController {

  private const PAR_PAGE = 10;

  private static function repo(): TrajetRepository {
    return new TrajetRepository(Flight::db());
  }

  // GET /trajets
  public static function index() {
    Auth::requireCan('trajet.view');

    $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
    $actif = (string)($_GET['actif'] ?? '');
    if (!in_array($actif, ['oui', 'non'], true)) $actif = '';
    $tri = (string)($_GET['tri'] ?? 'trajet');
    if (!array_key_exists($tri, TrajetRepository::SORTS)) $tri = 'trajet';
    $ordre = (($_GET['ordre'] ?? 'asc') === 'desc') ? 'desc' : 'asc';
    $page  = max(1, (int)($_GET['page'] ?? 1));

    $repo = self::repo();
    $res  = $repo->paginate([
      'q' => $q, 'actif' => $actif, 'tri' => $tri, 'ordre' => $ordre,
      'page' => $page, 'parPage' => self::PAR_PAGE,
    ]);

    Flight::render('trajets/index', [
      'pageTitle' => 'Trajets', 'active' => 'trajets',
      'res' => $res, 'totalAll' => $repo->countAll(),
      'q' => $q, 'actif' => $actif, 'tri' => $tri, 'ordre' => $ordre,
    ]);
  }

  // GET /trajets/nouveau
  public static function create() {
    Auth::requireCan('trajet.edit');
    self::renderForm(null, ['actif' => '1'], []);
  }

  // POST /trajets
  public static function store() {
    Auth::requireCan('trajet.edit');
    Auth::requireCsrf();
    $repo = self::repo();

    $r = TrajetValidator::validate($_POST, $repo, null);
    if ($r['errors']) { self::renderForm(null, $_POST, $r['errors']); return; }

    $repo->insert($r['data']);
    flash_set('success', 'Le trajet a été créé.');
    Flight::redirect('/trajets');
    return;
  }

  // GET /trajets/@id/modifier
  public static function edit($id) {
    Auth::requireCan('trajet.edit');
    $trajet = self::repo()->find((int)$id);
    if (!$trajet) { Flight::notFound(); return; }

    self::renderForm($trajet, [
      'id_ville_depart' => $trajet['id_ville_depart'], 'id_ville_arrivee' => $trajet['id_ville_arrivee'],
      'distance_km' => $trajet['distance_km'], 'duree_estimee' => $trajet['duree_estimee'],
      'tarif_base' => (int)$trajet['tarif_base'], 'actif' => $trajet['actif'] ? '1' : '',
    ], []);
  }

  // POST /trajets/@id/modifier
  public static function update($id) {
    Auth::requireCan('trajet.edit');
    Auth::requireCsrf();
    $repo = self::repo();
    $trajet = $repo->find((int)$id);
    if (!$trajet) { Flight::notFound(); return; }

    $r = TrajetValidator::validate($_POST, $repo, $trajet);
    if ($r['errors']) { self::renderForm($trajet, $_POST, $r['errors']); return; }

    $repo->update((int)$id, $r['data']);
    flash_set('success', 'Le trajet a été modifié.');
    Flight::redirect('/trajets');
    return;
  }

  private static function renderForm(?array $trajet, array $values, array $errors): void {
    Flight::render('trajets/form', [
      'pageTitle' => $trajet ? 'Modifier le trajet' : 'Nouveau trajet',
      'active' => 'trajets',
      'trajet' => $trajet, 'values' => $values, 'errors' => $errors,
      'villes' => self::repo()->villes(),
    ]);
  }
}
