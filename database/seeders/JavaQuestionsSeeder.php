<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Choice;
use App\Models\Module;
use App\Models\User;

class JavaQuestionsSeeder extends Seeder
{
    private function t(string $fr, string $ar, string $en): array
    {
        return [
            'fr' => $fr,
            'ar' => $ar,
            'en' => $en,
        ];
    }

    public function run(): void
    {
        $module = Module::findOrFail(2);
        $teacher = User::findOrFail(5);

        if ($module->name !== 'Java' || !$teacher->isTeacher()) {
            throw new \RuntimeException('Module Java ou professeur introuvable.');
        }

        $questions = [

            // =========================
            // 20 QCM
            // =========================

            [
                'id' => 1,
                'type' => 'qcm',
                'topic' => 'Bases Java',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel mot-clé permet de déclarer une classe en Java ?',
                    'ما الكلمة المفتاحية المستخدمة لتعريف صنف في Java؟',
                    'Which keyword is used to declare a class in Java?'
                ),
                'options' => [
                    [$this->t('class', 'class', 'class'), true],
                    [$this->t('define', 'define', 'define'), false],
                    [$this->t('struct', 'struct', 'struct'), false],
                    [$this->t('object', 'object', 'object'), false],
                ],
            ],

            [
                'id' => 2,
                'type' => 'qcm',
                'topic' => 'Bases Java',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel est le point d’entrée principal d’un programme Java classique ?',
                    'ما نقطة الدخول الرئيسية في برنامج Java تقليدي؟',
                    'What is the main entry point of a traditional Java program?'
                ),
                'options' => [
                    [$this->t('start()', 'start()', 'start()'), false],
                    [$this->t('main()', 'main()', 'main()'), true],
                    [$this->t('run()', 'run()', 'run()'), false],
                    [$this->t('init()', 'init()', 'init()'), false],
                ],
            ],

