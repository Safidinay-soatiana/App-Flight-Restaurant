<?php

declare(strict_types=1);

$email = $email ?? '';
$errors = $errors ?? [];
$csrfToken = $csrfToken ?? '';
$e = static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — La Cuillère</title>
</head>
<body>
    <nav aria-label="Fil d'Ariane">
        <a href="/">Accueil</a> / <span>Connexion</span>
    </nav>

    <h1>Se connecter</h1>

    <?php if (!empty($errors['general'])): ?>
        <div role="alert"><?= $e($errors['general']) ?></div>
    <?php endif; ?>

    <form action="/login" method="post">
        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
        <div>
            <label for="email">Adresse e-mail</label><br>
            <input id="email" name="email" type="email" value="<?= $e($email) ?>" required autocomplete="email">
        </div>
        <div>
            <label for="password">Mot de passe</label><br>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </div>
        <p><button type="submit">Se connecter</button></p>
    </form>

    <p>Pas encore de compte ? <a href="/register">Créer un compte</a></p>
</body>
</html>
