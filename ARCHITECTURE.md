# Architecture MVC - Flight Validation + Auth

## Flux d'inscription

```
┌─────────────────────────────────────────────────────────────┐
│                    GET /register                             │
│                 (showRegister)                               │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │          register.php (Vue)                          │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Form: nom, prenom, email, password, tel      │  │  │
│  │  │  On blur → AJAX POST /api/validate/register  │  │  │
│  │  │           ↓                                    │  │  │
│  │  │        JSON Response:                         │  │  │
│  │  │        {ok, errors, values}                   │  │  │
│  │  │        Affichage des erreurs en temps réel   │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  └──────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            │
                            ↓
        ┌───────────────────────────────────────┐
        │   POST /api/validate/register (AJAX) │
        │      (validateRegisterAjax)           │
        │                                        │
        │  ├─ Validator::validateRegister()    │
        │  ├─ Retour JSON                      │
        │  └─ Affichage temps réel             │
        └───────────────────────────────────────┘
                            │
                    (Submit form)
                            ↓
        ┌───────────────────────────────────────┐
        │      POST /register                   │
        │      (postRegister)                   │
        │                                        │
        │  ├─ Validator::validateRegister()    │
        │  ├─ UserService::register()          │
        │  │  └─ password_hash()               │
        │  │  └─ UserRepository::create()      │
        │  └─ Si OK → page success             │
        └───────────────────────────────────────┘
                            ↓
                    ✅ Inscription OK
                  Utilisateur peut login
```

## Flux de connexion

```
┌─────────────────────────────────────────────────────────────┐
│                    GET /login                                │
│                 (showLogin)                                  │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │          login.php (Vue)                            │  │
│  │  ┌────────────────────────────────────────────────┐  │  │
│  │  │  Form: email, password                        │  │  │
│  │  │  Submit → POST /login                         │  │  │
│  │  │                                                │  │  │
│  │  │  Lien vers /register si pas inscrit           │  │  │
│  │  └────────────────────────────────────────────────┘  │  │
│  └──────────────────────────────────────────────────────┘  │
└─────────────────────────────────────────────────────────────┘
                            │
                    (Submit form)
                            ↓
        ┌───────────────────────────────────────┐
        │      POST /login                      │
        │      (postLogin)                      │
        │                                        │
        │  ├─ Validator::validateLogin()       │
        │  │  ├─ Email: required + format      │
        │  │  └─ Password: required            │
        │  │                                    │
        │  ├─ UserService::login()             │
        │  │  ├─ UserRepository::findByEmail() │
        │  │  └─ password_verify()             │
        │  │                                    │
        │  ├─ Si OK:                           │
        │  │  ├─ $_SESSION['user_id']          │
        │  │  ├─ $_SESSION['user_email']       │
        │  │  └─ Affiche login-success.php     │
        │  │                                    │
        │  └─ Si FAIL: message erreur          │
        └───────────────────────────────────────┘
                            ↓
                ┌─────────────────────────┐
                │  login-success.php      │
                │                         │
                │  Affiche:               │
                │  • Nom + Prénom         │
                │  • Email                │
                │  • Téléphone            │
                │  • Bouton Logout        │
                └─────────────────────────┘
                            │
                    (Clic Logout)
                            ↓
        ┌───────────────────────────────────────┐
        │      GET /logout                      │
        │      (logout)                         │
        │                                        │
        │  ├─ session_destroy()                │
        │  └─ Redirection /login               │
        └───────────────────────────────────────┘
```

## Couches MVC

```
┌──────────────────────────────────────────────────────┐
│                   ROUTES                             │
│  routes.php: GET/POST /register, /login, /logout    │
└──────────────────────────────────────────────────────┘
                        ↓
┌──────────────────────────────────────────────────────┐
│              CONTROLLERS                             │
│  AuthController:                                    │
│  ├─ showRegister()                                 │
│  ├─ postRegister()                                 │
│  ├─ validateRegisterAjax()                         │
│  ├─ showLogin()                                    │
│  ├─ postLogin()                                    │
│  └─ logout()                                       │
└──────────────────────────────────────────────────────┘
                        ↓
┌──────────────────────────────────────────────────────┐
│              SERVICES                                │
│  Validator:                                         │
│  ├─ validateRegister(input, repo)                  │
│  └─ validateLogin(input)                           │
│                                                     │
│  UserService:                                       │
│  ├─ register(values, plainPassword)                │
│  └─ login(email, plainPassword)                    │
└──────────────────────────────────────────────────────┘
                        ↓
┌──────────────────────────────────────────────────────┐
│            REPOSITORIES                              │
│  UserRepository:                                    │
│  ├─ emailExists(email)                             │
│  ├─ findByEmail(email)                             │
│  └─ create(nom, prenom, email, hash, tel)          │
└──────────────────────────────────────────────────────┘
                        ↓
┌──────────────────────────────────────────────────────┐
│           DATABASE (MySQL)                           │
│  Table: users                                       │
│  ├─ id (INT PK AI)                                 │
│  ├─ nom (VARCHAR)                                  │
│  ├─ prenom (VARCHAR)                               │
│  ├─ email (VARCHAR UNIQUE)                         │
│  ├─ password_hash (VARCHAR)                        │
│  ├─ telephone (VARCHAR)                            │
│  └─ created_at (TIMESTAMP)                         │
└──────────────────────────────────────────────────────┘
```

## Validations

### Inscription (validateRegister)
```
Input: {nom, prenom, email, password, confirm_password, tel}
                        ↓
    ├─ Nom: >= 2 chars
    ├─ Prenom: >= 2 chars
    ├─ Email: format valide + UNIQUE en BD
    ├─ Password: >= 8 chars
    ├─ Confirm: doit = password
    └─ Tel: 8-15 chiffres uniquement
                        ↓
Output: {ok, errors, values}
```

### Connexion (validateLogin)
```
Input: {email, password}
                        ↓
    ├─ Email: required + format valide
    └─ Password: required
                        ↓
Output: {ok, errors, values}
            + password_verify() en UserService
```

## Sécurité

```
┌─ Hash passwords ─────────────────┐
│  password_hash($pwd, PASSWORD_...) │
│  password_verify($pwd, $hash)      │
└────────────────────────────────────┘

┌─ SQL Injection ──────────────────┐
│  $pdo->prepare()                   │
│  execute([$param1, $param2])       │
└────────────────────────────────────┘

┌─ XSS / HTML Injection ───────────┐
│  htmlspecialchars($var)            │
│  ENT_QUOTES, UTF-8                 │
└────────────────────────────────────┘

┌─ Authentication ─────────────────┐
│  $_SESSION['user_id']              │
│  $_SESSION['user_email']           │
│  session_start() / session_destroy()│
└────────────────────────────────────┘
```
