<?php
/**
 * Authentification (qui est connecté ?) et autorisation (qu'a-t-il le droit de faire ?).
 * Les droits de chaque rôle sont centralisés ici : un seul endroit à modifier.
 */
class Auth {

  // Permission => rôles autorisés. Le visiteur (non connecté) n'a aucune permission.
  private const PERMISSIONS = [
    'client.view' => ['UTILISATEUR', 'GESTIONNAIRE', 'ADMINISTRATEUR'],

    // Départs (= « produits ») et trajets (= « catégories ») :
    // lecture pour tous les rôles connectés, écriture pour le gestionnaire.
    'depart.view' => ['UTILISATEUR', 'GESTIONNAIRE', 'ADMINISTRATEUR'],
    'depart.edit' => ['GESTIONNAIRE'],
    'trajet.view' => ['UTILISATEUR', 'GESTIONNAIRE', 'ADMINISTRATEUR'],
    'trajet.edit' => ['GESTIONNAIRE'],
  ];

  private const ROLES = [
    'UTILISATEUR'    => ['label' => 'Utilisateur',    'badge' => 'bg-primary',
                         'msg' => "Vous pouvez consulter les clients, les départs et les trajets."],
    'GESTIONNAIRE'   => ['label' => 'Gestionnaire',   'badge' => 'bg-warning text-dark',
                         'msg' => "Vous pouvez gérer les départs et les trajets, et consulter les clients."],
    'ADMINISTRATEUR' => ['label' => 'Administrateur', 'badge' => 'bg-danger',
                         'msg' => "Vous gérez les comptes et les droits d'accès de TsaraDia."],
  ];

  public static function check(): bool {
    return !empty($_SESSION['user_email']);
  }

  public static function user(): ?array {
    if (!self::check()) return null;
    return [
      'nom'       => $_SESSION['user_nom'] ?? '',
      'prenom'    => $_SESSION['user_prenom'] ?? '',
      'email'     => $_SESSION['user_email'] ?? '',
      'telephone' => $_SESSION['user_telephone'] ?? '',
      'role'      => $_SESSION['user_role'] ?? null,
    ];
  }

  public static function role(): ?string {
    return $_SESSION['user_role'] ?? null;
  }

  public static function roleInfo(?string $role): array {
    return ($role !== null ? self::ROLES[$role] ?? null : null)
      ?? ['label' => $role ?? 'Non défini', 'badge' => 'bg-secondary', 'msg' => ''];
  }

  public static function can(string $permission): bool {
    if (!self::check()) return false;
    return in_array(self::role(), self::PERMISSIONS[$permission] ?? [], true);
  }

  /** Visiteur -> page de connexion. */
  public static function requireLogin(): void {
    if (!self::check()) {
      Flight::redirect('/login');
      exit;
    }
  }

  /** Non connecté -> login ; connecté sans le droit -> page 403. */
  public static function requireCan(string $permission): void {
    self::requireLogin();
    if (!self::can($permission)) {
      http_response_code(403);
      Flight::render('errors/403', ['pageTitle' => 'Accès refusé']);
      exit;
    }
  }

  /** À appeler en tête de chaque action POST : refuse le formulaire si le jeton CSRF est absent ou faux. */
  public static function requireCsrf(): void {
    if (!csrf_valid()) {
      http_response_code(419);
      Flight::render('errors/403', [
        'pageTitle' => 'Session expirée',
        'message'   => "Le formulaire a expiré. Revenez en arrière, rechargez la page et recommencez.",
      ]);
      exit;
    }
  }
}
