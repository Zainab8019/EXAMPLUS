# ExamPlus — Plateforme de gestion des examens en ligne

Version simplifiée pour débutantes en Laravel. Projet académique 2026/2027 — Laravel 13 · MySQL 8 · Bootstrap 5 · Docker
Équipe : Khalil Fatima Ezzahra · Baali Fatima Ezzahra · Zahid Zainab · Halmaouy Aziza — Encadrant : Abdelouafi Ikdid

## Fonctionnalités
- 3 rôles (Admin, Enseignant, Étudiant) avec middleware de rôles, une seule session active par compte
- Admin : comptes, groupes, modules, affectation enseignants→modules, supervision des examens
- Enseignant : banque de questions (QCM, vrai/faux, ouvertes), examens (date, durée, barème), publication, correction manuelle, statistiques, décision sur les fraudes
- Étudiant : examens de son groupe, chrono côté serveur, sauvegarde automatique, une seule tentative, résultat
- Anti-triche : mélange questions/choix, plein écran, détection changement d'onglet/fenêtre, blocage copier-coller/clic droit, 3 avertissements → note 0 + statut « fraude suspectée » à confirmer par l'enseignant, journal des incidents
- Interface FR / EN / AR (RTL) — les clés de traduction sont les textes français (`lang/en.json`, `lang/ar.json`)

## Démarrage rapide (sans Docker) — PHP 8.3 minimum (exigé par Laravel 13), Composer, MySQL
```bash
composer install
cp .env.example .env          # adapter DB_* si besoin
php artisan key:generate
php artisan migrate --seed
php artisan serve             # http://localhost:8000
```

## Démarrage rapide (Docker, tout sur un PC)
```bash
cp .env.example .env
docker compose -f docker-compose.local.yml up -d --build
docker compose -f docker-compose.local.yml exec app php artisan key:generate
docker compose -f docker-compose.local.yml exec app php artisan migrate --seed
# http://localhost:8080
```

## Comptes de démonstration (mot de passe : `Password@123`)
| Rôle | E-mail |
|---|---|
| Admin | admin@examplus.test |
| Enseignant | prof@examplus.test |
| Étudiants | etudiant1@examplus.test, etudiant2@…, etudiant3@… |

## Tests
`php artisan test`

## Documentation (dossier `docs/`)
0. `00_COMPRENDRE_LE_PROJET.md` — **à lire en premier** : Laravel expliqué avec notre code
1. `01_REPARTITION_EQUIPE.md` — qui fait quoi (fichiers par membre)
2. `02_GUIDE_SCRUM_JIRA.md` — Scrum sur Jira pour les 4 membres + `jira_backlog.csv` à importer
3. `03_GUIDE_GITHUB.md` — branches, commits, Pull Requests
4. `04_DEPLOIEMENT_DOCKER.md` — 2 machines physiques : serveur web + serveur base de données
5. `05_GUIDE_PRESENTATION.md` — comprendre tout le projet, plan de soutenance, questions du jury
6. `06_MIGRATION_LARAVEL_13.md` — Laravel 13 : prérequis PHP 8.3 et différences avec Laravel 12
