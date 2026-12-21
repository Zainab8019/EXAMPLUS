# 01 — Répartition du travail (4 membres)

Le code est rangé **par rôle** : chaque membre possède des dossiers précis → presque aucun conflit Git. Échangez les blocs si vous voulez, mais gardez **un propriétaire par bloc**.

| | Membre | Bloc | Sprints |
|---|---|---|---|
| M1 | Khalil Fatima Ezzahra | **Socle, authentification, administration, Docker/déploiement** | S1, S2, S6 |
| M2 | Baali Fatima Ezzahra | **Enseignant : banque de questions + création des examens** | S3 |
| M3 | Zahid Zainab | **Étudiant : passation, chrono, sauvegarde auto, détection de triche** | S4 |
| M4 | Halmaouy Aziza | **Correction, résultats, statistiques, sanctions, tests, rapport** | S5, S6 |

## Fichiers par membre

### M1 — Socle, Auth, Admin, DevOps
- `database/migrations/*`, `app/Models/*` (**à merger en premier**)
- `app/Http/Controllers/AuthController.php`, `app/Http/Middleware/*`, `bootstrap/app.php`
- `routes/web.php`, `routes/admin.php`
- `app/Http/Controllers/Admin/*`, `resources/views/admin/*`, `layouts/*`, `auth/*`
- `lang/*.json`, `database/seeders/*`
- `docker/*`, `docker-compose.*.yml`, `.env.*.example`

### M2 — Enseignant : questions et examens
- `routes/teacher.php` (lignes questions et exams)
- `app/Http/Controllers/Teacher/QuestionController.php`, `ExamController.php`
- `resources/views/teacher/questions/*`, `teacher/exams/index.blade.php`, `teacher/exams/form.blade.php`

### M3 — Étudiant : passation et anti-triche
- `routes/student.php`
- `app/Http/Controllers/Student/ExamController.php`
- `resources/views/student/exams/*` (surtout `take.blade.php`, avec le JavaScript)

### M4 — Correction, résultats, sanctions, qualité
- `app/Models/Attempt.php` (méthodes `submit`, `autoGrade`, `recalculate`, `suspectFraud`, `decideSanction`) — *fichier partagé avec M1 (modèles) : prévenez-vous avant de le modifier*
- `app/Http/Controllers/Teacher/CorrectionController.php`
- `resources/views/teacher/grading/*`, `teacher/exams/results.blade.php`, `partials/status.blade.php`
- `tests/*`, `.github/workflows/ci.yml`, rapport de projet

## Points de contact
- **M1 → tous** : migration + modèles + layout mergés dans `develop` avant les autres (fin Sprint 1).
- **M3 ↔ M4** : le contrôleur étudiant appelle `$attempt->submit()` et `$attempt->suspectFraud()` écrits par M4.
- **M2 → M3** : M3 a besoin d'examens publiés (le seeder en fournit un).
- Modifier un fichier d'un autre membre : le dire sur le groupe + Pull Request relue par le propriétaire.

## Chacune doit aussi
Tenir ses tickets Jira à jour, lire `00_COMPRENDRE_LE_PROJET.md`, présenter son bloc à la soutenance (doc 05) et connaître **un peu** les trois autres blocs.
