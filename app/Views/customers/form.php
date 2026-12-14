<?php

declare(strict_types=1);

/** @var string $mode */
$mode = $mode ?? 'create';
/** @var array{id: int|string|null, name: string, phone: ?string, email: ?string} $customer */
$customer = $customer ?? ['id' => null, 'name' => '', 'phone' => '', 'email' => ''];
/** @var array<string, string> $errors */
$errors = $errors ?? [];

$e = static fn(mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$isEdit = ($mode === 'edit');
<<<<<<< HEAD
$id = $e($customer['id'] ?? '');
$action = $isEdit ? '/customers/' . $id . '/edit' : '/customers';
=======
$isCreate = ($mode === 'create');
$action = $isEdit ? '/customers/' . $e($customer['id'] ?? '') . '/edit' : '/customers';
>>>>>>> f07a092 (fix port and example bdd)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Modifier un client' : 'Nouveau client' ?> — La Cuillère</title>
</head>
<body>
    <nav aria-label="Fil d'Ariane">
        <a href="/">Accueil</a> / <a href="/customers">Clients</a> /
        <span><?= $isEdit ? 'Modifier' : 'Créer' ?></span>
    </nav>

    <h1><?= $isEdit ? 'Modifier un client' : 'Créer un client' ?></h1>

    <?php if (!empty($errors['general'])): ?>
        <div role="alert">[ERREUR] <?= $e($errors['general']) ?></div>
    <?php endif; ?>

    <form id="customer-form" action="<?= $e($action) ?>" method="post">
        <div>
            <label for="name">Nom *</label><br>
            <input id="name" name="name" type="text" value="<?= $e($customer['name'] ?? '') ?>" required>
            <?php if (!empty($errors['name'])): ?>
                <div role="alert"><?= $e($errors['name']) ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label for="phone">Téléphone</label><br>
            <input id="phone" name="phone" type="text" value="<?= $e($customer['phone'] ?? '') ?>">
            <?php if (!empty($errors['phone'])): ?>
                <div role="alert"><?= $e($errors['phone']) ?></div>
            <?php endif; ?>
        </div>

        <div>
            <label for="email">E-mail</label><br>
            <input id="email" name="email" type="email" value="<?= $e($customer['email'] ?? '') ?>">
            <?php if (!empty($errors['email'])): ?>
                <div role="alert"><?= $e($errors['email']) ?></div>
            <?php endif; ?>
        </div>

        <p>
            <button id="submit-btn" type="submit"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?></button>
            <a href="/customers">Annuler</a>
        </p>
    </form>

    <script>
        const form = document.getElementById('customer-form');
        const btn = document.getElementById('submit-btn');
        if (form && btn) {
            form.addEventListener('submit', () => {
                btn.disabled = true;
                btn.textContent = 'Envoi en cours...';
            });
        }
    </script>
</body>
</html>