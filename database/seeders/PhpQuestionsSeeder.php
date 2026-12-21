<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Choice;
use App\Models\Module;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PhpQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::findOrFail(1);
        $teacher = User::findOrFail(3);

        if ($module->name !== 'Php' || !$teacher->isTeacher()) {
            throw new \RuntimeException('Module ou professeur incorrect.');
        }

        $t = fn($fr, $ar, $en) => [
            'fr' => $fr,
            'ar' => $ar,
            'en' => $en,
        ];

        $questions = [

            // QCM 1
            [
                'id' => 1,
                'topic' => 'Introduction',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Que signifie l’acronyme PHP ?', 'ماذا يعني اختصار PHP؟', 'What does the acronym PHP stand for?'),
                'options' => [
                    ['PHP: Hypertext Preprocessor', true],
                    ['Private Hypertext Processor', false],
                    ['Programmed Home Page', false],
                    ['Preformatted HTML Pages', false],
                ],
            ],

            // QCM 2
            [
                'id' => 2,
                'topic' => 'Syntaxe',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle est la balise d’ouverture standard d’un script PHP ?', 'ما هي وسم الفتح القياسي لسكربت PHP؟', 'What is the standard opening tag of a PHP script?'),
                'options' => [
                    ['<php>', false],
                    ['<%php', false],
                    ['<?php', true],
                    ['<script php>', false],
                ],
            ],

            // QCM 3
            [
                'id' => 3,
                'topic' => 'Variables',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quel symbole précède le nom d’une variable en PHP ?', 'ما الرمز الذي يسبق اسم المتغير في PHP؟', 'Which symbol precedes a variable name in PHP?'),
                'options' => [
                    ['@', false], ['$', true], ['#', false], ['&', false],
                ],
            ],

            // QCM 4
            [
                'id' => 4,
                'topic' => 'Syntaxe',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle instruction PHP permet d’afficher du texte dans la page ?', 'ما التعليمة في PHP التي تتيح عرض نص في الصفحة؟', 'Which PHP statement outputs text to the page?'),
                'options' => [
                    ['console.log', false],
                    ['System.out.println', false],
                    ['cout', false],
                    ['echo', true],
                ],
            ],

            // QCM 5
            [
                'id' => 5,
                'topic' => 'Opérateurs',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quel opérateur permet de concaténer deux chaînes en PHP ?', 'ما العامل الذي يُستخدم لدمج سلسلتين نصيتين في PHP؟', 'Which operator concatenates two strings in PHP?'),
                'options' => [
                    ['+', false], ['.', true], ['&', false], ['::', false],
                ],
            ],

            // QCM 6
            [
                'id' => 6,
                'topic' => 'Tableaux',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle fonction retourne le nombre d’éléments d’un tableau ?', 'ما الدالة التي تعيد عدد عناصر مصفوفة؟', 'Which function returns the number of elements in an array?'),
                'options' => [
                    ['count()', true], ['length()', false], ['size()', false], ['len()', false],
                ],
            ],

            // QCM 7
            [
                'id' => 7,
                'topic' => 'Formulaires',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle superglobale contient les données envoyées par un formulaire en méthode POST ?', 'ما المتغير العام (Superglobal) الذي يحتوي على بيانات نموذج مُرسَل بالطريقة POST؟', 'Which superglobal holds the data submitted by a form using the POST method?'),
                'options' => [
                    ['$_GET', false], ['$_SERVER', false], ['$_POST', true], ['$_COOKIE', false],
                ],
            ],

            // QCM 8
            [
                'id' => 8,
                'topic' => 'Sessions',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle fonction démarre ou reprend une session ?', 'ما الدالة التي تبدأ جلسة أو تستأنفها؟', 'Which function starts or resumes a session?'),
                'options' => [
                    ['new_session()', false],
                    ['session_open()', false],
                    ['start_session()', false],
                    ['session_start()', true],
                ],
            ],

            // QCM 9
            [
                'id' => 9,
                'topic' => 'Inclusion de fichiers',
                'difficulty' => 'medium',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle instruction inclut un fichier et arrête le script avec une erreur fatale si le fichier est introuvable ?', 'ما التعليمة التي تضمّن ملفاً وتوقف السكربت بخطأ قاتل إذا لم يُعثر على الملف؟', 'Which statement includes a file and stops the script with a fatal error if the file cannot be found?'),
                'options' => [
                    ['include', false], ['require', true], ['import', false], ['use', false],
                ],
            ],

            // QCM 10
            [
                'id' => 10,
                'topic' => 'Opérateurs',
                'difficulty' => 'medium',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quel opérateur compare à la fois la valeur et le type de deux variables ?', 'ما العامل الذي يقارن قيمة ونوع متغيرين معاً؟', 'Which operator compares both the value and the type of two variables?'),
                'options' => [
                    ['===', true], ['==', false], ['=', false], ['!=', false],
                ],
            ],

            // QCM 11
            [
                'id' => 11,
                'topic' => 'Base de données',
                'difficulty' => 'medium',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Lequel de ces choix est une manière moderne de se connecter à une base de données MySQL en PHP ?', 'أي من الخيارات التالية طريقة حديثة للاتصال بقاعدة بيانات MySQL في PHP؟', 'Which of these is a modern way to connect to a MySQL database in PHP?'),
                'options' => [
                    ['mysql_connect()', false],
                    ['mysql_query()', false],
                    ['PDO', true],
                    ['mysql_pconnect()', false],
                ],
            ],

            // QCM 12
            [
                'id' => 12,
                'topic' => 'Sécurité',
                'difficulty' => 'medium',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle technique protège efficacement contre les injections SQL ?', 'ما التقنية التي تحمي بفعالية من حقن SQL؟', 'Which technique effectively protects against SQL injection?'),
                'options' => [
                    ['trim()', false],
                    ['Les requêtes préparées', true],
                    ['strlen()', false],
                    ['count()', false],
                ],
            ],

            // QCM 13
            [
                'id' => 13,
                'topic' => 'Sécurité',
                'difficulty' => 'medium',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle fonction est recommandée pour stocker un mot de passe de façon sécurisée ?', 'ما الدالة الموصى بها لتخزين كلمة المرور بشكل آمن؟', 'Which function is recommended to store a password securely?'),
                'options' => [
                    ['md5()', false],
                    ['base64_encode()', false],
                    ['strrev()', false],
                    ['password_hash()', true],
                ],
            ],

            // QCM 14
            [
                'id' => 14,
                'topic' => 'Structures de contrôle',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle boucle est conçue pour parcourir facilement les éléments d’un tableau ?', 'ما الحلقة المصممة لتمرير عناصر مصفوفة بسهولة؟', 'Which loop is designed to easily iterate over the elements of an array?'),
                'options' => [
                    ['foreach', true], ['for each', false], ['loop', false], ['iterate', false],
                ],
            ],

            // QCM 15
            [
                'id' => 15,
                'topic' => 'Tableaux',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle syntaxe déclare correctement un tableau associatif ?', 'ما الصيغة الصحيحة لتعريف مصفوفة ترابطية؟', 'Which syntax correctly declares an associative array?'),
                'options' => [
                    ["{nom: 'Amine'}", false],
                    ["('nom', 'Amine')", false],
                    ["['nom' => 'Amine']", true],
                    ['<nom>Amine</nom>', false],
                ],
            ],

            // QCM 16
            [
                'id' => 16,
                'topic' => 'Types de données',
                'difficulty' => 'medium',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Que retourne l’expression var_dump(10 === "10"); ?', 'ماذا يُرجع التعبير var_dump(10 === "10"); ؟', 'What does var_dump(10 === "10"); output?'),
                'options' => [
                    ['bool(true)', false],
                    ['bool(false)', true],
                    ['int(10)', false],
                    ['string(2) "10"', false],
                ],
            ],

            // QCM 17
            [
                'id' => 17,
                'topic' => 'Programmation orientée objet',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quel mot-clé permet de déclarer une classe en PHP ?', 'ما الكلمة المفتاحية التي تُستخدم لتعريف صنف (Class) في PHP؟', 'Which keyword declares a class in PHP?'),
                'options' => [
                    ['object', false], ['struct', false], ['new', false], ['class', true],
                ],
            ],

            // QCM 18
            [
                'id' => 18,
                'topic' => 'Programmation orientée objet',
                'difficulty' => 'medium',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quel est le nom de la méthode constructeur d’une classe PHP ?', 'ما اسم دالة البناء (Constructor) في صنف PHP؟', 'What is the name of a PHP class constructor method?'),
                'options' => [
                    ['__construct()', true], ['__init__()', false], ['constructor()', false], ['__new()', false],
                ],
            ],

            // QCM 19
            [
                'id' => 19,
                'topic' => 'HTTP',
                'difficulty' => 'medium',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Comment rediriger l’utilisateur vers une autre page en PHP ?', 'كيف يمكن إعادة توجيه المستخدم إلى صفحة أخرى في PHP؟', 'How do you redirect the user to another page in PHP?'),
                'options' => [
                    ["redirect('page.php')", false],
                    ["location.href = 'page.php'", false],
                    ["header('Location: page.php')", true],
                    ["goto_page('page.php')", false],
                ],
            ],

            // QCM 20
            [
                'id' => 20,
                'topic' => 'Variables',
                'difficulty' => 'easy',
                'type' => 'qcm',
                'points' => 0.5,
                'text' => $t('Quelle fonction vérifie qu’une variable est définie et différente de null ?', 'ما الدالة التي تتحقق من أن المتغير معرَّف وقيمته ليست null؟', 'Which function checks that a variable is set and not null?'),
                'options' => [
                    ['defined()', false], ['isset()', true], ['exists()', false], ['is_set_var()', false],
                ],
            ],

            // VRAI / FAUX 21
            [
                'id' => 21,
                'topic' => 'Introduction',
                'difficulty' => 'easy',
                'type' => 'true_false',
                'points' => 0.5,
                'text' => $t('PHP est un langage exécuté côté serveur.', 'PHP لغة تُنفَّذ من جهة الخادم.', 'PHP is a server-side language.'),
                'correct' => true,
                'explanation' => $t('Le code PHP est interprété par le serveur ; le navigateur ne reçoit que le résultat (HTML).', 'يفسَّر كود PHP على الخادم ولا يتلقى المتصفح سوى النتيجة (HTML).', 'PHP code is interpreted by the server; the browser only receives the output (HTML).'),
            ],

            // VRAI / FAUX 22
            [
                'id' => 22,
                'topic' => 'Variables',
                'difficulty' => 'medium',
                'type' => 'true_false',
                'points' => 0.5,
                'text' => $t('Les noms de variables PHP ne sont pas sensibles à la casse ($a et $A sont identiques).', 'أسماء المتغيرات في PHP غير حساسة لحالة الأحرف ($a و $A متطابقان).', 'PHP variable names are case-insensitive ($a and $A are the same).'),
                'correct' => false,
                'explanation' => $t('Les noms de variables sont sensibles à la casse : $a et $A sont deux variables différentes.', 'أسماء المتغيرات حساسة لحالة الأحرف: $a و $A متغيران مختلفان.', 'Variable names are case-sensitive: $a and $A are two different variables.'),
            ],

            // VRAI / FAUX 23
            [
                'id' => 23,
                'topic' => 'Sessions',
                'difficulty' => 'easy',
                'type' => 'true_false',
                'points' => 0.5,
                'text' => $t('$_SESSION permet de conserver des données d’un utilisateur entre plusieurs pages.', 'يتيح $_SESSION الاحتفاظ ببيانات المستخدم بين عدة صفحات.', '$_SESSION lets you keep a user’s data across several pages.'),
                'correct' => true,
                'explanation' => $t('Les données de session sont stockées côté serveur et associées à l’utilisateur via un identifiant de session.', 'تُخزَّن بيانات الجلسة على الخادم وتُربط بالمستخدم عبر معرّف الجلسة.', 'Session data is stored on the server and linked to the user through a session ID.'),
            ],

            // VRAI / FAUX 24
            [
                'id' => 24,
                'topic' => 'Sécurité',
                'difficulty' => 'easy',
                'type' => 'true_false',
                'points' => 0.5,
                'text' => $t('La méthode GET est recommandée pour envoyer un mot de passe.', 'الطريقة GET موصى بها لإرسال كلمة المرور.', 'The GET method is recommended for sending a password.'),
                'correct' => false,
                'explanation' => $t('GET place les données dans l’URL (visibles, historique, logs). On utilise POST pour les données sensibles, idéalement en HTTPS.', 'تضع GET البيانات في الرابط (ظاهرة وتُحفظ في السجل). تُستخدم POST للبيانات الحساسة ويفضل مع HTTPS.', 'GET puts data in the URL (visible, stored in history and logs). Use POST for sensitive data, ideally over HTTPS.'),
            ],

            // VRAI / FAUX 25
            [
                'id' => 25,
                'topic' => 'Inclusion de fichiers',
                'difficulty' => 'medium',
                'type' => 'true_false',
                'points' => 0.5,
                'text' => $t('Avec include, un fichier introuvable provoque une erreur fatale qui arrête le script.', 'مع include، يؤدي ملف غير موجود إلى خطأ قاتل يوقف السكربت.', 'With include, a missing file causes a fatal error that stops the script.'),
                'correct' => false,
                'explanation' => $t('include génère seulement un avertissement (warning) et le script continue ; c’est require qui provoque une erreur fatale.', 'تُصدر include تحذيراً فقط ويستمر السكربت؛ أما require فتسبب خطأً قاتلاً.', 'include only raises a warning and the script continues; require is the one that triggers a fatal error.'),
            ],

            // VRAI / FAUX 26
            [
                'id' => 26,
                'topic' => 'Variables',
                'difficulty' => 'easy',
                'type' => 'true_false',
                'points' => 0.5,
                'text' => $t('Une constante peut être définie avec define() ou avec le mot-clé const.', 'يمكن تعريف ثابت باستخدام define() أو الكلمة المفتاحية const.', 'A constant can be defined with define() or with the const keyword.'),
                'correct' => true,
                'explanation' => $t('Les deux syntaxes existent ; const est évalué à la compilation et utilisable dans les classes.', 'الصيغتان موجودتان؛ const تُقيَّم عند التصريف وتُستخدم داخل الأصناف.', 'Both syntaxes exist; const is resolved at compile time and can be used inside classes.'),
            ],

            // VRAI / FAUX 27
            [
                'id' => 27,
                'topic' => 'Opérateurs',
                'difficulty' => 'medium',
                'type' => 'true_false',
                'points' => 0.5,
                'text' => $t('L’opérateur == compare la valeur et le type des deux opérandes.', 'العامل == يقارن القيمة والنوع للمعاملين.', 'The == operator compares both the value and the type of the operands.'),
                'correct' => false,
                'explanation' => $t('== compare uniquement les valeurs (après conversion de type) ; === compare valeur et type.', 'يقارن == القيم فقط (بعد تحويل النوع)؛ أما === فيقارن القيمة والنوع.', '== compares values only (after type juggling); === compares value and type.'),
            ],

            // QUESTIONS OUVERTES 28
            [
                'id' => 28,
                'topic' => 'Formulaires',
                'difficulty' => 'medium',
                'type' => 'open',
                'points' => 2,
                'text' => $t('Quelle est la différence entre les méthodes GET et POST ? Donnez un cas d’usage pour chacune.', 'ما الفرق بين الطريقتين GET و POST؟ اذكر حالة استخدام لكل منهما.', 'What is the difference between the GET and POST methods? Give one use case for each.'),
                'model_answer' => $t('GET : les données sont envoyées dans l’URL (visibles, taille limitée, mises en favoris possibles) → recherche, filtres, pagination. POST : les données sont dans le corps de la requête (non visibles dans l’URL, taille plus grande, envoi de fichiers) → connexion, inscription, formulaires sensibles.', 'GET: تُرسَل البيانات في الرابط (ظاهرة، حجم محدود، يمكن حفظها في المفضلة) ← البحث والتصفية والترقيم. POST: تُرسَل البيانات في جسم الطلب (غير ظاهرة في الرابط، حجم أكبر، رفع الملفات) ← تسجيل الدخول والتسجيل والنماذج الحساسة.', 'GET: data is sent in the URL (visible, size-limited, bookmarkable) → search, filters, pagination. POST: data is sent in the request body (not visible in the URL, larger size, file uploads) → login, registration, sensitive forms.'),
            ],

            // QUESTIONS OUVERTES 29
            [
                'id' => 29,
                'topic' => 'Sécurité / PDO',
                'difficulty' => 'hard',
                'type' => 'open',
                'points' => 2.5,
                'text' => $t('Expliquez ce qu’est une requête préparée avec PDO et pourquoi elle protège contre les injections SQL. Donnez un exemple de code.', 'اشرح ما هو الاستعلام المُعدّ مسبقاً باستخدام PDO ولماذا يحمي من حقن SQL. قدّم مثالاً برمجياً.', 'Explain what a PDO prepared statement is and why it protects against SQL injection. Provide a code example.'),
                'model_answer' => $t('La requête SQL est envoyée avec des marqueurs (? ou :nom) puis exécutée avec les valeurs séparément : les données sont traitées comme des valeurs, jamais comme du code SQL. Exemple : $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email"); $stmt->execute([\'email\' => $email]);', 'يُرسَل استعلام SQL مع عناصر نائبة (? أو :name) ثم يُنفَّذ مع القيم بشكل منفصل، فتُعامَل البيانات كقيم وليس ككود SQL. مثال: $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email"); $stmt->execute([\'email\' => $email]);', 'The SQL query is sent with placeholders (? or :name) and executed with the values separately, so input is treated as data, never as SQL code. Example: $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email"); $stmt->execute([\'email\' => $email]);'),
            ],

            // QUESTIONS OUVERTES 30
            [
                'id' => 30,
                'topic' => 'Sessions & cookies',
                'difficulty' => 'medium',
                'type' => 'open',
                'points' => 2,
                'text' => $t('Quelle est la différence entre un cookie et une session en PHP ? Lequel utiliser pour des données sensibles et pourquoi ?', 'ما الفرق بين ملف تعريف الارتباط (Cookie) والجلسة (Session) في PHP؟ وأيهما يُستخدم للبيانات الحساسة ولماذا؟', 'What is the difference between a cookie and a session in PHP? Which should be used for sensitive data and why?'),
                'model_answer' => $t('Un cookie est stocké côté client (navigateur), modifiable par l’utilisateur et de taille limitée. Une session est stockée côté serveur et identifiée par un ID (PHPSESSID) transmis souvent via un cookie ; on l’utilise via session_start() et $_SESSION. Pour les données sensibles, on utilise la session car elles ne quittent pas le serveur.', 'الكوكي يُخزَّن عند العميل (المتصفح) ويمكن للمستخدم تعديله وحجمه محدود. أما الجلسة فتُخزَّن على الخادم ويُعرَّف بها عبر معرّف (PHPSESSID) يُرسَل غالباً في كوكي، وتُستخدم عبر session_start() و $_SESSION. تُستخدم الجلسة للبيانات الحساسة لأنها تبقى على الخادم.', 'A cookie is stored on the client (browser), can be modified by the user and is size-limited. A session is stored on the server and identified by an ID (PHPSESSID), usually sent via a cookie; it is used with session_start() and $_SESSION. Sessions should be used for sensitive data because the data stays on the server.'),
            ],
        ];

        DB::transaction(function () use ($questions, $module, $teacher) {
            foreach ($questions as $item) {
                $question = Question::updateOrCreate(
                    ['source_key' => 'php-' . $item['id']],
                    [
                        'module_id' => $module->id,
                        'teacher_id' => $teacher->id,
                        'type' => $item['type'],
                        'text' => $item['text']['fr'],
                        'text_translations' => $item['text'],
                        'points' => $item['points'],
                        'topic' => $item['topic'],
                        'difficulty' => $item['difficulty'],
                        'explanation_translations' => $item['explanation'] ?? null,
                        'model_answer_translations' => $item['model_answer'] ?? null,
                    ]
                );

                $question->choices()->delete();

                if ($item['type'] === 'qcm') {
                    foreach ($item['options'] as $option) {
                        Choice::create([
                            'question_id' => $question->id,
                            'text' => $option[0],
                            'text_translations' => [
                                'fr' => $option[0],
                                'ar' => $option[0],
                                'en' => $option[0],
                            ],
                            'is_correct' => $option[1],
                        ]);
                    }
                }

                if ($item['type'] === 'true_false') {
                    foreach ([
                        ['Vrai', 'صحيح', 'True', true],
                        ['Faux', 'خطأ', 'False', false],
                    ] as $answer) {
                        Choice::create([
                            'question_id' => $question->id,
                            'text' => $answer[0],
                            'text_translations' => [
                                'fr' => $answer[0],
                                'ar' => $answer[1],
                                'en' => $answer[2],
                            ],
                            'is_correct' => $answer[3] === $item['correct'],
                        ]);
                    }
                }
            }
        });

        $this->command->info('30 questions PHP importées avec succès.');
    }
}
