<?php
class UserService {
  private $repo;
  public function __construct(UserRepository $repo) { $this->repo = $repo; }

  public function register(array $values, $plainPassword) {
    $hash = password_hash((string)$plainPassword, PASSWORD_DEFAULT);
    return $this->repo->create(
      $values['nom'], $values['prenom'], $values['email'], $hash, $values['telephone']
    );
  }

  public function login($email, $plainPassword) {
    $user = $this->repo->findByEmail((string)$email);
    if (!$user) return null;

    $stored = (string)$user['password_hash'];
    $plain = (string)$plainPassword;

    $ok = password_verify($plain, $stored)
      || hash_equals($stored, $plain);

    if (!$ok) return null;

    return $user;
  }
}
