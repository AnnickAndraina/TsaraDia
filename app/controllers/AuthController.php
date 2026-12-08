<?php
class AuthController {

  public static function showRegister() {
    Flight::render('auth/register', [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
      'success' => false
    ]);
  }

  public static function validateRegisterAjax() {
    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo  = Flight::db();
      $repo = new UserRepository($pdo);

      $req = Flight::request();

      $input = [
        'nom' => $req->data->nom,
        'prenom' => $req->data->prenom,
        'email' => $req->data->email,
        'password' => $req->data->password,
        'confirm_password' => $req->data->confirm_password,
        'telephone' => $req->data->telephone,
      ];

      $res = Validator::validateRegister($input, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values'],
      ]);
    } catch (Throwable $e) {
      http_response_code(500);
      Flight::json([
        'ok' => false,
        'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
        'values' => []
      ]);
    }
  }

  public static function postRegister() {
    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $svc  = new UserService($repo);

    $req = Flight::request();

    $input = [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'password' => $req->data->password,
      'confirm_password' => $req->data->confirm_password,
      'telephone' => $req->data->telephone,
    ];

    $res = Validator::validateRegister($input, $repo);

    if ($res['ok']) {
      $svc->register($res['values'], (string)$input['password']);
      Flight::render('auth/register', [
        'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
        'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
        'success' => true
      ]);
      return;
    }

    Flight::render('auth/register', [
      'values' => $res['values'],
      'errors' => $res['errors'],
      'success' => false
    ]);
  }

  public static function showLogin() {
    Flight::render('auth/login', [
      'values' => ['email' => ''],
      'errors' => ['email' => '', 'password' => ''],
      'error_auth' => false,
      'user' => null
    ]);
  }

  public static function postLogin() {
    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $svc  = new UserService($repo);

    $req = Flight::request();

    $input = [
      'email' => $req->data->email,
      'password' => $req->data->password,
    ];

    $res = Validator::validateLogin($input);

    if (!$res['ok']) {
      Flight::render('auth/login', [
        'values' => $res['values'],
        'errors' => $res['errors'],
        'error_auth' => false,
        'user' => null
      ]);
      return;
    }

    $user = $svc->login($res['values']['email'], $input['password']);

    if (!$user) {
      Flight::render('auth/login', [
        'values' => $res['values'],
        'errors' => ['email' => '', 'password' => ''],
        'error_auth' => true,
        'user' => null
      ]);
      return;
    }

      // Connexion réussie : on stocke l'utilisateur en session
      session_regenerate_id(true);
      $_SESSION['user_id']        = $user['id'];
      $_SESSION['user_email']     = $user['email'];
      $_SESSION['user_nom']       = $user['nom'];
      $_SESSION['user_prenom']    = $user['prenom'];
      $_SESSION['user_telephone'] = $user['telephone'];
      $_SESSION['user_role']      = $user['role'];

      Flight::redirect('/accueil');   // au lieu de Flight::render(...)
    }

    public static function showAccueil() {
      // Pas connecté -> retour au login
      if (empty($_SESSION['user_email'])) {
        Flight::redirect('/login');
        return;
      }

      Flight::render('auth/accueil', [
        'user' => [
          'nom'       => $_SESSION['user_nom'] ?? '',
          'prenom'    => $_SESSION['user_prenom'] ?? '',
          'email'     => $_SESSION['user_email'] ?? '',
          'telephone' => $_SESSION['user_telephone'] ?? '',
          'role'      => $_SESSION['user_role'] ?? null,
        ]
      ]);
    }

  public static function logout() {
    session_destroy();
    Flight::redirect('/login');
  }
}
