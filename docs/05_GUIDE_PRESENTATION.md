# 05 — Comprendre TOUT le projet et préparer la soutenance

## A. Le projet en 30 secondes (à savoir par cœur)
« ExamPlus est une plateforme web Laravel qui centralise tout le cycle d'un examen : l'administrateur gère comptes, groupes et modules ; l'enseignant crée ses questions et ses examens, puis corrige ; l'étudiant passe l'examen dans un temps limité. La correction des questions fermées est automatique, la triche est limitée par des mesures simples (plein écran, détection d'onglet, élimination graduée) sans webcam, et le tout est déployé avec Docker sur deux serveurs séparés : web et base de données. »

## B. Architecture (MVC Laravel)
```
Navigateur ──HTTP──► routes/*.php ──► Middleware (auth, role, locale, session unique)
                                         │
                                         ▼
                                   Controller (app/Http/Controllers/<Rôle>)
                                    │            │
                          Models Eloquent     (le modèle Attempt
                          (app/Models)        contient la correction)
                                    │
                                    ▼
                                  MySQL           ◄── Vues Blade (resources/views) renvoyées au navigateur
```
- **Modèle** : classes Eloquent qui représentent les tables (User, Exam, Question, Attempt…).
- **Vue** : templates Blade + Bootstrap (échappement automatique = protection XSS).
- **Contrôleur** : reçoit la requête, valide, appelle modèles/services, renvoie une vue.
- **Modèle « riche »** : la logique de correction est dans `Attempt` (méthodes `submit`, `autoGrade`…), ce qui évite de dupliquer le code.
- **Middleware** : filtre exécuté avant le contrôleur (qui a le droit ? quelle langue ?).

## C. Base de données (relations clés)
| Table | Rôle | Relations |
|---|---|---|
| `users` | comptes (role = admin/teacher/student) | appartient à un `groupe` (étudiants) ; many-to-many avec `modules` (enseignants, table `module_user`) |
| `groupes` | classes (GI-2A) | a des étudiants et des examens |
| `modules` | matières | a des questions et des examens |
| `questions` / `choices` | banque de questions ; choix avec `is_correct` | question → plusieurs choix |
| `exams` | examen planifié (fenêtre `starts_at`→`ends_at`, durée) | module, groupe, enseignant ; many-to-many avec questions via `exam_question` (**barème = colonne `points` du pivot**) |
| `attempts` | une tentative d'un étudiant (`unique(exam_id,user_id)` = **une seule tentative**) | `deadline_at` = chrono serveur, `status`, `score`, `warnings` |
| `answers` | réponse à une question (`choice_ids` JSON ou `text_answer`) | `points_awarded` |
| `incidents` | journal : started, tab_switch, blur, fullscreen_exit, copy_paste, submitted, fraud_suspected… | appartient à une tentative |

Statuts d'une tentative : `in_progress → submitted → graded` ; ou `→ fraud_suspected → fraud_confirmed` (ou retour à `submitted` si l'enseignant annule).

## D. Scénarios importants expliqués pas à pas

### D1. Connexion et droits
`AuthController@login` valide, `Auth::attempt` compare le mot de passe haché (bcrypt), régénère la session (anti « session fixation »), enregistre `current_session_id`. À chaque requête, `EnsureSingleSession` compare l'id de session avec celui en base : si l'étudiant se reconnecte ailleurs, l'ancienne session est déconnectée. `RoleMiddleware` (`role:admin`) renvoie 403 si le rôle ne correspond pas.

### D2. Démarrer un examen (`Student\ExamController@start`)
Vérifie : même groupe, examen publié, fenêtre horaire ouverte, aucune tentative existante. Crée la tentative avec `deadline_at = min(maintenant + durée, fin de fenêtre)`.

### D3. Chrono fiable (côté serveur)
Le navigateur affiche un compte à rebours calculé à partir de `remaining` (secondes restantes **calculées par le serveur**). Si l'étudiant rafraîchit, le serveur recalcule depuis `deadline_at` → impossible de « gagner du temps ». Triple sécurité : (1) le JavaScript soumet à 0 ; (2) chaque requête (`show`, `saveAnswer`, `result`) vérifie `isExpired()` et soumet ; (3) quand l'enseignant ouvre les résultats, les tentatives abandonnées dont le temps est écoulé sont soumises. *Limite connue : sans commande planifiée, une tentative abandonnée reste « en cours » jusqu'à l'une de ces actions.*

### D4. Sauvegarde automatique
Chaque clic/changement envoie en AJAX `POST /student/attempts/{id}/answer` → `updateOrCreate` sur `(attempt_id, question_id)`. Les choix reçus sont filtrés pour n'accepter que ceux de la question. Coupure réseau = au plus la dernière réponse perdue.

### D5. Protection des bonnes réponses
`show()` charge les choix avec `select('id','question_id','text')` : la colonne `is_correct` **n'est jamais envoyée** au navigateur. Le mélange (`sortBy(crc32(attempt_id-id))`) est pseudo-aléatoire mais **stable** par tentative (même ordre après rafraîchissement).

