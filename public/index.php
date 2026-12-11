<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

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

// 2. Route d'accueil
Flight::route('GET /', function (): void {
    Flight::response()
        ->status(200)
        ->write('Bonjour depuis La Cuillère (FlightPHP) !');
});

// 3. Route de test de la base SQLite
Flight::route('GET /test-db', function (): void {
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

// 4. Page 404 personnalisée (route inexistante)
Flight::map('notFound', function (): void {
    Flight::response()
        ->status(404)
        ->write('Page introuvable (404). <a href="/">Retour à l\'accueil</a>');
});

// 5. Démarrage de FlightPHP
Flight::start();