<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/Models/CustomerModel.php';
require_once __DIR__ . '/../app/Controllers/CustomerController.php';
require_once __DIR__ . '/../app/Models/UserModel.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

$dbFile = __DIR__ . '/../database/lacuillere.sqlite';

// 1. Enregistrement de la connexion PDO (SQLite)
Flight::register('db', PDO::class, [
    'sqlite:' . $dbFile,
], function (PDO $db) use ($dbFile): void {
    if (!is_file($dbFile)) {
        throw new RuntimeException('Base de données SQLite introuvable. Exécutez d\'abord l\'initialisation.');
    }

    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    $db->exec('PRAGMA foreign_keys = ON;');
});

// 2. Authentification
$makeAuthController = static function (): AuthController {
    return new AuthController(new UserModel(Flight::db()));
};

$requireAuthentication = static function (): bool {
    if (!isset($_SESSION['user']['id']) || !is_int($_SESSION['user']['id'])) {
        Flight::redirect('/login');
        return false;
    }

    return true;
};

Flight::route('GET /register', static function () use ($makeAuthController): void {
    $makeAuthController()->registerForm();
});
Flight::route('POST /register', static function () use ($makeAuthController): void {
    $makeAuthController()->register();
});
Flight::route('GET /login', static function () use ($makeAuthController): void {
    $makeAuthController()->loginForm();
});
Flight::route('POST /login', static function () use ($makeAuthController): void {
    $makeAuthController()->login();
});
Flight::route('POST /logout', static function () use ($makeAuthController, $requireAuthentication): void {
    if ($requireAuthentication()) {
        $makeAuthController()->logout();
    }
});

// 3. Route d'accueil
Flight::route('GET /', function () use ($makeAuthController): void {
    $content = '<h1>La Cuillère</h1><p>Bonjour depuis La Cuillère (FlightPHP) !</p>';
    if (isset($_SESSION['user']['id']) && is_int($_SESSION['user']['id'])) {
        $name = htmlspecialchars($_SESSION['user']['name'], ENT_QUOTES, 'UTF-8');
        $csrfToken = htmlspecialchars($makeAuthController()->csrfToken(), ENT_QUOTES, 'UTF-8');
        $content .= '<p>Connecté en tant que ' . $name . '.</p>'
            . '<p><a href="/customers">Gérer les clients</a></p>'
            . '<form action="/logout" method="post"><input type="hidden" name="csrf_token" value="'
            . $csrfToken . '"><button type="submit">Se déconnecter</button></form>';
    } else {
        $content .= '<p><a href="/login">Se connecter</a> | <a href="/register">Créer un compte</a></p>';
    }
    Flight::response()->status(200)->write($content);
});

// 4. Route de test de la base SQLite
Flight::route('GET /test-db', static function () use ($requireAuthentication): void {
    if (!$requireAuthentication()) {
        return;
    }

    try {
        $db = Flight::db();
        $stmt = $db->query(
            'SELECT id, name, phone, email
             FROM customers
             WHERE deleted_at IS NULL
             ORDER BY id ASC'
        );
        $customers = $stmt->fetchAll();

        Flight::json([
            'status' => 'ok',
            'count' => count($customers),
            'customers' => $customers,
        ]);
    } catch (Throwable $e) {
        error_log('[La Cuillère][test-db] ' . $e->getMessage());
        Flight::response()
            ->status(500)
            ->write('Une erreur interne est survenue lors de l\'accès aux données.');
    }
});

// 5. Routes clients (instanciation à la demande dans chaque route)
$makeController = static function (): CustomerController {
    return new CustomerController(new CustomerModel(Flight::db()));
};

Flight::route('GET /customers', static function () use ($makeController, $requireAuthentication): void {
    if (!$requireAuthentication()) {
        return;
    }
    $makeController()->index();
});
Flight::route('GET /customers/create', static function () use ($makeController, $requireAuthentication): void {
    if (!$requireAuthentication()) {
        return;
    }
    $makeController()->createForm();
});
Flight::route('POST /customers', static function () use ($makeController, $requireAuthentication): void {
    if (!$requireAuthentication()) {
        return;
    }
    $makeController()->createStore();
});
Flight::route('GET /customers/@id', static function (string $id) use ($makeController, $requireAuthentication): void {
    if (!$requireAuthentication()) {
        return;
    }
    $makeController()->show($id);
});
Flight::route('GET /customers/@id/edit', static function (string $id) use ($makeController, $requireAuthentication): void {
    if (!$requireAuthentication()) {
        return;
    }
    $makeController()->editForm($id);
});
Flight::route('POST /customers/@id/edit', static function (string $id) use ($makeController, $requireAuthentication): void {
    if (!$requireAuthentication()) {
        return;
    }
    $makeController()->updateStore($id);
});
Flight::route('POST /customers/@id/delete', static function (string $id) use ($makeController, $requireAuthentication): void {
    if (!$requireAuthentication()) {
        return;
    }
    $makeController()->delete($id);
});

// 6. Page 404 personnalisée (route inexistante)
Flight::map('notFound', function (): void {
    Flight::response()
        ->status(404)
        ->write('Page introuvable (404). <a href="/">Retour à l\'accueil</a>');
});

// 7. Démarrage de FlightPHP
Flight::start();