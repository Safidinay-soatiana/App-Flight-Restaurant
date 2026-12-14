<?php
<<<<<<< HEAD

declare(strict_types=1);

=======
declare(strict_types=1);
>>>>>>> f07a092 (fix port and example bdd)
$e = static fn(mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Introuvable (404) — La Cuillère</title>
</head>
<body>
    <h1>Ressource introuvable (404)</h1>
    <p><?= $e($message ?? 'La page ou le client demandé est introuvable.') ?></p>
    <p><a href="/customers">Retour à la liste des clients</a> | <a href="/">Accueil</a></p>
</body>
</html>