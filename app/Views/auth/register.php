<?php

declare(strict_types=1);

$user = $user ?? ['name' => '', 'email' => ''];
$errors = $errors ?? [];
$csrfToken = $csrfToken ?? '';
$e = static fn(mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription — La Cuillère</title>
</head>
<body>
    <nav aria-label="Fil d'Ariane">
        <a href="/">Accueil</a> / <span>Inscription</span>
    </nav>

    <h1>Créer un compte</h1>

    <?php if (!empty($errors['general'])): ?>
        <div role="alert"><?= $e($errors['general']) ?></div>
    <?php endif; ?>

    <form action="/register" method="post">
        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
        <div>
            <label for="name">Nom *</label><br>
            <input id="name" name="name" type="text" value="<?= $e($user['name'] ?? '') ?>" required minlength="2" maxlength="120" autocomplete="name">
            <?php if (!empty($errors['name'])): ?>
                <div role="alert"><?= $e($errors['name']) ?></div>
            <?php endif; ?>
        </div>
        <div>
            <label for="email">Adresse e-mail *</label><br>
            <input id="email" name="email" type="email" value="<?= $e($user['email'] ?? '') ?>" required maxlength="254" autocomplete="email">
            <?php if (!empty($errors['email'])): ?>
                <div role="alert"><?= $e($errors['email']) ?></div>
            <?php endif; ?>
        </div>
        <div>
            <label for="password">Mot de passe * (8 caractères minimum)</label><br>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            <?php if (!empty($errors['password'])): ?>
                <div role="alert"><?= $e($errors['password']) ?></div>
            <?php endif; ?>
        </div>
        <div>
            <label for="password_confirmation">Confirmer le mot de passe *</label><br>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
            <?php if (!empty($errors['password_confirmation'])): ?>
                <div role="alert"><?= $e($errors['password_confirmation']) ?></div>
            <?php endif; ?>
        </div>
        <p><button type="submit">Créer mon compte</button></p>
    </form>

    <p>Vous avez déjà un compte ? <a href="/login">Se connecter</a></p>
</body>
</html>
