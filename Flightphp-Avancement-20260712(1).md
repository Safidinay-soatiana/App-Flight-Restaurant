# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.  
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
| --- | --- |
| Membre 1 (nom, prénom) | Safidinay-soatiana |
| ETU 1 (numéro étudiant du membre 1) | 4107 |
| Membre 2 (nom, prénom) | Michael4084 |
| ETU 2 (numéro étudiant du membre 2) | 4084 |
| Contexte choisi (gargote, papeterie, autre) | Restaurant |
| Nom du projet | La Cuillère |
| Adresse du dépôt Git | https://github.com/Safidinay-soatiana/App-Flight-Restaurant.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

À faire

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
| --- | --- | --- | --- |
| 1 | Organisation du binôme | Terminé | 08/12/26 |
| 2 | Environnement installé | En cours | 07/12/26 |
| 3 | Premier « Hello » avec Flight | À faire | 08/12/26 |
| 4 | Cahier des charges lu et note de recherche commencée | À faire | 08/12/26 |
| 5 | Modèle de données et base SQLite | À faire | 09/12/26 |
| 6 | Première entité de bout en bout (clients) | À faire | 09/12/26 |
| 7 | Authentification et rôles | À faire | 10/12/26 |
| 8 | Maquettes et retours visuels | À faire | 11/12/26 |
| 9 | Jalon de fin de séance | À faire | 12/12/26 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** 4107

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version :  8.2.12)
- [x] Composer installé (version :  2.10.0)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [ ] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie la requête HTTP (ex GET /) vers index.php.FlightPHP associe l'URL à la route correspondante et exécute son callback.La réponse générée est renvoyée par FlightPHP au navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [ ] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur (Employé) | Gestionnaire | Administrateur |
| --- | --- | --- | --- | --- |
| S'inscrire / Se connecter | Oui | Déjà connecté | Déjà connecté | Déjà connecté |
| Consulter le tableau de bord | Non | Non (ou limité) | Oui | Oui |
| Clients (liste, détail, création, modif) | Non | Oui | Oui | Oui |
| Clients (suppression logique) | Non | Non | Oui | Oui |
| Produits & Catégories (lecture) | Non | Oui | Oui | Oui |
| Produits & Catégories (création, modif, supp. logique) | Non | Non | Oui | Oui |
| Commandes (créer, voir/modifier les siennes) | Non | Oui (ses commandes) | Oui (toutes) | Oui (toutes) |
| Commandes (annuler une commande) | Non | Non | Oui | Oui |
| Suppression définitive (base) | Non | Non | Non | Oui |
| Gérer les comptes et les rôles | Non | Non | Non | Oui |
| Modifier son propre profil / mot de passe (sans changer de rôle) | Non | Oui | Oui | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
| --- | --- | --- |
| Comment stocker un mot de passe en sécurité ? | Un mot de passe ne doit jamais être stocké en clair. Il faut le hacher côté serveur avec un algorithme lent et dédié comme `bcrypt` ou `argon2` (via `password_hash()` en PHP), qui intègre automatiquement un sel unique. Lors de la connexion, on vérifie la saisie avec `password_verify()`. | Documentation PHP (`password_hash`) / OWASP Password Storage Cheat Sheet |
| Authentification et autorisation : quelle différence ? Où vérifier les droits ? | L'authentification vérifie l'identité de l'utilisateur (qui est connecté), tandis que l'autorisation vérifie ce qu'il a le droit de faire selon son rôle ou la propriété de la donnée. Les droits doivent toujours être vérifiés côté serveur sur chaque route et action, car masquer un bouton côté interface ne protège rien. | OWASP Authorization Cheat Sheet |
| Que désigne une route ? Comment traiter une adresse inexistante ? | Une route associe une méthode HTTP et une URL précise à une fonction ou un contrôleur chargé de générer la réponse. Si l'adresse demandée n'existe pas ou si un identifiant est introuvable en base, le serveur doit renvoyer un code HTTP 404 avec une page d'erreur claire et un lien de retour. | Documentation FlightPHP / MDN Web Docs (HTTP 404) |

---

## Étape 5 : Modèle de données et base SQLite

- [ ] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ ] Fichier `schema.sql` écrit
- [ ] Fichier `seed.sql` avec des données de démonstration
- [ ] Base SQLite créée à partir des scripts
- [ ] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --- | --- | --- | --- |
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --- | --- | --- | --- |
| Inscription | [ ] | … | … |
| Connexion avec mot de passe haché | [ ] | … | … |
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| --- | --- | --- | --- | --- |
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
| --- | --- |
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …