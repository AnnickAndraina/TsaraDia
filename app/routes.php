<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/DepartController.php';
require_once __DIR__ . '/controllers/TrajetController.php';
require_once __DIR__ . '/services/Auth.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/DepartValidator.php';
require_once __DIR__ . '/services/TrajetValidator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/repositories/DepartRepository.php';
require_once __DIR__ . '/repositories/TrajetRepository.php';

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /login', ['AuthController', 'showLogin']);
Flight::route('POST /login', ['AuthController', 'postLogin']);
Flight::route('GET /logout', ['AuthController', 'logout']);

Flight::route('GET /accueil', ['AuthController', 'showAccueil']);

Flight::route('GET /clients', ['ClientController', 'index']);

// ---- Départs (= « produits ») ----
Flight::route('GET /departs', ['DepartController', 'index']);
Flight::route('GET /departs/nouveau', ['DepartController', 'create']);
Flight::route('POST /departs', ['DepartController', 'store']);
Flight::route('GET /departs/@id:[0-9]+', ['DepartController', 'show']);
Flight::route('GET /departs/@id:[0-9]+/modifier', ['DepartController', 'edit']);
Flight::route('POST /departs/@id:[0-9]+/modifier', ['DepartController', 'update']);

// ---- Trajets (= « catégories ») ----
Flight::route('GET /trajets', ['TrajetController', 'index']);
Flight::route('GET /trajets/nouveau', ['TrajetController', 'create']);
Flight::route('POST /trajets', ['TrajetController', 'store']);
Flight::route('GET /trajets/@id:[0-9]+/modifier', ['TrajetController', 'edit']);
Flight::route('POST /trajets/@id:[0-9]+/modifier', ['TrajetController', 'update']);


Flight::route('GET /', function() {
  Flight::redirect('/accueil');
});
