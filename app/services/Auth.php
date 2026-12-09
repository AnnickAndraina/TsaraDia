<?php
class Auth {

  // Permission => rôles autorisés. Le visiteur (non connecté) n'a aucune permission.
  private const PERMISSIONS = [
    'client.view' => ['UTILISATEUR', 'GESTIONNAIRE', 'ADMINISTRATEUR'],
  ];

  private const ROLES = [
    'UTILISATEUR'    => ['label' => 'Utilisateur',    'badge' => 'bg-primary',
                         'msg' => "Vous pouvez consulter les clients et saisir les réservations."],
    'GESTIONNAIRE'   => ['label' => 'Gestionnaire',   'badge' => 'bg-warning text-dark',
                         'msg' => "Vous pouvez gérer les départs, les véhicules et les réservations."],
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
    return self::ROLES[$role] ?? ['label' => $role ?? 'Non défini', 'badge' => 'bg-secondary', 'msg' => ''];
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
}
