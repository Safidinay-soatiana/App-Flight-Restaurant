<?php

declare(strict_types=1);

/** @var array{id: int|string, name: string, phone: ?string, email: ?string, created_at?: ?string} $customer */
$customer = $customer ?? ['id' => 0, 'name' => '', 'phone' => null, 'email' => null, 'created_at' => ''];

$e = static fn(mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
<<<<<<< HEAD
$id = $e($customer['id'] ?? '');
=======
>>>>>>> f07a092 (fix port and example bdd)
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail client — La Cuillère</title>
</head>
<body>
    <nav aria-label="Fil d'Ariane">
        <a href="/">Accueil</a> / <a href="/customers">Clients</a> / <span><?= $e($customer['name'] ?? '') ?></span>
    </nav>

    <h1><?= $e($customer['name'] ?? '') ?></h1>
    <ul>
        <li><strong>Téléphone :</strong> <?= $e($customer['phone'] ?? 'Non renseigné') ?></li>
        <li><strong>E-mail :</strong> <?= $e($customer['email'] ?? 'Non renseigné') ?></li>
        <li><strong>Créé le :</strong> <?= $e($customer['created_at'] ?? 'Non renseigné') ?></li>
    </ul>

    <p>
<<<<<<< HEAD
        <a href="/customers/<?= $id ?>/edit">Modifier</a>
        <a href="/customers">Retour à la liste</a>
    </p>

    <form action="/customers/<?= $id ?>/delete" method="post"
=======
        <a href="/customers/<?= $e($customer['id'] ?? '') ?>/edit">Modifier</a>
        <a href="/customers">Retour à la liste</a>
    </p>

    <form action="/customers/<?= $e($customer['id'] ?? '') ?>/delete" method="post"
>>>>>>> f07a092 (fix port and example bdd)
          onsubmit="return confirm('Confirmer la suppression de ce client ?');">
        <button type="submit">Supprimer ce client</button>
    </form>
</body>
</html>