### D6. Détection de triche (côté navigateur → serveur)
`take.blade.php` écoute `visibilitychange` (onglet masqué), `blur` (fenêtre perd le focus), `fullscreenchange` (sortie du plein écran), `copy/paste/cut` (bloqués + journalisés), `contextmenu` (bloqué). Chaque événement appelle `Student\ExamController@incident` : journalisation dans `incidents`, `warnings++` (anti-doublon de 2 s fait dans le JavaScript). Au **3e avertissement** → `Attempt::suspectFraud()` : statut `fraud_suspected`, note 0, soumission immédiate. L'enseignant voit le journal et **confirme** (0 définitif) ou **annule** (la note réelle est recalculée) : l'élimination n'est donc jamais automatique et irréversible → équité.

### D7. Correction (modèle `Attempt`)
- QCM/vrai-faux : points **seulement si l'ensemble des choix cochés = l'ensemble des bonnes réponses** (tout ou rien).
- Ouverte sans texte : 0 automatique ; sinon l'enseignant saisit les points (plafonnés au barème).
- `recalculate()` : somme des `points_awarded` ; statut `graded` quand tout est noté, sinon `submitted`.
- Les notes ne sont visibles par l'étudiant que si l'enseignant clique « Publier les notes ».

### D8. Confidentialité (où dans le code)
| Règle du cahier des charges | Où |
|---|---|
| Examen non publié visible seulement par son enseignant | `Student\ExamController@index` filtre `is_published` + `groupe_id` ; `Student\ExamController@start` revérifie |
| Étudiant ne voit que ses notes | `ExamController@result` : `abort_unless(user_id === auth()->id())` |
| Enseignant ne voit que ses résultats | `CorrectionController` : `myExam()` (vérifie `teacher_id`) |
| CSRF / XSS / SQL | `@csrf` dans les formulaires + token AJAX ; `{{ }}` Blade échappe ; Eloquent = requêtes préparées |
| Déconnexion inactivité | `SESSION_LIFETIME=30` |

## E. Docker et déploiement (à expliquer)
- **Image `examplus-app`** (docker/php/Dockerfile) : multi-étapes — `composer` installe les dépendances puis image `php:8.3-fpm` + extension `pdo_mysql`.
- **Nginx** reçoit HTTP et transmet les `.php` à PHP-FPM (`fastcgi_pass app:9000`).
- **mysql** sur la 2ᵉ machine, volume `mysql_data` (données persistantes), port 3306 filtré par pare-feu : seul le serveur web peut s'y connecter.
- Pourquoi séparer ? Sécurité (la BD n'est pas exposée), performances (ressources dédiées), maintenance (on redémarre l'appli sans toucher aux données).

