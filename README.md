## Démarrage local

Depuis la racine du projet, démarrez le serveur PHP avec :

```sh
php -S 127.0.0.1:8000 -t public public/router.php
```

Ouvrez ensuite <(http://localhost:8000)>. Le routeur PHP transmet les URL de l'application à FlightPHP.
Dans VS Code, vous pouvez également lancer la tâche « Démarrer le serveur PHP (port 8000) ».

## Étape 7 — Inscription et authentification

1. Ouvrez <http://127.0.0.1:8000/register> et créez un compte.
2. L'application enregistre l'e-mail et un hachage du mot de passe dans `users`, puis ouvre une session.
3. La gestion des clients et `/test-db` demandent une session valide.
4. Utilisez le bouton « Se déconnecter » pour fermer la session. La connexion est disponible sur `/login`.

Le contrôleur valide les formulaires et gère la session. Le modèle `UserModel` fait les requêtes SQL et hache le mot de passe avec `password_hash(..., PASSWORD_DEFAULT)` avant de l'enregistrer. À la connexion, le contrôleur vérifie ce hachage avec `password_verify()`. Les formulaires POST contiennent aussi un jeton CSRF de session.

## Règles de travail (Git)

### Branches
- `main` : code stable et fonctionnel uniquement.
- Une branche par fonctionnalité ou tâche : `feat/nom-tache` (ex: `feat/auth-login`, `feat/clients-crud`, `fix/route-404`).
- Ne pas pousser directement sur `main` sans vérifier que l'application tourne.

### Messages de commit
Format : `type(portée): description claire et précise`
- `feat(...)` : nouvelle fonctionnalité
- `fix(...)` : correction de bug
- `db(...)` : schéma SQL, seed, base SQLite
- `ui(...)` : maquettes, CSS, vues
- `docs(...)` : README, note de recherche, suivi `.md`
- `chore(...)` : configuration, `.gitignore`, outils

- git add .gitignore
- git commit -m "chore(git): add .gitignore excluding vendor and local files"

- git add README.md README.pdf Todo.txt
- git add README.md
- git commit -m "docs(project): update"

- git add Todo.txt
- git commit -m "docs(todo): update step progress notes in Todo.txt"

- git add composer.json composer.lock public/index.php
- git commit -m "feat(core): install FlightPHP and add initial hello route"

- sqlite3 database/lacuillere.sqlite ".read database/schema.sql"
- sqlite3 database/lacuillere.sqlite ".read database/seed.sql"

- git add docs/schema.md database/schema.sql database/seed.sql public/index.php
- git commit -m "db(schema): add SQLite schema, seed data and PDO connection"

- git push origin main
