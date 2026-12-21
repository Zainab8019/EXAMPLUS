# 00 — Comprendre le projet quand on débute avec Laravel

Lisez ce document **en premier** (30 minutes). Il explique Laravel avec des exemples pris dans notre projet.

## 1. Le trajet d'un clic (la seule chose à bien comprendre)
Exemple : l'enseignant clique sur **« Publier »** un examen.
```
Navigateur ── POST /teacher/exams/5/publish ──►
   routes/teacher.php      "cette adresse appelle ExamController@togglePublish"
        │  (middleware : est-il connecté ? a-t-il le rôle teacher ?)
        ▼
   app/Http/Controllers/Teacher/ExamController.php   méthode togglePublish()
        │  lit / modifie l'examen via le modèle Exam
        ▼
   app/Models/Exam.php  ◄──►  table "exams" dans MySQL
        │
        ▼
   redirige vers la page, qui est construite par une VUE (resources/views/teacher/exams/index.blade.php)
```
**Route → Contrôleur → Modèle (base de données) → Vue.** Tout le projet fonctionne comme ça.

## 2. Les dossiers à connaître
| Dossier | À quoi ça sert | Exemple chez nous |
|---|---|---|
| `routes/` | Liste des adresses (URL) et qui les gère | `admin.php`, `teacher.php`, `student.php` |
| `app/Http/Controllers/` | Le « cerveau » de chaque page | `Student/ExamController.php` |
| `app/Http/Middleware/` | Filtres avant le contrôleur | `RoleMiddleware.php` (contrôle le rôle) |
| `app/Models/` | Une classe = une table | `Exam.php`, `Attempt.php` |
| `resources/views/` | Les pages HTML (Blade) | `student/exams/take.blade.php` |
| `database/migrations/` | Création des tables | `2026_01_01_000001_create_exam_platform_tables.php` |
| `database/seeders/` | Données de démonstration | `DatabaseSeeder.php` |
| `lang/` | Traductions anglais / arabe | `en.json`, `ar.json` |
| `docker/` + `docker-compose.*.yml` | Déploiement | voir doc 04 |

## 3. Les 9 notions Laravel utilisées
1. **Route** : `Route::get('/student', [ExamController::class, 'index'])` = « quand on ouvre /student, exécuter la méthode `index` ».
2. **Middleware** : `->middleware('role:admin')` = « bloquer ceux qui ne sont pas admin ». Code : `RoleMiddleware.php` (10 lignes utiles).
3. **Contrôleur** : une classe dont chaque méthode correspond à une page ou une action (`store`, `update`, `destroy`…).
4. **Modèle Eloquent** : `Exam::where('is_published', true)->get()` lit la table `exams` sans écrire de SQL.
5. **Relations** : `$exam->questions` donne les questions d'un examen (`belongsToMany`), `$attempt->student` donne l'étudiant (`belongsTo`).
6. **Migration** : fichier PHP qui crée les tables. `php artisan migrate` les applique ; `migrate:fresh --seed` recommence à zéro avec les données de démo.
7. **Vue Blade** : HTML avec `{{ $variable }}` (affiche en échappant, protège du XSS), `@foreach`, `@if`, `@csrf` (jeton de sécurité des formulaires).
8. **Validation** : `$request->validate([...])` refuse les données incorrectes et renvoie les messages d'erreur.
9. **Session / authentification** : `auth()->user()` = l'utilisateur connecté ; `Auth::attempt()` vérifie e-mail + mot de passe haché.

## 4. Ordre de lecture du code (≈ 1 h 30)
1. `routes/web.php`, `routes/student.php` (les adresses)
2. `app/Models/User.php`, `Exam.php`, `Attempt.php` (les données)
3. `database/migrations/2026_01_01_000001_create_exam_platform_tables.php` (les tables)
4. `app/Http/Middleware/RoleMiddleware.php`
5. `app/Http/Controllers/AuthController.php`
6. `app/Http/Controllers/Teacher/QuestionController.php` (un CRUD complet)
7. `app/Http/Controllers/Teacher/ExamController.php`
8. `app/Http/Controllers/Student/ExamController.php` (le plus important)
9. `app/Models/Attempt.php` (la correction)
10. `resources/views/student/exams/take.blade.php` (le JavaScript de l'examen)
11. `app/Http/Controllers/Teacher/CorrectionController.php`

## 5. Ajouter un champ : la recette (à savoir refaire à la soutenance)
Exemple : ajouter « salle » à un examen.
1. Migration : `$t->string('salle')->nullable();` dans la table `exams`, puis `php artisan migrate:fresh --seed`.
2. Modèle `Exam` : ajouter `'salle'` dans `$fillable`.
3. Formulaire (`teacher/exams/form.blade.php`) : ajouter l'`<input name="salle">`.
4. Contrôleur : ajouter `'salle'` dans `validated()` (et dans le `only(...)`).
5. Vue d'affichage : `{{ $exam->salle }}`.

## 6. Ce qui a été simplifié dans cette version
- La correction est dans le **modèle** `Attempt` (pas de classe « service »).
- Le côté étudiant est dans **un seul contrôleur**.
- Pas de commande planifiée ni de conteneur « scheduler » : le temps est vérifié à chaque requête (page, sauvegarde, résultat) ; les tentatives abandonnées sont soumises quand l'enseignant ouvre les résultats.
- Une seule migration pour les tables d'examens ; les colonnes de `users` sont dans la migration d'origine.
- Authentification écrite à la main (2 méthodes) au lieu d'un kit comme Breeze.
- Anti-doublon des avertissements fait dans le JavaScript (une ligne).

## 7. Exercices pour vérifier que vous avez compris
1. Passer le nombre d'avertissements de 3 à 2 (`MAX_AVERTISSEMENTS`).
2. Faire qu'un QCM donne la moitié des points si au moins une bonne réponse est cochée (méthode `autoGrade`).
3. Ajouter la colonne « salle » (recette §5).
4. Changer la durée de session inactive (`SESSION_LIFETIME` dans `.env`).
5. Expliquer pourquoi `is_correct` n'est jamais envoyé au navigateur (`with('choices:id,question_id,text')`).