            [
                'id' => 3,
                'type' => 'qcm',
                'topic' => 'Types',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel type primitif permet de stocker un nombre entier ?',
                    'أي نوع بدائي يُستخدم لتخزين عدد صحيح؟',
                    'Which primitive type stores an integer number?'
                ),
                'options' => [
                    [$this->t('boolean', 'boolean', 'boolean'), false],
                    [$this->t('int', 'int', 'int'), true],
                    [$this->t('char', 'char', 'char'), false],
                    [$this->t('double', 'double', 'double'), false],
                ],
            ],

            [
                'id' => 4,
                'type' => 'qcm',
                'topic' => 'Types',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel type représente une valeur vraie ou fausse ?',
                    'أي نوع يمثل قيمة صحيحة أو خاطئة؟',
                    'Which type represents a true or false value?'
                ),
                'options' => [
                    [$this->t('int', 'int', 'int'), false],
                    [$this->t('String', 'String', 'String'), false],
                    [$this->t('boolean', 'boolean', 'boolean'), true],
                    [$this->t('float', 'float', 'float'), false],
                ],
            ],

            [
                'id' => 5,
                'type' => 'qcm',
                'topic' => 'Affichage',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quelle instruction affiche un message dans la console ?',
                    'ما التعليمة التي تعرض رسالة في وحدة التحكم؟',
                    'Which statement prints a message to the console?'
                ),
                'options' => [
                    [$this->t('System.out.println()', 'System.out.println()', 'System.out.println()'), true],
                    [$this->t('console.write()', 'console.write()', 'console.write()'), false],
                    [$this->t('print.console()', 'print.console()', 'print.console()'), false],
                    [$this->t('echo()', 'echo()', 'echo()'), false],
                ],
            ],

            [
                'id' => 6,
                'type' => 'qcm',
                'topic' => 'Chaînes',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quelle classe représente une chaîne de caractères en Java ?',
                    'أي صنف يمثل سلسلة نصية في Java؟',
                    'Which class represents a string in Java?'
                ),
                'options' => [
                    [$this->t('Text', 'Text', 'Text'), false],
                    [$this->t('String', 'String', 'String'), true],
                    [$this->t('Character', 'Character', 'Character'), false],
                    [$this->t('Words', 'Words', 'Words'), false],
                ],
            ],

            [
                'id' => 7,
                'type' => 'qcm',
                'topic' => 'Opérateurs',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel opérateur permet de comparer deux valeurs pour vérifier leur égalité ?',
                    'ما العامل الذي يقارن قيمتين للتحقق من تساويهما؟',
                    'Which operator compares two values for equality?'
                ),
                'options' => [
                    [$this->t('=', '=', '='), false],
                    [$this->t('==', '==', '=='), true],
                    [$this->t('!=', '!=', '!='), false],
                    [$this->t('>=', '>=', '>='), false],
                ],
            ],

            [
                'id' => 8,
                'type' => 'qcm',
                'topic' => 'Conditions',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel mot-clé permet de tester une condition ?',
                    'ما الكلمة المفتاحية المستخدمة لاختبار شرط؟',
                    'Which keyword is used to test a condition?'
                ),
                'options' => [
                    [$this->t('for', 'for', 'for'), false],
                    [$this->t('if', 'if', 'if'), true],
                    [$this->t('class', 'class', 'class'), false],
                    [$this->t('new', 'new', 'new'), false],
                ],
            ],

            [
                'id' => 9,
                'type' => 'qcm',
                'topic' => 'Boucles',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quelle boucle est adaptée lorsqu’on connaît le nombre de répétitions ?',
                    'أي حلقة تناسب الحالة التي نعرف فيها عدد مرات التكرار؟',
                    'Which loop is suitable when the number of repetitions is known?'
                ),
                'options' => [
                    [$this->t('if', 'if', 'if'), false],
                    [$this->t('for', 'for', 'for'), true],
                    [$this->t('switch', 'switch', 'switch'), false],
                    [$this->t('try', 'try', 'try'), false],
                ],
            ],

            [
                'id' => 10,
                'type' => 'qcm',
                'topic' => 'Tableaux',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel est l’indice du premier élément d’un tableau Java ?',
                    'ما فهرس العنصر الأول في مصفوفة Java؟',
                    'What is the index of the first element in a Java array?'
                ),
                'options' => [
                    [$this->t('0', '0', '0'), true],
                    [$this->t('1', '1', '1'), false],
                    [$this->t('-1', '-1', '-1'), false],
                    [$this->t('2', '2', '2'), false],
                ],
            ],

            [
                'id' => 11,
                'type' => 'qcm',
                'topic' => 'POO',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel concept permet de créer une classe à partir d’une autre classe ?',
                    'أي مفهوم يسمح بإنشاء صنف انطلاقاً من صنف آخر؟',
                    'Which concept allows creating a class from another class?'
                ),
                'options' => [
                    [$this->t('Encapsulation', 'التغليف', 'Encapsulation'), false],
                    [$this->t('Héritage', 'الوراثة', 'Inheritance'), true],
                    [$this->t('Compilation', 'الترجمة', 'Compilation'), false],
                    [$this->t('Conversion', 'التحويل', 'Conversion'), false],
                ],
            ],

            [
                'id' => 12,
                'type' => 'qcm',
                'topic' => 'POO',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel mot-clé permet de créer un objet ?',
                    'ما الكلمة المفتاحية المستخدمة لإنشاء كائن؟',
                    'Which keyword is used to create an object?'
                ),
                'options' => [
                    [$this->t('class', 'class', 'class'), false],
                    [$this->t('this', 'this', 'this'), false],
                    [$this->t('new', 'new', 'new'), true],
                    [$this->t('static', 'static', 'static'), false],
                ],
            ],

            [
                'id' => 13,
                'type' => 'qcm',
                'topic' => 'POO',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel principe consiste à cacher les détails internes d’un objet ?',
                    'ما المبدأ الذي يقوم على إخفاء التفاصيل الداخلية للكائن؟',
                    'Which principle hides the internal details of an object?'
                ),
                'options' => [
                    [$this->t('Encapsulation', 'التغليف', 'Encapsulation'), true],
                    [$this->t('Héritage', 'الوراثة', 'Inheritance'), false],
                    [$this->t('Polymorphisme', 'تعدد الأشكال', 'Polymorphism'), false],
                    [$this->t('Boucle', 'حلقة', 'Loop'), false],
                ],
            ],

            [
                'id' => 14,
                'type' => 'qcm',
                'topic' => 'Constructeurs',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Comment se nomme un constructeur Java ?',
                    'كيف تتم تسمية المنشئ في Java؟',
                    'How is a Java constructor named?'
                ),
                'options' => [
                    [$this->t('Comme la classe', 'مثل اسم الصنف', 'With the same name as the class'), true],
                    [$this->t('Toujours init', 'دائماً init', 'Always init'), false],
                    [$this->t('Toujours main', 'دائماً main', 'Always main'), false],
                    [$this->t('Comme le package', 'مثل اسم الحزمة', 'With the package name'), false],
                ],
            ],

            [
                'id' => 15,
                'type' => 'qcm',
                'topic' => 'Exceptions',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel bloc est utilisé pour intercepter une exception ?',
                    'أي كتلة تُستخدم لالتقاط الاستثناء؟',
                    'Which block is used to catch an exception?'
                ),
                'options' => [
                    [$this->t('try', 'try', 'try'), false],
                    [$this->t('catch', 'catch', 'catch'), true],
                    [$this->t('throw', 'throw', 'throw'), false],
                    [$this->t('final', 'final', 'final'), false],
                ],
            ],

            [
                'id' => 16,
                'type' => 'qcm',
                'topic' => 'Collections',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Quelle collection permet de stocker des éléments sans doublons ?',
                    'أي مجموعة تسمح بتخزين عناصر دون تكرار؟',
                    'Which collection stores elements without duplicates?'
                ),
                'options' => [
                    [$this->t('ArrayList', 'ArrayList', 'ArrayList'), false],
                    [$this->t('HashSet', 'HashSet', 'HashSet'), true],
                    [$this->t('LinkedList', 'LinkedList', 'LinkedList'), false],
                    [$this->t('Vector', 'Vector', 'Vector'), false],
                ],
            ],

            [
                'id' => 17,
                'type' => 'qcm',
                'topic' => 'Modificateurs',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel mot-clé empêche la modification d’une variable après son initialisation ?',
                    'ما الكلمة المفتاحية التي تمنع تغيير متغير بعد تهيئته؟',
                    'Which keyword prevents a variable from being reassigned after initialization?'
                ),
                'options' => [
                    [$this->t('static', 'static', 'static'), false],
                    [$this->t('final', 'final', 'final'), true],
                    [$this->t('private', 'private', 'private'), false],
                    [$this->t('abstract', 'abstract', 'abstract'), false],
                ],
            ],

            [
                'id' => 18,
                'type' => 'qcm',
                'topic' => 'Interfaces',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel mot-clé permet à une classe d’implémenter une interface ?',
                    'ما الكلمة المفتاحية التي تسمح لصنف بتنفيذ واجهة؟',
                    'Which keyword allows a class to implement an interface?'
                ),
                'options' => [
                    [$this->t('extends', 'extends', 'extends'), false],
                    [$this->t('implements', 'implements', 'implements'), true],
                    [$this->t('inherits', 'inherits', 'inherits'), false],
                    [$this->t('interface', 'interface', 'interface'), false],
                ],
            ],

            [
                'id' => 19,
                'type' => 'qcm',
                'topic' => 'Mémoire',
                'difficulty' => 'hard',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel mécanisme libère automatiquement la mémoire des objets inutilisés ?',
                    'ما الآلية التي تحرر تلقائياً ذاكرة الكائنات غير المستخدمة؟',
                    'Which mechanism automatically frees memory occupied by unused objects?'
                ),
                'options' => [
                    [$this->t('Garbage Collector', 'جامع القمامة', 'Garbage Collector'), true],
                    [$this->t('Compiler', 'المترجم', 'Compiler'), false],
                    [$this->t('Class Loader', 'محمل الأصناف', 'Class Loader'), false],
                    [$this->t('Interpreter', 'المفسر', 'Interpreter'), false],
                ],
            ],

            [
                'id' => 20,
                'type' => 'qcm',
                'topic' => 'Java',
                'difficulty' => 'hard',
                'points' => 0.5,
                'text' => $this->t(
                    'Quel composant exécute le bytecode Java ?',
                    'أي مكون ينفذ الشيفرة الوسيطة Java؟',
                    'Which component executes Java bytecode?'
                ),
                'options' => [
                    [$this->t('JVM', 'JVM', 'JVM'), true],
                    [$this->t('JDK uniquement', 'JDK فقط', 'JDK only'), false],
                    [$this->t('Javadoc', 'Javadoc', 'Javadoc'), false],
                    [$this->t('IDE', 'IDE', 'IDE'), false],
                ],
            ],

            // =========================
            // 7 VRAI / FAUX
            // =========================

            [
                'id' => 21,
                'type' => 'true_false',
                'topic' => 'Java',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Java est un langage orienté objet.',
                    'Java لغة برمجة موجهة للكائنات.',
                    'Java is an object-oriented programming language.'
                ),
                'correct' => true,
                'explanation' => $this->t(
                    'Java utilise les classes et les objets comme concepts fondamentaux.',
                    'تستخدم Java الأصناف والكائنات كمفاهيم أساسية.',
                    'Java uses classes and objects as fundamental concepts.'
                ),
            ],

            [
                'id' => 22,
                'type' => 'true_false',
                'topic' => 'Types',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Le type int est un type primitif en Java.',
                    'النوع int هو نوع بدائي في Java.',
                    'The int type is a primitive type in Java.'
                ),
                'correct' => true,
                'explanation' => $this->t(
                    'int fait partie des huit types primitifs de Java.',
                    'يُعد int واحداً من الأنواع البدائية الثمانية في Java.',
                    'int is one of the eight primitive types in Java.'
                ),
            ],

            [
                'id' => 23,
                'type' => 'true_false',
                'topic' => 'Tableaux',
                'difficulty' => 'easy',
                'points' => 0.5,
                'text' => $this->t(
                    'Le premier indice d’un tableau Java est 1.',
                    'الفهرس الأول لمصفوفة Java هو 1.',
                    'The first index of a Java array is 1.'
                ),
                'correct' => false,
                'explanation' => $this->t(
                    'Les tableaux Java commencent à l’indice 0.',
                    'تبدأ فهارس مصفوفات Java من 0.',
                    'Java arrays start at index 0.'
                ),
            ],

            [
                'id' => 24,
                'type' => 'true_false',
                'topic' => 'POO',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Une classe Java peut hériter directement de plusieurs classes.',
                    'يمكن لصنف Java أن يرث مباشرة من عدة أصناف.',
                    'A Java class can directly inherit from multiple classes.'
                ),
                'correct' => false,
                'explanation' => $this->t(
                    'Une classe Java ne peut étendre directement qu’une seule classe.',
                    'لا يمكن لصنف Java أن يرث مباشرة إلا من صنف واحد.',
                    'A Java class can directly extend only one class.'
                ),
            ],

            [
                'id' => 25,
                'type' => 'true_false',
                'topic' => 'Exceptions',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'Le bloc finally peut être utilisé avec try et catch.',
                    'يمكن استخدام الكتلة finally مع try و catch.',
                    'The finally block can be used with try and catch.'
                ),
                'correct' => true,
                'explanation' => $this->t(
                    'finally sert généralement à exécuter du code de nettoyage.',
                    'تُستخدم finally عادة لتنفيذ تعليمات التنظيف.',
                    'finally is commonly used to execute cleanup code.'
                ),
            ],

            [
                'id' => 26,
                'type' => 'true_false',
                'topic' => 'Collections',
                'difficulty' => 'medium',
                'points' => 0.5,
                'text' => $this->t(
                    'ArrayList permet de stocker plusieurs éléments.',
                    'تسمح ArrayList بتخزين عدة عناصر.',
                    'ArrayList allows storing multiple elements.'
                ),
                'correct' => true,
                'explanation' => $this->t(
                    'ArrayList est une collection dynamique.',
                    'ArrayList مجموعة ديناميكية.',
                    'ArrayList is a dynamic collection.'
                ),
            ],

            [
                'id' => 27,
                'type' => 'true_false',
                'topic' => 'JVM',
                'difficulty' => 'hard',
                'points' => 0.5,
                'text' => $this->t(
                    'La JVM permet d’exécuter le bytecode Java.',
                    'تسمح JVM بتنفيذ الشيفرة الوسيطة Java.',
                    'The JVM executes Java bytecode.'
                ),
                'correct' => true,
                'explanation' => $this->t(
                    'La JVM interprète ou compile le bytecode pour son exécution.',
                    'تفسر JVM الشيفرة الوسيطة أو تترجمها أثناء التنفيذ.',
                    'The JVM interprets or compiles bytecode during execution.'
                ),
            ],

            // =========================
            // 3 QUESTIONS OUVERTES
            // =========================

            [
                'id' => 28,
                'type' => 'open',
                'topic' => 'POO',
                'difficulty' => 'medium',
                'points' => 2,
                'text' => $this->t(
                    'Expliquez les quatre principes fondamentaux de la programmation orientée objet.',
                    'اشرح المبادئ الأربعة الأساسية للبرمجة الموجهة للكائنات.',
                    'Explain the four fundamental principles of object-oriented programming.'
                ),
                'answer' => $this->t(
                    'Les quatre principes sont l’encapsulation, l’héritage, le polymorphisme et l’abstraction.',
                    'المبادئ الأربعة هي التغليف والوراثة وتعدد الأشكال والتجريد.',
                    'The four principles are encapsulation, inheritance, polymorphism, and abstraction.'
                ),
            ],

            [
                'id' => 29,
                'type' => 'open',
                'topic' => 'Exceptions',
                'difficulty' => 'medium',
                'points' => 2.5,
                'text' => $this->t(
                    'Expliquez le fonctionnement des blocs try, catch et finally en Java.',
                    'اشرح طريقة عمل الكتل try و catch و finally في Java.',
                    'Explain how try, catch, and finally blocks work in Java.'
                ),
                'answer' => $this->t(
                    'try contient le code susceptible de provoquer une exception. catch traite l’exception. finally exécute généralement le code de nettoyage.',
                    'تحتوي try على التعليمات التي قد تسبب استثناء. تعالج catch الاستثناء، بينما تنفذ finally عادة تعليمات التنظيف.',
                    'try contains code that may throw an exception. catch handles it. finally generally executes cleanup code.'
                ),
            ],

            [
                'id' => 30,
                'type' => 'open',
                'topic' => 'Collections',
                'difficulty' => 'hard',
                'points' => 2,
                'text' => $this->t(
                    'Quelle est la différence entre ArrayList et HashSet en Java ?',
                    'ما الفرق بين ArrayList و HashSet في Java؟',
                    'What is the difference between ArrayList and HashSet in Java?'
                ),
                'answer' => $this->t(
                    'ArrayList conserve l’ordre des éléments et accepte les doublons. HashSet ne garantit pas l’ordre d’itération et n’accepte pas les doublons.',
                    'تحافظ ArrayList على ترتيب العناصر وتسمح بالتكرار. أما HashSet فلا تضمن ترتيب التكرار ولا تسمح بالعناصر المكررة.',
                    'ArrayList preserves element order and allows duplicates. HashSet does not guarantee iteration order and does not allow duplicates.'
                ),
            ],
        ];

        foreach ($questions as $item) {
            $question = Question::updateOrCreate(
                ['source_key' => 'java-' . $item['id']],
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
                    'model_answer_translations' => $item['answer'] ?? null,
                ]
            );

            $question->choices()->delete();

            if ($item['type'] === 'qcm') {
                foreach ($item['options'] as $option) {
                    Choice::create([
                        'question_id' => $question->id,
                        'text' => $option[0]['fr'],
                        'text_translations' => $option[0],
                        'is_correct' => $option[1],
                    ]);
                }
            }

            if ($item['type'] === 'true_false') {
                $choices = [
                    [
                        $this->t('Vrai', 'صحيح', 'True'),
                        $item['correct'],
                    ],
                    [
                        $this->t('Faux', 'خطأ', 'False'),
                        !$item['correct'],
                    ],
                ];

                foreach ($choices as $choice) {
                    Choice::create([
                        'question_id' => $question->id,
                        'text' => $choice[0]['fr'],
                        'text_translations' => $choice[0],
                        'is_correct' => $choice[1],
                    ]);
                }
            }
        }

        $this->command->info('30 questions Java importées avec succès.');
    }
}
