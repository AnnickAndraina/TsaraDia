<?php
class UserRepository {
  private $pdo;
  public function __construct(PDO $pdo) { $this->pdo = $pdo; }

  public function emailExists($email) {
    $st = $this->pdo->prepare("SELECT 1 FROM utilisateur WHERE email=? LIMIT 1");
    $st->execute([(string)$email]);
    return (bool)$st->fetchColumn();
  }

  public function findByEmail($email) {
    $st = $this->pdo->prepare("
      SELECT id_utilisateur AS id, nom, prenom, email, mot_de_passe AS password_hash, telephone
      FROM utilisateur
      WHERE email=? LIMIT 1
    ");
    $st->execute([(string)$email]);
    return $st->fetch();
  }

  public function create($nom, $prenom, $email, $hash, $telephone) {
    $identifiant = strtolower(preg_replace('/[^a-z0-9]/i', '', (string)$prenom . (string)$nom));
    if ($identifiant === '') {
      $identifiant = 'user' . time();
    }
    $st = $this->pdo->prepare("
      INSERT INTO utilisateur(id_role, nom, prenom, telephone, email, identifiant, mot_de_passe, date_embauche)
      VALUES(1, ?, ?, ?, ?, ?, ?, date('now'))
    ");
    $st->execute([(string)$nom, (string)$prenom, (string)$telephone, (string)$email, $identifiant, (string)$hash]);
    return $this->pdo->lastInsertId();
  }
}
