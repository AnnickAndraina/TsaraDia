<?php
class DepartController {

  private const PAR_PAGE = 10;

  private static function repo(): DepartRepository {
    return new DepartRepository(Flight::db());
  }

  // GET /departs : liste avec recherche, filtres, tri, pagination
  public static function index() {
    Auth::requireCan('depart.view');

    $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
    $statut = (string)($_GET['statut'] ?? '');
    if (!isset(DepartRepository::STATUTS[$statut])) $statut = '';
    $trajet = max(0, (int)($_GET['trajet'] ?? 0));
    $tri = (string)($_GET['tri'] ?? 'date');
    if (!array_key_exists($tri, DepartRepository::SORTS)) $tri = 'date';
    $ordre = (($_GET['ordre'] ?? 'asc') === 'desc') ? 'desc' : 'asc';
    $page  = max(1, (int)($_GET['page'] ?? 1));

    $repo = self::repo();
    $res  = $repo->paginate([
      'q' => $q, 'statut' => $statut, 'trajet' => $trajet,
      'tri' => $tri, 'ordre' => $ordre, 'page' => $page, 'parPage' => self::PAR_PAGE,
    ]);

    Flight::render('departs/index', [
      'pageTitle' => 'Départs', 'active' => 'departs',
      'res' => $res, 'totalAll' => $repo->countAll(),
      'trajets' => $repo->optionsTrajets(),
      'q' => $q, 'statut' => $statut, 'trajet' => $trajet, 'tri' => $tri, 'ordre' => $ordre,
    ]);
  }

  // GET /departs/@id : fiche détaillée (404 si l'identifiant n'existe pas)
  public static function show($id) {
    Auth::requireCan('depart.view');
    $repo = self::repo();
    $depart = $repo->find((int)$id);
    if (!$depart) { Flight::notFound(); return; }

    Flight::render('departs/show', [
      'pageTitle' => 'Départ ' . $depart['ville_depart'] . ' → ' . $depart['ville_arrivee'],
      'active' => 'departs',
      'depart' => $depart,
      'reservations' => $repo->reservations((int)$id),
    ]);
  }

  // GET /departs/nouveau
  public static function create() {
    Auth::requireCan('depart.edit');
    self::renderForm(null, ['statut' => 'PLANIFIE'], []);
  }

  // POST /departs
  public static function store() {
    Auth::requireCan('depart.edit');
    Auth::requireCsrf();
    $repo = self::repo();

    $r = DepartValidator::validate($_POST, $repo, null);
    if ($r['errors']) { self::renderForm(null, $_POST, $r['errors']); return; }

    $newId = $repo->insert($r['data']);
    flash_set('success', 'Le départ a été créé.');
    Flight::redirect('/departs/' . $newId);   // redirection après POST : un rafraîchissement ne renvoie pas le formulaire
    return;
  }

  // GET /departs/@id/modifier
  public static function edit($id) {
    Auth::requireCan('depart.edit');
    $depart = self::repo()->find((int)$id);
    if (!$depart) { Flight::notFound(); return; }

    self::renderForm($depart, [
      'id_trajet' => $depart['id_trajet'], 'id_vehicule' => $depart['id_vehicule'],
      'id_chauffeur' => $depart['id_chauffeur'], 'date_depart' => $depart['date_depart'],
      'heure_depart' => fheure($depart['heure_depart']), 'statut' => $depart['statut'],
    ], []);
  }

  // POST /departs/@id/modifier
  public static function update($id) {
    Auth::requireCan('depart.edit');
    Auth::requireCsrf();
    $repo = self::repo();
    $depart = $repo->find((int)$id);
    if (!$depart) { Flight::notFound(); return; }

    $r = DepartValidator::validate($_POST, $repo, $depart);
    if ($r['errors']) { self::renderForm($depart, $_POST, $r['errors']); return; }

    $repo->update((int)$id, $r['data']);
    flash_set('success', 'Le départ a été modifié.');
    Flight::redirect('/departs/' . (int)$id);
    return;
  }

  private static function renderForm(?array $depart, array $values, array $errors): void {
    $repo = self::repo();
    Flight::render('departs/form', [
      'pageTitle' => $depart ? 'Modifier le départ' : 'Nouveau départ',
      'active' => 'departs',
      'depart' => $depart, 'values' => $values, 'errors' => $errors,
      'trajets'    => $repo->optionsTrajets((int)($depart['id_trajet'] ?? 0)),
      'vehicules'  => $repo->optionsVehicules((int)($depart['id_vehicule'] ?? 0)),
      'chauffeurs' => $repo->optionsChauffeurs((int)($depart['id_chauffeur'] ?? 0)),
    ]);
  }
}
