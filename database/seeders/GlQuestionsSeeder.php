<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Question;
use App\Models\Choice;
use App\Models\Module;
use App\Models\User;

class GlQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::findOrFail(6);
        $teacher = User::findOrFail(8);

        $questions = [
            // 20 QCM
            ['text'=>'Que signifie UML ?','ar'=>'ماذا تعني UML؟','en'=>'What does UML mean?','choices'=>[
                ['Unified Modeling Language','لغة النمذجة الموحدة','Unified Modeling Language',true],
                ['Universal Machine Language','لغة الآلة العالمية','Universal Machine Language',false],
                ['User Management Logic','منطق إدارة المستخدمين','User Management Logic',false],
                ['Unified Modern Logic','المنطق الحديث الموحد','Unified Modern Logic',false],
            ]],
            ['text'=>'Quel diagramme UML représente les interactions entre acteurs et système ?','ar'=>'أي مخطط UML يمثل التفاعلات بين الممثلين والنظام؟','en'=>'Which UML diagram represents interactions between actors and the system?','choices'=>[
                ['Diagramme de cas d’utilisation','مخطط حالات الاستخدام','Use case diagram',true],
                ['Diagramme de classes','مخطط الأصناف','Class diagram',false],
                ['Diagramme de composants','مخطط المكونات','Component diagram',false],
                ['Diagramme de déploiement','مخطط النشر','Deployment diagram',false],
            ]],
            ['text'=>'Quel diagramme représente la structure statique d’un système ?','ar'=>'أي مخطط يمثل البنية الثابتة للنظام؟','en'=>'Which diagram represents the static structure of a system?','choices'=>[
                ['Diagramme de classes','مخطط الأصناف','Class diagram',true],
                ['Diagramme de séquence','مخطط التسلسل','Sequence diagram',false],
                ['Diagramme d’activité','مخطط الأنشطة','Activity diagram',false],
                ['Diagramme d’états','مخطط الحالات','State diagram',false],
            ]],
            ['text'=>'Que représente un acteur dans un diagramme de cas d’utilisation ?','ar'=>'ماذا يمثل الممثل في مخطط حالات الاستخدام؟','en'=>'What does an actor represent in a use case diagram?','choices'=>[
                ['Une entité externe qui interagit avec le système','كيان خارجي يتفاعل مع النظام','An external entity interacting with the system',true],
                ['Une table de base de données','جدول قاعدة بيانات','A database table',false],
                ['Une classe interne uniquement','صنف داخلي فقط','An internal class only',false],
                ['Un fichier source','ملف مصدر','A source file',false],
            ]],
            ['text'=>'Quel principe signifie qu’une classe doit avoir une seule responsabilité ?','ar'=>'أي مبدأ يعني أن الصنف يجب أن تكون له مسؤولية واحدة؟','en'=>'Which principle says a class should have only one responsibility?','choices'=>[
                ['Single Responsibility Principle','مبدأ المسؤولية الواحدة','Single Responsibility Principle',true],
                ['Open/Closed Principle','مبدأ الانفتاح والإغلاق','Open/Closed Principle',false],
                ['Dependency Inversion','عكس الاعتماديات','Dependency Inversion',false],
                ['Interface Segregation','فصل الواجهات','Interface Segregation',false],
            ]],
            ['text'=>'Que signifie MVC ?','ar'=>'ماذا تعني MVC؟','en'=>'What does MVC mean?','choices'=>[
                ['Model View Controller','النموذج والعرض والمتحكم','Model View Controller',true],
                ['Main Virtual Code','الشفرة الافتراضية الرئيسية','Main Virtual Code',false],
                ['Module Version Control','التحكم في إصدار الوحدات','Module Version Control',false],
                ['Multiple View Classes','أصناف عرض متعددة','Multiple View Classes',false],
            ]],
            ['text'=>'Quel est le rôle principal de Git ?','ar'=>'ما الدور الرئيسي لـ Git؟','en'=>'What is the main role of Git?','choices'=>[
                ['Gérer les versions du code source','إدارة إصدارات الشفرة المصدرية','Manage source code versions',true],
                ['Créer des bases de données','إنشاء قواعد البيانات','Create databases',false],
                ['Compiler les images','ترجمة الصور','Compile images',false],
                ['Héberger les serveurs','استضافة الخوادم','Host servers',false],
            ]],
            ['text'=>'Que représente un sprint dans Scrum ?','ar'=>'ماذا تمثل Sprint في Scrum؟','en'=>'What is a sprint in Scrum?','choices'=>[
                ['Une période de travail limitée dans le temps','فترة عمل محددة المدة','A time-boxed work period',true],
                ['Une réunion annuelle','اجتماع سنوي','An annual meeting',false],
                ['Une phase de maintenance uniquement','مرحلة صيانة فقط','A maintenance-only phase',false],
                ['Un langage de programmation','لغة برمجة','A programming language',false],
            ]],
            ['text'=>'Qui est responsable de maximiser la valeur du produit dans Scrum ?','ar'=>'من المسؤول عن تعظيم قيمة المنتج في Scrum؟','en'=>'Who is responsible for maximizing product value in Scrum?','choices'=>[
                ['Product Owner','مالك المنتج','Product Owner',true],
                ['Développeur uniquement','المطور فقط','Developer only',false],
                ['Client technique','العميل التقني','Technical client',false],
                ['Administrateur réseau','مسؤول الشبكة','Network administrator',false],
            ]],
            ['text'=>'Quel diagramme UML montre les messages échangés dans le temps ?','ar'=>'أي مخطط UML يعرض الرسائل المتبادلة مع مرور الوقت؟','en'=>'Which UML diagram shows messages exchanged over time?','choices'=>[
                ['Diagramme de séquence','مخطط التسلسل','Sequence diagram',true],
                ['Diagramme de classes','مخطط الأصناف','Class diagram',false],
                ['Diagramme de composants','مخطط المكونات','Component diagram',false],
                ['Diagramme de déploiement','مخطط النشر','Deployment diagram',false],
            ]],
            ['text'=>'Quel test vérifie une petite unité de code ?','ar'=>'أي اختبار يتحقق من وحدة صغيرة من الشفرة؟','en'=>'Which test checks a small unit of code?','choices'=>[
                ['Test unitaire','اختبار الوحدة','Unit test',true],
                ['Test de charge','اختبار التحميل','Load test',false],
                ['Test d’acceptation','اختبار القبول','Acceptance test',false],
                ['Test système','اختبار النظام','System test',false],
            ]],
            ['text'=>'Quel est le but principal du refactoring ?','ar'=>'ما الهدف الرئيسي من إعادة هيكلة الشفرة؟','en'=>'What is the main goal of refactoring?','choices'=>[
                ['Améliorer la structure du code sans changer son comportement','تحسين بنية الشفرة دون تغيير سلوكها','Improve code structure without changing behavior',true],
                ['Supprimer tous les tests','حذف جميع الاختبارات','Delete all tests',false],
                ['Changer le langage','تغيير اللغة','Change the language',false],
                ['Augmenter les erreurs','زيادة الأخطاء','Increase errors',false],
            ]],
            ['text'=>'Que signifie CI/CD ?','ar'=>'ماذا تعني CI/CD؟','en'=>'What does CI/CD mean?','choices'=>[
                ['Intégration continue et livraison/déploiement continu','التكامل المستمر والتسليم أو النشر المستمر','Continuous Integration and Continuous Delivery/Deployment',true],
                ['Code interne et conception directe','الشفرة الداخلية والتصميم المباشر','Internal Code and Direct Design',false],
                ['Contrôle informatique et données','التحكم المعلوماتي والبيانات','Computer Control and Data',false],
                ['Création instantanée de documents','إنشاء المستندات فوراً','Instant Document Creation',false],
            ]],
            ['text'=>'Quel modèle de développement suit des étapes successives ?','ar'=>'أي نموذج تطوير يتبع مراحل متتالية؟','en'=>'Which development model follows sequential stages?','choices'=>[
                ['Modèle en cascade','النموذج الشلالي','Waterfall model',true],
                ['Scrum','سكروم','Scrum',false],
                ['Kanban','كانبان','Kanban',false],
                ['Prototype évolutif uniquement','النموذج الأولي المتطور فقط','Evolutionary prototyping only',false],
            ]],
            ['text'=>'Quel diagramme représente le flux des activités ?','ar'=>'أي مخطط يمثل تدفق الأنشطة؟','en'=>'Which diagram represents the flow of activities?','choices'=>[
                ['Diagramme d’activité','مخطط الأنشطة','Activity diagram',true],
                ['Diagramme de classes','مخطط الأصناف','Class diagram',false],
                ['Diagramme d’objets','مخطط الكائنات','Object diagram',false],
                ['Diagramme de composants','مخطط المكونات','Component diagram',false],
            ]],
            ['text'=>'Que signifie encapsulation en programmation orientée objet ?','ar'=>'ماذا يعني التغليف في البرمجة كائنية التوجه؟','en'=>'What does encapsulation mean in object-oriented programming?','choices'=>[
                ['Regrouper les données et contrôler leur accès','تجميع البيانات والتحكم في الوصول إليها','Bundle data and control access to it',true],
                ['Supprimer les classes','حذف الأصناف','Delete classes',false],
                ['Créer plusieurs bases','إنشاء قواعد متعددة','Create multiple databases',false],
                ['Exécuter le réseau','تشغيل الشبكة','Run the network',false],
            ]],
            ['text'=>'Quel outil est utilisé pour suivre les tâches dans un projet Agile ?','ar'=>'ما الأداة المستخدمة لتتبع المهام في مشروع Agile؟','en'=>'Which tool is used to track tasks in an Agile project?','choices'=>[
                ['Tableau Kanban','لوحة كانبان','Kanban board',true],
                ['Compilateur','المترجم','Compiler',false],
                ['Routeur','الموجّه','Router',false],
                ['Système DNS','نظام DNS','DNS system',false],
            ]],
            ['text'=>'Quel est le rôle du cahier des charges ?','ar'=>'ما دور دفتر التحملات؟','en'=>'What is the role of a requirements specification?','choices'=>[
                ['Décrire les besoins et contraintes du projet','وصف احتياجات المشروع وقيوده','Describe project needs and constraints',true],
                ['Stocker les mots de passe','تخزين كلمات المرور','Store passwords',false],
                ['Compiler le code','ترجمة الشفرة','Compile code',false],
                ['Remplacer les tests','استبدال الاختبارات','Replace tests',false],
            ]],
            ['text'=>'Que représente l’héritage en POO ?','ar'=>'ماذا يمثل الوراثة في البرمجة كائنية التوجه؟','en'=>'What does inheritance represent in OOP?','choices'=>[
                ['Une classe peut hériter des propriétés et méthodes d’une autre','يمكن للصنف أن يرث الخصائص والطرق من صنف آخر','A class can inherit properties and methods from another',true],
                ['Un objet devient une base de données','يصبح الكائن قاعدة بيانات','An object becomes a database',false],
                ['Une méthode supprime une classe','تحذف الطريقة صنفاً','A method deletes a class',false],
                ['Une variable devient globale','يصبح المتغير عاماً','A variable becomes global',false],
            ]],
            ['text'=>'Quel est l’objectif de la maintenance corrective ?','ar'=>'ما هدف الصيانة التصحيحية؟','en'=>'What is the goal of corrective maintenance?','choices'=>[
                ['Corriger les défauts et anomalies','تصحيح العيوب والأخطاء','Fix defects and anomalies',true],
                ['Ajouter uniquement des couleurs','إضافة الألوان فقط','Only add colors',false],
                ['Changer le matériel réseau','تغيير معدات الشبكة','Change network hardware',false],
                ['Supprimer la documentation','حذف الوثائق','Delete documentation',false],
            ]],

            // 7 Vrai/Faux
            ['type'=>'true_false','text'=>'UML est un langage de modélisation.','ar'=>'UML لغة نمذجة.','en'=>'UML is a modeling language.','answer'=>true],
            ['type'=>'true_false','text'=>'Le diagramme de classes décrit la structure statique.','ar'=>'يصف مخطط الأصناف البنية الثابتة.','en'=>'A class diagram describes static structure.','answer'=>true],
            ['type'=>'true_false','text'=>'Git est un système de gestion de versions.','ar'=>'Git نظام لإدارة الإصدارات.','en'=>'Git is a version control system.','answer'=>true],
            ['type'=>'true_false','text'=>'Scrum est une méthode de gestion de projet traditionnelle en cascade.','ar'=>'Scrum طريقة تقليدية لإدارة المشاريع تعتمد على النموذج الشلالي.','en'=>'Scrum is a traditional waterfall project management method.','answer'=>false],
            ['type'=>'true_false','text'=>'Les tests unitaires vérifient des unités de code isolées.','ar'=>'تتحقق اختبارات الوحدة من أجزاء مستقلة من الشفرة.','en'=>'Unit tests check isolated units of code.','answer'=>true],
            ['type'=>'true_false','text'=>'Le refactoring doit nécessairement changer le comportement du programme.','ar'=>'يجب أن تغير إعادة الهيكلة سلوك البرنامج بالضرورة.','en'=>'Refactoring must necessarily change program behavior.','answer'=>false],
            ['type'=>'true_false','text'=>'Le Product Owner est un rôle de Scrum.','ar'=>'مالك المنتج دور في Scrum.','en'=>'Product Owner is a Scrum role.','answer'=>true],

            // 3 questions ouvertes
            ['type'=>'open','text'=>'Expliquez les principales différences entre Scrum et le modèle en cascade.','ar'=>'اشرح الاختلافات الرئيسية بين Scrum والنموذج الشلالي.','en'=>'Explain the main differences between Scrum and the Waterfall model.','answer'=>[
                'fr'=>'Scrum est itératif et incrémental, avec des cycles courts et des retours réguliers. Le modèle en cascade suit des phases successives planifiées.',
                'ar'=>'Scrum منهج تكراري وتدريجي يعتمد على دورات قصيرة وتغذية راجعة منتظمة، بينما يتبع النموذج الشلالي مراحل متتابعة ومخططة.',
                'en'=>'Scrum is iterative and incremental, using short cycles and regular feedback. Waterfall follows sequential planned phases.'
            ]],
            ['type'=>'open','text'=>'Expliquez le rôle du diagramme de classes UML.','ar'=>'اشرح دور مخطط الأصناف UML.','en'=>'Explain the role of a UML class diagram.','answer'=>[
                'fr'=>'Il représente les classes, leurs attributs, leurs méthodes et les relations entre elles.',
                'ar'=>'يمثل الأصناف وخصائصها وطرقها والعلاقات بينها.',
                'en'=>'It represents classes, their attributes, methods, and relationships.'
            ]],
            ['type'=>'open','text'=>'Définissez les tests unitaires et expliquez leur importance.','ar'=>'عرّف اختبارات الوحدة واشرح أهميتها.','en'=>'Define unit tests and explain their importance.','answer'=>[
                'fr'=>'Les tests unitaires vérifient séparément de petites unités de code afin de détecter rapidement les erreurs et de faciliter les modifications.',
                'ar'=>'تتحقق اختبارات الوحدة من أجزاء صغيرة من الشفرة بشكل منفصل لاكتشاف الأخطاء مبكراً وتسهيل التعديلات.',
                'en'=>'Unit tests verify small pieces of code independently to detect errors early and make changes safer.'
            ]],
        ];

        DB::transaction(function () use ($questions, $module, $teacher) {
            foreach ($questions as $index => $data) {
                $type = $data['type'] ?? 'qcm';

                $question = Question::updateOrCreate(
                    ['source_key' => 'gl-' . ($index + 1)],
                    [
                        'module_id' => $module->id,
                        'teacher_id' => $teacher->id,
                        'type' => $type,
                        'text' => $data['text'],
                        'points' => $type === 'open' ? 2 : 0.5,
                        'text_translations' => [
                            'fr'=>$data['text'],
                            'ar'=>$data['ar'],
                            'en'=>$data['en'],
                        ],
                        'model_answer_translations' => is_array($data['answer'] ?? null) ? $data['answer'] : null,
                    ]
                );

                $question->choices()->delete();

                if ($type === 'qcm') {
                    foreach ($data['choices'] as $choice) {
                        Choice::create([
                            'question_id'=>$question->id,
                            'text'=>$choice[0],
                            'is_correct'=>$choice[3],
                            'text_translations'=>[
                                'fr'=>$choice[0],
                                'ar'=>$choice[1],
                                'en'=>$choice[2],
                            ],
                        ]);
                    }
                } elseif ($type === 'true_false') {
                    foreach ([
                        ['Vrai','صحيح','True',true],
                        ['Faux','خطأ','False',false],
                    ] as $choice) {
                        Choice::create([
                            'question_id'=>$question->id,
                            'text'=>$choice[0],
                            'is_correct'=>$choice[3] === $data['answer'],
                            'text_translations'=>[
                                'fr'=>$choice[0],
                                'ar'=>$choice[1],
                                'en'=>$choice[2],
                            ],
                        ]);
                    }
                }
            }
        });

        $this->command->info('30 questions Génie logiciel importées avec succès.');
    }
}
