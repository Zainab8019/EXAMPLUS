<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Choice;
use App\Models\Module;
use App\Models\User;

class PythonQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::findOrFail(3);
        $teacher = User::findOrFail(6);

        if ($module->name !== 'Python' || $teacher->role !== 'teacher') {
            throw new \RuntimeException('Module Python ou professeur incorrect.');
        }

        $items = [

            // =========================
            // 20 QCM
            // =========================

            $this->qcm(1, 'Bases Python', 'easy',
                ['Qu\'est-ce que Python ?', 'ما هي لغة بايثون؟', 'What is Python?'],
                [
                    ['Un langage de programmation', 'لغة برمجة', 'A programming language'],
                    ['Un système d’exploitation', 'نظام تشغيل', 'An operating system'],
                    ['Un navigateur web', 'متصفح ويب', 'A web browser'],
                    ['Une base de données', 'قاعدة بيانات', 'A database'],
                ], 0),

            $this->qcm(2, 'Variables', 'easy',
                ['Quel symbole est utilisé pour affecter une valeur à une variable ?', 'ما الرمز المستخدم لإسناد قيمة إلى متغير؟', 'Which symbol assigns a value to a variable?'],
                [
                    ['=', '=', '='],
                    ['==', '==', '=='],
                    ['!=', '!=', '!='],
                    [':', ':', ':'],
                ], 0),

            $this->qcm(3, 'Types de données', 'easy',
                ['Quel type représente un nombre entier en Python ?', 'ما نوع البيانات الذي يمثل عددًا صحيحًا في بايثون؟', 'Which type represents an integer in Python?'],
                [
                    ['int', 'int', 'int'],
                    ['str', 'str', 'str'],
                    ['float', 'float', 'float'],
                    ['bool', 'bool', 'bool'],
                ], 0),

            $this->qcm(4, 'Types de données', 'easy',
                ['Quel type représente une chaîne de caractères ?', 'ما نوع البيانات الذي يمثل سلسلة نصية؟', 'Which type represents a string?'],
                [
                    ['str', 'str', 'str'],
                    ['int', 'int', 'int'],
                    ['bool', 'bool', 'bool'],
                    ['list', 'list', 'list'],
                ], 0),

            $this->qcm(5, 'Affichage', 'easy',
                ['Quelle fonction permet d’afficher un message à l’écran ?', 'ما الدالة التي تسمح بعرض رسالة على الشاشة؟', 'Which function displays a message on the screen?'],
                [
                    ['print()', 'print()', 'print()'],
                    ['input()', 'input()', 'input()'],
                    ['read()', 'read()', 'read()'],
                    ['show()', 'show()', 'show()'],
                ], 0),

            $this->qcm(6, 'Saisie', 'easy',
                ['Quelle fonction permet de lire une saisie de l’utilisateur ?', 'ما الدالة التي تسمح بقراءة إدخال المستخدم؟', 'Which function reads user input?'],
                [
                    ['input()', 'input()', 'input()'],
                    ['print()', 'print()', 'print()'],
                    ['write()', 'write()', 'write()'],
                    ['display()', 'display()', 'display()'],
                ], 0),

            $this->qcm(7, 'Conditions', 'easy',
                ['Quel mot-clé permet de tester une condition ?', 'ما الكلمة المفتاحية المستخدمة لاختبار شرط؟', 'Which keyword tests a condition?'],
                [
                    ['if', 'if', 'if'],
                    ['for', 'for', 'for'],
                    ['def', 'def', 'def'],
                    ['class', 'class', 'class'],
                ], 0),

            $this->qcm(8, 'Conditions', 'medium',
                ['Quel mot-clé permet de traiter un deuxième cas conditionnel ?', 'ما الكلمة المفتاحية التي تسمح بمعالجة حالة شرطية ثانية؟', 'Which keyword handles another conditional case?'],
                [
                    ['elif', 'elif', 'elif'],
                    ['loop', 'loop', 'loop'],
                    ['case', 'case', 'case'],
                    ['then', 'then', 'then'],
                ], 0),

            $this->qcm(9, 'Boucles', 'easy',
                ['Quelle boucle parcourt généralement une séquence ?', 'أي حلقة تُستخدم عادةً للتنقل عبر تسلسل؟', 'Which loop commonly iterates over a sequence?'],
                [
                    ['for', 'for', 'for'],
                    ['if', 'if', 'if'],
                    ['def', 'def', 'def'],
                    ['try', 'try', 'try'],
                ], 0),

            $this->qcm(10, 'Boucles', 'easy',
                ['Quelle boucle continue tant qu’une condition est vraie ?', 'أي حلقة تستمر ما دام الشرط صحيحًا؟', 'Which loop continues while a condition is true?'],
                [
                    ['while', 'while', 'while'],
                    ['for', 'for', 'for'],
                    ['if', 'if', 'if'],
                    ['return', 'return', 'return'],
                ], 0),

            $this->qcm(11, 'Listes', 'easy',
                ['Quelle structure permet de stocker plusieurs éléments modifiables ?', 'ما البنية التي تسمح بتخزين عدة عناصر قابلة للتعديل؟', 'Which structure stores multiple mutable elements?'],
                [
                    ['list', 'list', 'list'],
                    ['int', 'int', 'int'],
                    ['bool', 'bool', 'bool'],
                    ['float', 'float', 'float'],
                ], 0),

            $this->qcm(12, 'Tuples', 'medium',
                ['Quelle structure Python est généralement non modifiable ?', 'ما بنية البيانات في بايثون التي لا يمكن تعديلها عادةً؟', 'Which Python structure is generally immutable?'],
                [
                    ['tuple', 'tuple', 'tuple'],
                    ['list', 'list', 'list'],
                    ['dict', 'dict', 'dict'],
                    ['set', 'set', 'set'],
                ], 0),

            $this->qcm(13, 'Dictionnaires', 'medium',
                ['Quelle structure stocke des paires clé-valeur ?', 'ما البنية التي تخزن أزواج المفتاح والقيمة؟', 'Which structure stores key-value pairs?'],
                [
                    ['dict', 'dict', 'dict'],
                    ['list', 'list', 'list'],
                    ['tuple', 'tuple', 'tuple'],
                    ['str', 'str', 'str'],
                ], 0),

            $this->qcm(14, 'Ensembles', 'medium',
                ['Quelle structure ne conserve pas les doublons ?', 'ما البنية التي لا تحتفظ بالعناصر المكررة؟', 'Which structure does not keep duplicate elements?'],
                [
                    ['set', 'set', 'set'],
                    ['list', 'list', 'list'],
                    ['tuple', 'tuple', 'tuple'],
                    ['str', 'str', 'str'],
                ], 0),

            $this->qcm(15, 'Fonctions', 'easy',
                ['Quel mot-clé permet de définir une fonction ?', 'ما الكلمة المفتاحية المستخدمة لتعريف دالة؟', 'Which keyword defines a function?'],
                [
                    ['def', 'def', 'def'],
                    ['class', 'class', 'class'],
                    ['return', 'return', 'return'],
                    ['import', 'import', 'import'],
                ], 0),

            $this->qcm(16, 'Fonctions', 'medium',
                ['Quel mot-clé permet de renvoyer une valeur depuis une fonction ?', 'ما الكلمة المفتاحية التي تسمح بإرجاع قيمة من دالة؟', 'Which keyword returns a value from a function?'],
                [
                    ['return', 'return', 'return'],
                    ['print', 'print', 'print'],
                    ['input', 'input', 'input'],
                    ['break', 'break', 'break'],
                ], 0),

            $this->qcm(17, 'Modules', 'medium',
                ['Quel mot-clé permet d’importer un module ?', 'ما الكلمة المفتاحية المستخدمة لاستيراد وحدة؟', 'Which keyword imports a module?'],
                [
                    ['import', 'import', 'import'],
                    ['include', 'include', 'include'],
                    ['require', 'require', 'require'],
                    ['using', 'using', 'using'],
                ], 0),

            $this->qcm(18, 'Exceptions', 'medium',
                ['Quel bloc permet de gérer une exception ?', 'ما الكتلة المستخدمة لمعالجة استثناء؟', 'Which block handles an exception?'],
                [
                    ['try / except', 'try / except', 'try / except'],
                    ['if / else', 'if / else', 'if / else'],
                    ['for / while', 'for / while', 'for / while'],
                    ['def / return', 'def / return', 'def / return'],
                ], 0),

            $this->qcm(19, 'Programmation orientée objet', 'hard',
                ['Quel mot-clé permet de déclarer une classe ?', 'ما الكلمة المفتاحية المستخدمة لتعريف صنف؟', 'Which keyword declares a class?'],
                [
                    ['class', 'class', 'class'],
                    ['def', 'def', 'def'],
                    ['object', 'object', 'object'],
                    ['struct', 'struct', 'struct'],
                ], 0),

            $this->qcm(20, 'Programmation orientée objet', 'hard',
                ['Quel est le nom de la méthode constructeur habituelle en Python ?', 'ما اسم طريقة البناء المعتادة في بايثون؟', 'What is the usual constructor method name in Python?'],
                [
                    ['__init__', '__init__', '__init__'],
                    ['__main__', '__main__', '__main__'],
                    ['__start__', '__start__', '__start__'],
                    ['__create__', '__create__', '__create__'],
                ], 0),

            // =========================
            // 7 VRAI / FAUX
            // =========================

            $this->tf(21, 'Bases Python', 'easy',
                ['Python est un langage interprété.', 'بايثون لغة مفسرة.', 'Python is an interpreted language.'],
                true,
                ['Python est généralement exécuté par un interpréteur.', 'يتم تنفيذ بايثون عادةً بواسطة مفسر.', 'Python is generally executed by an interpreter.']),

            $this->tf(22, 'Variables', 'easy',
                ['Une variable Python doit obligatoirement être déclarée avec un type.', 'يجب التصريح عن نوع المتغير في بايثون بشكل إلزامي.', 'A Python variable must be declared with a type.'],
                false,
                ['Python utilise le typage dynamique : le type est déterminé à l’exécution.', 'تستخدم بايثون نظام الأنواع الديناميكي، حيث يُحدد النوع أثناء التنفيذ.', 'Python uses dynamic typing; the type is determined at runtime.']),

            $this->tf(23, 'Listes', 'easy',
                ['Une liste Python peut contenir des éléments de types différents.', 'يمكن أن تحتوي قائمة بايثون على عناصر من أنواع مختلفة.', 'A Python list can contain elements of different types.'],
                true,
                ['Une liste peut contenir des nombres, des chaînes et d’autres objets.', 'يمكن للقائمة أن تحتوي على أرقام ونصوص وكائنات أخرى.', 'A list can contain numbers, strings, and other objects.']),

            $this->tf(24, 'Tuples', 'medium',
                ['Les tuples sont modifiables après leur création.', 'يمكن تعديل عناصر tuple بعد إنشائه.', 'Tuples can be modified after creation.'],
                false,
                ['Les tuples sont immuables : leurs éléments ne peuvent pas être remplacés.', 'Tuples غير قابلة للتغيير بعد إنشائها.', 'Tuples are immutable; their elements cannot be reassigned.']),

            $this->tf(25, 'Conditions', 'easy',
                ['Le mot-clé elif permet de tester une condition supplémentaire.', 'تسمح الكلمة elif باختبار شرط إضافي.', 'The elif keyword tests an additional condition.'],
                true,
                ['elif permet d’ajouter un test après un if.', 'تسمح elif بإضافة اختبار بعد if.', 'elif adds another test after an if.']),

            $this->tf(26, 'Fonctions', 'medium',
                ['Une fonction Python peut retourner plusieurs valeurs.', 'يمكن لدالة بايثون إرجاع عدة قيم.', 'A Python function can return multiple values.'],
                true,
                ['Python permet de retourner plusieurs valeurs, généralement sous forme de tuple.', 'تسمح بايثون بإرجاع عدة قيم، غالبًا على شكل tuple.', 'Python can return multiple values, usually as a tuple.']),

            $this->tf(27, 'Dictionnaires', 'medium',
                ['Les clés d’un dictionnaire Python doivent être uniques.', 'يجب أن تكون مفاتيح قاموس بايثون فريدة.', 'Python dictionary keys must be unique.'],
                true,
                ['Chaque clé identifie une seule valeur dans un dictionnaire.', 'يحدد كل مفتاح قيمة واحدة في القاموس.', 'Each key identifies one value in a dictionary.']),

            // =========================
            // 3 QUESTIONS OUVERTES
            // =========================

            $this->open(28, 'Structures de données', 'medium', 2,
                ['Expliquez la différence entre une liste, un tuple et un dictionnaire en Python.', 'اشرح الفرق بين القائمة وtuple والقاموس في بايثون.', 'Explain the difference between a list, a tuple, and a dictionary in Python.'],
                ['Une liste est ordonnée et modifiable. Un tuple est ordonné et non modifiable. Un dictionnaire stocke des paires clé-valeur.', 'القائمة مرتبة وقابلة للتعديل. أما tuple فمرتبة وغير قابلة للتعديل. ويخزن القاموس أزواج المفتاح والقيمة.', 'A list is ordered and mutable. A tuple is ordered and immutable. A dictionary stores key-value pairs.']),

            $this->open(29, 'Fonctions', 'medium', 2.5,
                ['Expliquez comment définir une fonction en Python et comment lui transmettre des paramètres.', 'اشرح كيفية تعريف دالة في بايثون وكيفية تمرير المعاملات إليها.', 'Explain how to define a function in Python and how to pass parameters to it.'],
                ['Une fonction est définie avec def, suivie de son nom et de ses paramètres entre parenthèses. Son corps est indenté. On peut utiliser return pour renvoyer un résultat.', 'يتم تعريف الدالة باستخدام def ثم اسمها ومعاملاتها بين قوسين. يكون جسم الدالة مزاحًا، ويمكن استخدام return لإرجاع نتيجة.', 'A function is defined using def, followed by its name and parameters in parentheses. Its body is indented. return can be used to send back a result.']),

            $this->open(30, 'Programmation orientée objet', 'hard', 2,
                ['Expliquez les notions de classe, objet, attribut et méthode en programmation orientée objet avec Python.', 'اشرح مفاهيم الصنف والكائن والخاصية والطريقة في البرمجة كائنية التوجه باستخدام بايثون.', 'Explain the concepts of class, object, attribute, and method in object-oriented programming with Python.'],
                ['Une classe est un modèle de création d’objets. Un objet est une instance de classe. Les attributs représentent ses données et les méthodes représentent ses comportements.', 'الصنف هو قالب لإنشاء الكائنات. والكائن نسخة من صنف. تمثل الخصائص بياناته، وتمثل الطرق سلوكياته.', 'A class is a blueprint for creating objects. An object is an instance of a class. Attributes represent its data, and methods represent its behavior.']),
        ];

        foreach ($items as $item) {
            $question = Question::updateOrCreate(
                ['source_key' => 'python-' . $item['id']],
                [
                    'module_id' => $module->id,
                    'teacher_id' => $teacher->id,
                    'type' => $item['type'],
                    'text' => $item['text']['fr'],
                    'points' => $item['points'],
                    'topic' => $item['topic'],
                    'difficulty' => $item['difficulty'],
                    'text_translations' => $item['text'],
                    'explanation_translations' => $item['explanation'],
                    'model_answer_translations' => $item['model_answer'],
                ]
            );

            $question->choices()->delete();

            foreach ($item['choices'] as $choice) {
                $question->choices()->create([
                    'text' => $choice['text']['fr'],
                    'text_translations' => $choice['text'],
                    'is_correct' => $choice['is_correct'],
                ]);
            }
        }

        $this->command->info('30 questions Python importées avec succès.');
    }

    private function qcm(int $id, string $topic, string $difficulty, array $text, array $options, int $correct): array
    {
        $choices = [];

        foreach ($options as $index => $option) {
            $choices[] = [
                'text' => [
                    'fr' => $option[0],
                    'ar' => $option[1],
                    'en' => $option[2],
                ],
                'is_correct' => $index === $correct,
            ];
        }

        return [
            'id' => $id,
            'type' => 'qcm',
            'topic' => $topic,
            'difficulty' => $difficulty,
            'points' => 0.5,
            'text' => ['fr' => $text[0], 'ar' => $text[1], 'en' => $text[2]],
            'choices' => $choices,
            'explanation' => null,
            'model_answer' => null,
        ];
    }

    private function tf(int $id, string $topic, string $difficulty, array $text, bool $correct, array $explanation): array
    {
        return [
            'id' => $id,
            'type' => 'true_false',
            'topic' => $topic,
            'difficulty' => $difficulty,
            'points' => 0.5,
            'text' => ['fr' => $text[0], 'ar' => $text[1], 'en' => $text[2]],
            'choices' => [
                [
                    'text' => ['fr' => 'Vrai', 'ar' => 'صحيح', 'en' => 'True'],
                    'is_correct' => $correct,
                ],
                [
                    'text' => ['fr' => 'Faux', 'ar' => 'خطأ', 'en' => 'False'],
                    'is_correct' => !$correct,
                ],
            ],
            'explanation' => ['fr' => $explanation[0], 'ar' => $explanation[1], 'en' => $explanation[2]],
            'model_answer' => null,
        ];
    }

    private function open(int $id, string $topic, string $difficulty, float $points, array $text, array $answer): array
    {
        return [
            'id' => $id,
            'type' => 'open',
            'topic' => $topic,
            'difficulty' => $difficulty,
            'points' => $points,
            'text' => ['fr' => $text[0], 'ar' => $text[1], 'en' => $text[2]],
            'choices' => [],
            'explanation' => null,
            'model_answer' => ['fr' => $answer[0], 'ar' => $answer[1], 'en' => $answer[2]],
        ];
    }
}