<?php
// Simple autoloader pour les classes du projet
spl_autoload_register(function ($class) {
    // Remplace les backslashes par des slashes
    $file = str_replace('\\', '/', $class);
    
    // Essaie différents chemins
    $paths = [
        __DIR__ . '/../app/' . $file . '.php',
        __DIR__ . '/../app/services/' . basename($file) . '.php',
        __DIR__ . '/../app/controllers/' . basename($file) . '.php',
        __DIR__ . '/../app/repositories/' . basename($file) . '.php',
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Flight mock - si Flight n'est pas installé
if (!class_exists('Flight')) {
    class Flight {
        public static $routes = [];
        public static $db_instance = null;
        public static $config = [];
        
        public static function register($name, $class, $args = []) {
            self::$config[$name] = [$class, $args];
        }
        
        public static function db() {
            if (!self::$db_instance) {
                try {
                    $registered = self::$config['db'] ?? null;
                    if ($registered) {
                        [$class, $args] = $registered;
                        self::$db_instance = new $class(...$args);
                    } else {
                        require_once __DIR__ . '/../app/config.php';
                        self::$db_instance = new PDO(
                            'sqlite:' . DB_PATH,
                            null,
                            null,
                            [
                                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                            ]
                        );
                    }
                } catch (Exception $e) {
                    die("DB Connection Error: " . $e->getMessage());
                }
            }
            return self::$db_instance;
        }
        
        public static function set($key, $value) {
            self::$config[$key] = $value;
        }
        
        public static function route($method_path, $handler) {
            self::$routes[] = [$method_path, $handler];
        }
        
        public static function render($view, $data = []) {
            extract($data);
            $view_file = __DIR__ . '/../app/views/' . str_replace('.', '/', $view) . '.php';
            if (file_exists($view_file)) {
                require $view_file;
            } else {
                echo "View not found: $view_file";
            }
        }
        
        public static function request() {
            return (object)[
                'data' => (object)array_merge($_POST, $_GET),
                'method' => $_SERVER['REQUEST_METHOD'],
                'url' => $_SERVER['REQUEST_URI']
            ];
        }
        
        public static function json($data) {
            header('Content-Type: application/json');
            echo json_encode($data);
        }
        
        public static function redirect($url) {
            header("Location: $url");
            exit;
        }
        
        /** Page introuvable (404) : même nom que dans le vrai Flight. */
        public static function notFound() {
            http_response_code(404);
            self::render('errors/404', ['pageTitle' => 'Page introuvable']);
            exit;
        }

        public static function start() {
            // Route dispatcher
            $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $request_uri = str_replace('/flight-mvc-validation-skeleton/public', '', $request_uri);
            if (!$request_uri || $request_uri === '/') $request_uri = '/register';

            $http_method = $_SERVER['REQUEST_METHOD'];

            foreach (self::$routes as [$route_pattern, $handler]) {
                $parts = explode(' ', $route_pattern, 2);
                $route_method = $parts[0];
                $route_path = $parts[1] ?? '/';
                if ($route_method !== $http_method) continue;

                // Paramètres de route, même syntaxe que Flight : /departs/@id ou /departs/@id:[0-9]+
                $regex = '#^' . preg_replace_callback('/@(\w+)(?::([^\/]+))?/', function ($m) {
                    return '(' . ($m[2] ?? '[^/]+') . ')';
                }, $route_path) . '$#';

                if (preg_match($regex, $request_uri, $m)) {
                    array_shift($m);   // $m = valeurs capturées (ex. ['5']), transmises au contrôleur
                    if (is_array($handler)) {
                        [$class, $action] = $handler;
                        $class::$action(...$m);
                    } else {
                        $handler(...$m);
                    }
                    return;
                }
            }
            self::notFound();
        }
    }
}

return [];
