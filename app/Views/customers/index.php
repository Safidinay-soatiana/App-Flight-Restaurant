<?php

declare(strict_types=1);

/** @var array<int, array{id: int|string, name: string, phone: ?string, email: ?string}> $customers */
$customers = $customers ?? [];
/** @var int $page */
$page = $page ?? 1;
/** @var int $totalPages */
$totalPages = $totalPages ?? 1;
/** @var int $total */
$total = $total ?? 0;
/** @var ?array{type: string, message: string} $flash */
$flash = $flash ?? null;

$e = static fn(mixed $v): string => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Clients — La Cuillère</title>
</head>
<body>
    <nav aria-label="Fil d'Ariane">
        <a href="/">Accueil</a> / <span>Clients</span>
    </nav>

    <h1>Clients (<?= $e($total) ?>)</h1>
    <p><a href="/customers/create">+ Nouveau client</a></p>

    <?php if (!empty($flash)): ?>
        <div role="status">
            <strong><?= ($flash['type'] ?? '') === 'success' ? '[OK]' : '[INFO/ERREUR]' ?></strong>
            <?= $e($flash['message'] ?? '') ?>
        </div>
    <?php endif; ?>

    <?php if (empty($customers)): ?>
        <p>Aucun client actif enregistré pour le moment. Commencez par créer un client pour saisir des commandes.</p>
        <p><a href="/customers/create">Ajouter un premier client</a></p>
    <?php else: ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Téléphone</th>
                    <th>E-mail</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($customers as $c): ?>
<<<<<<< HEAD
                    <?php $id = $e($c['id'] ?? ''); ?>
=======
>>>>>>> f07a092 (fix port and example bdd)
                    <tr>
                        <td><?= $e($c['name'] ?? '') ?></td>
                        <td><?= $e($c['phone'] ?? '—') ?></td>
                        <td><?= $e($c['email'] ?? '—') ?></td>
                        <td>
<<<<<<< HEAD
                            <a href="/customers/<?= $id ?>">Détail</a> |
                            <a href="/customers/<?= $id ?>/edit">Modifier</a> |
                            <form action="/customers/<?= $id ?>/delete" method="post" style="display:inline;"
=======
                            <a href="/customers/<?= $e($c['id'] ?? '') ?>">Détail</a> |
                            <a href="/customers/<?= $e($c['id'] ?? '') ?>/edit">Modifier</a> |
                            <form action="/customers/<?= $e($c['id'] ?? '') ?>/delete" method="post" style="display:inline;"
>>>>>>> f07a092 (fix port and example bdd)
                                  onsubmit="return confirm('Confirmer la suppression de ce client ?');">
                                <button type="submit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ($totalPages > 1): ?>
            <p>
                <?php if ($page > 1): ?>
                    <a href="/customers?page=<?= $e($page - 1) ?>">Précédent</a>
                <?php endif; ?>
                <span>Page <?= $e($page) ?> / <?= $e($totalPages) ?></span>
                <?php if ($page < $totalPages): ?>
                    <a href="/customers?page=<?= $e($page + 1) ?>">Suivant</a>
                <?php endif; ?>
            </p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>