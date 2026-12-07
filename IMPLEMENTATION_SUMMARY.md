# 📋 Résumé des modifications - Flight MVC Validation + Authentification

## ✅ Tâches complétées

### 1. **Faire marcher l'exemple** ✅
- Base de données créée: `tp_validation2`
- Table `users` initialisée avec schema
- Configuration DB en place dans `app/config.php`

### 2. **Validation de confirmation de mot de passe** ✅
- Déjà implémentée dans `Validator::validateRegister()`
- Vérification: `$password !== $confirm`
- Message d'erreur approprié si mismatch

### 3. **Validation d'email unique** ✅
- Déjà implémentée: `UserRepository::emailExists()`
- Vérification lors de l'inscription: `$repo->emailExists($values['email'])`
- Contrainte UNIQUE en base de données

### 4. **Page de login avec authentification** ✅ NEW
- Nouvelle route `GET /login` → affiche formulaire
- Nouvelle route `POST /login` → vérifie identifiants
- Nouvelle route `GET /logout` → déconnexion
- Page de succès affichant infos utilisateur
- Gestion de session PHP

---

## 📁 Fichiers modifiés

### Contrôleur
**[AuthController.php](app/controllers/AuthController.php)** - Nouvelles méthodes:
- `showLogin()` - Affiche formulaire de connexion
- `postLogin()` - Traite soumission connexion
- `logout()` - Déconnexion

### Services
**[UserService.php](app/services/UserService.php)** - Nouveau:
- `login($email, $plainPassword)` - Authentification avec vérification password_verify()

**[Validator.php](app/services/Validator.php)** - Nouveau:
- `validateLogin($input)` - Validation email/password obligatoires

### Repositories
**[UserRepository.php](app/repositories/UserRepository.php)** - Nouveau:
- `findByEmail($email)` - Récupère utilisateur par email

### Routes
**[routes.php](app/routes.php)** - Nouvelles routes:
- `GET /login` → AuthController::showLogin
- `POST /login` → AuthController::postLogin
- `GET /logout` → AuthController::logout
- `GET /` → Redirection /register

### Bootstrap
**[bootstrap.php](app/bootstrap.php)** - Nouveau:
- `session_start()` au démarrage

### Vues (NEW)
**[views/auth/login.php](app/views/auth/login.php)** - Formulaire connexion
**[views/auth/login-success.php](app/views/auth/login-success.php)** - Page succès

**[views/auth/register.php](app/views/auth/register.php)** - Modificé:
- Ajout lien vers page login

---

## 🔒 Sécurité implémentée

✅ Hachage des mots de passe: `password_hash()` + `password_verify()`
✅ Échappe HTML: `htmlspecialchars()`
✅ Préparation SQL: `$pdo->prepare()` + placeholders
✅ Sessions PHP pour authentification
✅ Validation côté serveur systématique
✅ Email unique en base

---

## 🚀 Utilisation

### Inscription:
```
1. GET /register
2. Remplir formulaire
3. Validation AJAX on blur
4. POST /register (revalidé)
5. Message succès
```

### Connexion:
```
1. GET /login
2. Saisir email + password
3. POST /login (validation + auth)
4. Si OK → session créée + page succès
5. Affichage infos utilisateur
6. Lien logout disponible
```

---

## 📝 Validations

### Inscription:
- Nom/Prénom: min 2 chars
- Email: format valide + UNIQUE
- Password: min 8 chars
- Confirmation: doit correspondre
- Téléphone: 8-15 chiffres

### Connexion:
- Email: obligatoire + format valide
- Password: obligatoire
- Vérification en base
- Message si incorrect

---

## 🧪 Tests recommandés

1. Créer compte: nom, prénom, email valide, password + confirm
2. Se connecter: email + password corrects
3. Essayer mauvais password: message d'erreur
4. Essayer email inexistant: message d'erreur
5. Vérifier session conservée après connexion
6. Test logout

---

**Projet complété et prêt à l'emploi!** 🎉
