<?php
class ClientController {

  private const PAR_PAGE = 10;

  public static function index() {
    Auth::requireCan('client.view');

    // Lecture "défensive" des paramètres de l'URL : on ne fait confiance à rien.
    $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);

    $filtre = (string)($_GET['filtre'] ?? '');
    if (!in_array($filtre, ['avec', 'sans'], true)) $filtre = '';

    $tri = (string)($_GET['tri'] ?? 'nom');
    if (!array_key_exists($tri, ClientRepository::SORTS)) $tri = 'nom';

    $ordre = (($_GET['ordre'] ?? 'asc') === 'desc') ? 'desc' : 'asc';
    $page  = max(1, (int)($_GET['page'] ?? 1));

    $repo = new ClientRepository(Flight::db());
    $res  = $repo->paginate([
      'q' => $q, 'filtre' => $filtre, 'tri' => $tri, 'ordre' => $ordre,
      'page' => $page, 'parPage' => self::PAR_PAGE,
    ]);

    Flight::render('clients/index', [
      'pageTitle' => 'Clients',
      'active'    => 'clients',
      'res'       => $res,
      'totalAll'  => $repo->countAll(),
      'q'         => $q,
      'filtre'    => $filtre,
      'tri'       => $tri,
      'ordre'     => $ordre,
    ]);
  }
}
