<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Module;
use App\Models\User;

class BdQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::findOrFail(4);
        $teacher = User::findOrFail(7);

        if ($module->name !== 'Bases de données' || $teacher->role !== 'teacher') {
            throw new \RuntimeException('Module ou professeur incorrect.');
        }

        $items = [

            // =========================
            // 20 QCM
            // =========================

            $this->qcm(1, 'Introduction', 'easy',
                ['Qu’est-ce qu’une base de données ?', 'ما هي قاعدة البيانات؟', 'What is a database?'],
                [
                    ['Un ensemble organisé de données', 'مجموعة منظمة من البيانات', 'An organized collection of data'],
                    ['Un langage de programmation', 'لغة برمجة', 'A programming language'],
                    ['Un système d’exploitation', 'نظام تشغيل', 'An operating system'],
                    ['Un navigateur web', 'متصفح ويب', 'A web browser'],
                ], 0),

            $this->qcm(2, 'SGBD', 'easy',
                ['Que signifie SGBD ?', 'ماذا يعني اختصار SGBD؟', 'What does DBMS stand for?'],
                [
                    ['Système de Gestion de Base de Données', 'نظام إدارة قواعد البيانات', 'Database Management System'],
                    ['Système Général de Base de Développement', 'النظام العام لتطوير قواعد البيانات', 'General Database Development System'],
                    ['Serveur Global de Base de Données', 'خادم قواعد البيانات العالمي', 'Global Database Server'],
                    ['Système de Gestion Binaire des Données', 'نظام إدارة البيانات الثنائية', 'Binary Data Management System'],
                ], 0),

            $this->qcm(3, 'SQL', 'easy',
                ['Quel langage est principalement utilisé pour interroger une base relationnelle ?', 'ما اللغة المستخدمة أساسًا للاستعلام عن قاعدة بيانات علائقية؟', 'Which language is mainly used to query a relational database?'],
                [
                    ['SQL', 'SQL', 'SQL'],
                    ['HTML', 'HTML', 'HTML'],
                    ['CSS', 'CSS', 'CSS'],
                    ['XML', 'XML', 'XML'],
                ], 0),

            $this->qcm(4, 'SQL', 'easy',
                ['Quelle commande permet de récupérer des données ?', 'ما الأمر المستخدم لاسترجاع البيانات؟', 'Which command retrieves data?'],
                [
                    ['SELECT', 'SELECT', 'SELECT'],
                    ['DELETE', 'DELETE', 'DELETE'],
                    ['DROP', 'DROP', 'DROP'],
                    ['UPDATE', 'UPDATE', 'UPDATE'],
                ], 0),

            $this->qcm(5, 'SQL', 'easy',
                ['Quelle commande permet d’ajouter une ligne dans une table ?', 'ما الأمر المستخدم لإضافة سجل إلى جدول؟', 'Which command adds a row to a table?'],
                [
                    ['INSERT INTO', 'INSERT INTO', 'INSERT INTO'],
                    ['SELECT', 'SELECT', 'SELECT'],
                    ['ALTER', 'ALTER', 'ALTER'],
                    ['DROP', 'DROP', 'DROP'],
                ], 0),

            $this->qcm(6, 'SQL', 'easy',
                ['Quelle commande permet de modifier des données existantes ?', 'ما الأمر المستخدم لتعديل البيانات الموجودة؟', 'Which command modifies existing data?'],
                [
                    ['UPDATE', 'UPDATE', 'UPDATE'],
                    ['INSERT', 'INSERT', 'INSERT'],
                    ['CREATE', 'CREATE', 'CREATE'],
                    ['SELECT', 'SELECT', 'SELECT'],
                ], 0),

            $this->qcm(7, 'SQL', 'easy',
                ['Quelle commande permet de supprimer des lignes d’une table ?', 'ما الأمر المستخدم لحذف سجلات من جدول؟', 'Which command deletes rows from a table?'],
                [
                    ['DELETE', 'DELETE', 'DELETE'],
                    ['SELECT', 'SELECT', 'SELECT'],
                    ['CREATE', 'CREATE', 'CREATE'],
                    ['ALTER', 'ALTER', 'ALTER'],
                ], 0),

            $this->qcm(8, 'Clés', 'medium',
                ['Quel est le rôle d’une clé primaire ?', 'ما دور المفتاح الأساسي؟', 'What is the role of a primary key?'],
                [
                    ['Identifier chaque ligne de manière unique', 'تمييز كل سجل بشكل فريد', 'Uniquely identify each row'],
                    ['Trier les résultats', 'ترتيب النتائج', 'Sort the results'],
                    ['Supprimer une table', 'حذف جدول', 'Delete a table'],
                    ['Créer une sauvegarde', 'إنشاء نسخة احتياطية', 'Create a backup'],
                ], 0),

            $this->qcm(9, 'Clés', 'medium',
                ['Quel est le rôle d’une clé étrangère ?', 'ما دور المفتاح الخارجي؟', 'What is the role of a foreign key?'],
                [
                    ['Établir une relation entre des tables', 'إنشاء علاقة بين الجداول', 'Establish a relationship between tables'],
                    ['Identifier le serveur', 'تحديد الخادم', 'Identify the server'],
                    ['Chiffrer les données', 'تشفير البيانات', 'Encrypt the data'],
                    ['Supprimer les doublons', 'حذف التكرارات', 'Remove duplicates'],
                ], 0),

            $this->qcm(10, 'Relations', 'medium',
                ['Quelle relation signifie qu’un enregistrement peut être associé à plusieurs autres ?', 'ما العلاقة التي تعني أن سجلًا واحدًا يمكن أن يرتبط بعدة سجلات أخرى؟', 'Which relationship means one record can be associated with many others?'],
                [
                    ['Un-à-plusieurs', 'واحد إلى متعدد', 'One-to-many'],
                    ['Un-à-un', 'واحد إلى واحد', 'One-to-one'],
                    ['Plusieurs-à-plusieurs', 'متعدد إلى متعدد', 'Many-to-many'],
                    ['Aucune relation', 'بدون علاقة', 'No relationship'],
                ], 0),

            $this->qcm(11, 'Contraintes', 'medium',
                ['Que signifie la contrainte NOT NULL ?', 'ماذا يعني القيد NOT NULL؟', 'What does the NOT NULL constraint mean?'],
                [
                    ['La valeur ne peut pas être NULL', 'لا يمكن أن تكون القيمة NULL', 'The value cannot be NULL'],
                    ['La valeur doit être unique', 'يجب أن تكون القيمة فريدة', 'The value must be unique'],
                    ['La valeur doit être négative', 'يجب أن تكون القيمة سالبة', 'The value must be negative'],
                    ['La colonne doit être supprimée', 'يجب حذف العمود', 'The column must be deleted'],
                ], 0),

            $this->qcm(12, 'Contraintes', 'medium',
                ['Quelle contrainte interdit les valeurs en double dans une colonne ?', 'أي قيد يمنع القيم المكررة في عمود؟', 'Which constraint prevents duplicate values in a column?'],
                [
                    ['UNIQUE', 'UNIQUE', 'UNIQUE'],
                    ['DEFAULT', 'DEFAULT', 'DEFAULT'],
                    ['CHECK', 'CHECK', 'CHECK'],
                    ['NULL', 'NULL', 'NULL'],
                ], 0),

            $this->qcm(13, 'Jointures', 'medium',
                ['Quelle jointure retourne uniquement les lignes correspondantes dans les deux tables ?', 'أي عملية ربط تعرض فقط السجلات المتطابقة في الجدولين؟', 'Which join returns only matching rows from both tables?'],
                [
                    ['INNER JOIN', 'INNER JOIN', 'INNER JOIN'],
                    ['LEFT JOIN', 'LEFT JOIN', 'LEFT JOIN'],
                    ['RIGHT JOIN', 'RIGHT JOIN', 'RIGHT JOIN'],
                    ['CROSS JOIN', 'CROSS JOIN', 'CROSS JOIN'],
                ], 0),

            $this->qcm(14, 'Jointures', 'medium',
                ['Quelle jointure conserve toutes les lignes de la table de gauche ?', 'أي عملية ربط تحتفظ بجميع سجلات الجدول الأيسر؟', 'Which join keeps all rows from the left table?'],
                [
                    ['LEFT JOIN', 'LEFT JOIN', 'LEFT JOIN'],
                    ['INNER JOIN', 'INNER JOIN', 'INNER JOIN'],
                    ['CROSS JOIN', 'CROSS JOIN', 'CROSS JOIN'],
                    ['SELF JOIN', 'SELF JOIN', 'SELF JOIN'],
                ], 0),

            $this->qcm(15, 'Agrégation', 'medium',
                ['Quelle fonction SQL calcule le nombre de lignes ?', 'ما دالة SQL التي تحسب عدد السجلات؟', 'Which SQL function counts rows?'],
                [
                    ['COUNT()', 'COUNT()', 'COUNT()'],
                    ['SUM()', 'SUM()', 'SUM()'],
                    ['AVG()', 'AVG()', 'AVG()'],
                    ['MAX()', 'MAX()', 'MAX()'],
                ], 0),

            $this->qcm(16, 'Agrégation', 'medium',
                ['Quelle clause permet de regrouper les lignes selon une colonne ?', 'ما الجملة التي تسمح بتجميع السجلات حسب عمود؟', 'Which clause groups rows by a column?'],
                [
                    ['GROUP BY', 'GROUP BY', 'GROUP BY'],
                    ['ORDER BY', 'ORDER BY', 'ORDER BY'],
                    ['WHERE', 'WHERE', 'WHERE'],
                    ['LIMIT', 'LIMIT', 'LIMIT'],
                ], 0),

            $this->qcm(17, 'Agrégation', 'medium',
                ['Quelle clause permet de filtrer les groupes après GROUP BY ?', 'ما الجملة التي تسمح بتصفية المجموعات بعد GROUP BY؟', 'Which clause filters groups after GROUP BY?'],
                [
                    ['HAVING', 'HAVING', 'HAVING'],
                    ['WHERE', 'WHERE', 'WHERE'],
                    ['ORDER BY', 'ORDER BY', 'ORDER BY'],
                    ['INSERT', 'INSERT', 'INSERT'],
                ], 0),

            $this->qcm(18, 'Transactions', 'hard',
                ['Quelle commande valide définitivement une transaction ?', 'ما الأمر الذي يؤكد المعاملة نهائيًا؟', 'Which command permanently commits a transaction?'],
                [
                    ['COMMIT', 'COMMIT', 'COMMIT'],
                    ['ROLLBACK', 'ROLLBACK', 'ROLLBACK'],
                    ['DELETE', 'DELETE', 'DELETE'],
                    ['CANCEL', 'CANCEL', 'CANCEL'],
                ], 0),

            $this->qcm(19, 'Transactions', 'hard',
                ['Quelle commande annule les modifications non validées d’une transaction ?', 'ما الأمر الذي يلغي التعديلات غير المؤكدة في المعاملة؟', 'Which command cancels uncommitted transaction changes?'],
                [
                    ['ROLLBACK', 'ROLLBACK', 'ROLLBACK'],
                    ['COMMIT', 'COMMIT', 'COMMIT'],
                    ['INSERT', 'INSERT', 'INSERT'],
                    ['GRANT', 'GRANT', 'GRANT'],
                ], 0),

            $this->qcm(20, 'Normalisation', 'hard',
                ['Quel est l’objectif principal de la normalisation ?', 'ما الهدف الرئيسي من التطبيع؟', 'What is the main purpose of normalization?'],
                [
                    ['Réduire les redondances et les anomalies', 'تقليل التكرار ومشاكل التحديث', 'Reduce redundancy and anomalies'],
                    ['Augmenter les doublons', 'زيادة التكرارات', 'Increase duplicates'],
                    ['Supprimer toutes les relations', 'حذف جميع العلاقات', 'Remove all relationships'],
                    ['Remplacer SQL', 'استبدال SQL', 'Replace SQL'],
                ], 0),

            // =========================
            // 7 VRAI / FAUX
            // =========================

            $this->tf(21, 'Clés', 'easy',
                ['Une clé primaire identifie chaque ligne de manière unique.', 'المفتاح الأساسي يميز كل سجل بشكل فريد.', 'A primary key uniquely identifies each row.'],
                true,
                ['Une clé primaire garantit l’identification unique de chaque enregistrement.', 'يضمن المفتاح الأساسي تمييز كل سجل بشكل فريد.', 'A primary key guarantees unique identification of each record.']),

            $this->tf(22, 'SQL', 'easy',
                ['La commande SELECT permet de supprimer une table.', 'يسمح الأمر SELECT بحذف جدول.', 'The SELECT command deletes a table.'],
                false,
                ['SELECT sert à consulter les données, pas à supprimer une table.', 'يستخدم SELECT لاسترجاع البيانات وليس لحذف جدول.', 'SELECT retrieves data; it does not delete a table.']),

            $this->tf(23, 'Relations', 'medium',
                ['Une clé étrangère peut référencer une clé primaire dans une autre table.', 'يمكن للمفتاح الخارجي الإشارة إلى مفتاح أساسي في جدول آخر.', 'A foreign key can reference a primary key in another table.'],
                true,
                ['La clé étrangère permet de maintenir les relations entre les tables.', 'يسمح المفتاح الخارجي بالحفاظ على العلاقات بين الجداول.', 'A foreign key helps maintain relationships between tables.']),

            $this->tf(24, 'SQL', 'easy',
                ['La commande INSERT INTO permet d’ajouter des données.', 'يسمح الأمر INSERT INTO بإضافة البيانات.', 'INSERT INTO adds data.'],
                true,
                ['INSERT INTO ajoute de nouveaux enregistrements dans une table.', 'يضيف INSERT INTO سجلات جديدة إلى جدول.', 'INSERT INTO adds new records to a table.']),

            $this->tf(25, 'Normalisation', 'medium',
                ['La normalisation cherche généralement à réduire la redondance des données.', 'يهدف التطبيع عادةً إلى تقليل تكرار البيانات.', 'Normalization generally aims to reduce data redundancy.'],
                true,
                ['La normalisation organise les données pour limiter les répétitions et les anomalies.', 'ينظم التطبيع البيانات للحد من التكرار ومشاكل التحديث.', 'Normalization organizes data to limit repetition and anomalies.']),

            $this->tf(26, 'Transactions', 'medium',
                ['ROLLBACK permet de valider une transaction.', 'يسمح ROLLBACK بتأكيد المعاملة.', 'ROLLBACK commits a transaction.'],
                false,
                ['ROLLBACK annule les modifications non validées ; COMMIT les valide.', 'يلغي ROLLBACK التعديلات غير المؤكدة، بينما يؤكدها COMMIT.', 'ROLLBACK cancels uncommitted changes; COMMIT saves them.']),

            $this->tf(27, 'Jointures', 'medium',
                ['INNER JOIN retourne uniquement les lignes correspondantes dans les deux tables.', 'يعرض INNER JOIN فقط السجلات المتطابقة في الجدولين.', 'INNER JOIN returns only matching rows from both tables.'],
                true,
                ['INNER JOIN conserve les lignes qui satisfont la condition de jointure dans les deux tables.', 'يحتفظ INNER JOIN بالسجلات التي تحقق شرط الربط في الجدولين.', 'INNER JOIN keeps rows matching the join condition in both tables.']),

            // =========================
            // 3 QUESTIONS OUVERTES
            // =========================

            $this->open(28, 'Modélisation', 'medium', 2,
                ['Expliquez la différence entre une clé primaire et une clé étrangère.', 'اشرح الفرق بين المفتاح الأساسي والمفتاح الخارجي.', 'Explain the difference between a primary key and a foreign key.'],
                ['La clé primaire identifie chaque ligne de manière unique dans une table. La clé étrangère référence une clé d’une autre table afin de créer une relation entre les tables.', 'المفتاح الأساسي يميز كل سجل بشكل فريد داخل الجدول. أما المفتاح الخارجي فيشير إلى مفتاح في جدول آخر لإنشاء علاقة بين الجداول.', 'A primary key uniquely identifies each row in a table. A foreign key references a key in another table to establish a relationship.']),

            $this->open(29, 'SQL', 'medium', 2.5,
                ['Expliquez la différence entre DELETE, DROP et TRUNCATE.', 'اشرح الفرق بين DELETE وDROP وTRUNCATE.', 'Explain the difference between DELETE, DROP, and TRUNCATE.'],
                ['DELETE supprime des lignes d’une table, éventuellement selon une condition WHERE. TRUNCATE vide généralement toutes les lignes d’une table. DROP supprime la structure de la table elle-même. Les détails peuvent varier selon le SGBD.', 'يحذف DELETE سجلات من جدول ويمكن استخدام شرط WHERE. أما TRUNCATE فيفرغ عادةً جميع سجلات الجدول. بينما يحذف DROP بنية الجدول نفسها. وقد تختلف التفاصيل حسب نظام إدارة قواعد البيانات.', 'DELETE removes rows from a table, optionally using a WHERE condition. TRUNCATE generally removes all rows. DROP removes the table structure itself. Details can vary by DBMS.']),

            $this->open(30, 'Normalisation', 'hard', 2,
                ['Expliquez le principe de la normalisation et donnez deux avantages.', 'اشرح مبدأ التطبيع واذكر فائدتين له.', 'Explain the principle of normalization and give two advantages.'],
                ['La normalisation consiste à organiser les données en tables liées selon des règles afin de limiter les redondances. Elle réduit les anomalies de mise à jour et améliore la cohérence des données.', 'يتمثل التطبيع في تنظيم البيانات داخل جداول مترابطة وفق قواعد لتقليل التكرار. وهو يقلل مشاكل التحديث ويحسن اتساق البيانات.', 'Normalization organizes data into related tables according to rules to limit redundancy. It reduces update anomalies and improves data consistency.']),
        ];

        foreach ($items as $item) {
            $question = Question::updateOrCreate(
                ['source_key' => 'bd-' . $item['id']],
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

        $this->command->info('30 questions Bases de données importées avec succès.');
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