## F. Plan de la soutenance (≈ 20 min + questions)
| # | Slide | Qui | Min |
|---|---|---|---|
| 1 | Titre, équipe, encadrant | M1 | 0,5 |
| 2 | Contexte & problématique | M1 | 1,5 |
| 3 | Objectifs et périmètre (ce qu'on fait / ne fait pas) | M1 | 1 |
| 4 | Acteurs, cas d'utilisation (UML) | M2 | 1,5 |
| 5 | Méthode : Scrum, 6 sprints, Jira (burndown, board) | M4 | 2 |
| 6 | Architecture MVC + modèle de données | M1 | 2 |
| 7 | Technologies et justification des choix | M1 | 1 |
| 8 | **Démo Admin** | M1 | 1,5 |
| 9 | **Démo Enseignant** : question → examen → publication | M2 | 2 |
| 10 | **Démo Étudiant** : passation + triche | M3 | 3 |
| 11 | Sécurité & anti-triche (schéma D6) | M3 | 1,5 |
| 12 | **Démo correction + sanction + stats** | M4 | 2 |
| 13 | Déploiement Docker 2 serveurs (schéma + démo `docker ps`) | M1 | 2 |
| 14 | Travail collaboratif GitHub (branches, PR, CI) | M4 | 1 |
| 15 | Limites et perspectives | M2 | 1 |
| 16 | Conclusion + questions | M3 | 0,5 |

## G. Scénario de démo (à répéter 3 fois)
Préparer : 2 navigateurs (ou 1 normal + 1 privé), `php artisan migrate:fresh --seed` juste avant.
1. **Admin** (`admin@examplus.test`) : montrer utilisateurs, créer le groupe/module, affecter `prof` au module, voir la supervision.
2. **Enseignant** (`prof@examplus.test`) : banque de questions → créer un QCM → créer un examen (durée 5 min, fenêtre ouverte) avec barème → publier.
3. **Étudiant** (`etudiant1@examplus.test`, fenêtre privée) : commencer → plein écran → répondre → **changer d'onglet** (avertissement 1/3) → rafraîchir (le chrono ne se réinitialise pas) → soumettre.
4. **Étudiant 2** : provoquer 3 avertissements → élimination automatique.
5. **Enseignant** : résultats → ouvrir la tentative d'Étudiant 1 → noter la question ouverte → *Publier les notes* ; ouvrir Étudiant 2 → *Fraude suspectée* → confirmer ou annuler → statistiques.
6. **Étudiant 1** : voir sa note.
7. **Serveurs** : montrer `docker compose ps` sur les 2 machines + `migrate:status` qui lit la BD distante.
> Plan B : captures d'écran / vidéo de la démo au cas où le réseau tombe.

## H. Questions probables du jury (avec réponses)
1. **Comment empêchez-vous de tricher sans webcam ?** Mesures simples et dissuasives : plein écran, détection de perte de focus, blocage copier-coller, mélange, une tentative, une session, journal, sanction graduée validée par l'enseignant. Nous disons clairement qu'elles réduisent la fraude sans l'éliminer.
2. **Un étudiant peut-il contourner le JavaScript ?** Oui un utilisateur expert peut désactiver le JS ; c'est une limite assumée. Ce qui est garanti côté serveur : chrono, une tentative, accès limité à l'heure et au groupe, bonnes réponses jamais envoyées. Piste : Safe Exam Browser (optionnel Sprint 6).
3. **Que se passe-t-il si Internet coupe ?** Les réponses déjà envoyées sont sauvegardées ; l'étudiant revient (`Reprendre l'examen`) et le chrono continue côté serveur ; à l'échéance, la prochaine requête (ou l'ouverture des résultats par l'enseignant) soumet automatiquement.
4. **Pourquoi le chrono côté serveur ?** Le temps du navigateur est modifiable ; `deadline_at` en base est la seule référence.
5. **Comment sont protégés les mots de passe ?** Hachage bcrypt via le cast `hashed` de Laravel ; jamais stockés en clair.
6. **Comment gérez-vous les rôles ?** Colonne `role` + `RoleMiddleware` sur chaque groupe de routes + vérifications de propriété dans les contrôleurs (ex. `teacher_id`).
7. **Comment fonctionne la correction automatique ?** Voir D7 : comparaison exacte de l'ensemble des choix cochés avec l'ensemble des bonnes réponses.
8. **Pourquoi Laravel ?** Framework MVC structuré, Eloquent, validation, CSRF/XSS intégrés, migrations, bonne documentation, écosystème PHP répandu.
9. **Pourquoi MySQL ?** Relationnel adapté aux liens forts (examens↔questions↔tentatives), intégrité par clés étrangères et contraintes d'unicité.
10. **Pourquoi Docker ?** Environnement identique pour les 4 membres et sur les serveurs, déploiement reproductible, isolation web/BD.
11. **Pourquoi deux serveurs ?** Sécurité, performance et maintenance (voir E).
12. **Combien d'utilisateurs simultanés ?** Objectif ≈ 100 (une promotion) ; sauvegarde par question (requêtes légères) ; test de charge possible avec `ab`. Évolution : cache Redis, plusieurs conteneurs PHP.
13. **Comment avez-vous travaillé en équipe ?** Scrum (6 sprints d'1 semaine, Scrum Master tournant, encadrant = Product Owner) ; Jira ; GitHub avec branches par ticket + Pull Request relue + CI.
14. **Pourquoi pas Laravel Breeze (cahier des charges) ?** Nous avons écrit une authentification minimale (2 méthodes) pour maîtriser chaque ligne ; elle couvre les mêmes besoins (hachage, throttling, régénération de session). Breeze reste ajoutable. *(Soyez honnêtes si le prof demande.)*
15. **Comment testez-vous ?** PHPUnit (accès par rôle, correction automatique), tests manuels de triche, test de charge, CI GitHub Actions.
16. **Comment gérez-vous l'arabe ?** `lang/ar.json` + `dir="rtl"` et Bootstrap RTL quand la langue est `ar`.
17. **Que se passe-t-il si 2 onglets/2 appareils ?** `EnsureSingleSession` : la dernière connexion déconnecte l'ancienne.
18. **Quelles évolutions ?** Webcam/IA (hors périmètre), appli mobile, import CSV d'étudiants, export PDF des notes, questions avec images, Redis, intégration LMS (Moodle).
19. **Quelle est la différence entre besoins fonctionnels et non fonctionnels ?** Fonctionnels = ce que le système fait (créer un examen). Non fonctionnels = comment il le fait (sécurité, performance, ergonomie).
20. **Qu'est-ce qu'une migration ?** Un fichier PHP versionné qui décrit la structure de la BD ; `php artisan migrate` l'applique sur n'importe quelle machine.

## I. Checklist « je comprends mon bloc » (chacune en 15 min)
- Je sais ouvrir mon contrôleur et expliquer chaque méthode.
- Je sais dire quelles tables mon code lit/écrit.
- Je sais refaire ma démo sans regarder.
- Je sais répondre à 3 questions de la liste H concernant mon bloc.
- Je connais **une limite** de mon bloc et comment l'améliorer.

## J. Idées d'amélioration si vous avez du temps (valorisées)
Export CSV des notes, import CSV d'étudiants, page « incidents » filtrable, indicateur « étudiants en ligne » pendant l'examen, vérification Safe Exam Browser (en-tête User-Agent), tests supplémentaires sur la fraude.
