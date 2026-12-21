<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Question;
use App\Models\Choice;
use App\Models\Module;
use App\Models\User;

class DroitQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::findOrFail(7);
        $teacher = User::findOrFail(4);

        $questions = [
            // 20 QCM
            ['text'=>'Qu’est-ce que le droit ?','ar'=>'ما هو القانون؟','en'=>'What is law?','choices'=>[
                ['Un ensemble de règles qui organisent la société','مجموعة من القواعد التي تنظم المجتمع','A set of rules that organize society',true],
                ['Une application informatique','تطبيق معلوماتي','A software application',false],
                ['Un langage de programmation','لغة برمجة','A programming language',false],
                ['Un réseau social','شبكة اجتماعية','A social network',false],
            ]],
            ['text'=>'Quel est le rôle principal de la Constitution ?','ar'=>'ما الدور الرئيسي للدستور؟','en'=>'What is the main role of a constitution?','choices'=>[
                ['Organiser les pouvoirs et fixer les principes fondamentaux de l’État','تنظيم السلطات وتحديد المبادئ الأساسية للدولة','Organize powers and establish fundamental state principles',true],
                ['Créer les entreprises privées','إنشاء الشركات الخاصة','Create private companies',false],
                ['Remplacer tous les contrats','استبدال جميع العقود','Replace all contracts',false],
                ['Régler uniquement les conflits commerciaux','حل النزاعات التجارية فقط','Resolve only commercial disputes',false],
            ]],
            ['text'=>'Quelle institution vote les lois au Maroc ?','ar'=>'ما المؤسسة التي تصوت على القوانين في المغرب؟','en'=>'Which institution votes on laws in Morocco?','choices'=>[
                ['Le Parlement','البرلمان','Parliament',true],
                ['La commune uniquement','الجماعة فقط','The municipality only',false],
                ['La police','الشرطة','The police',false],
                ['La banque centrale','البنك المركزي','The central bank',false],
            ]],
            ['text'=>'Qu’est-ce qu’un contrat ?','ar'=>'ما هو العقد؟','en'=>'What is a contract?','choices'=>[
                ['Un accord de volontés produisant des effets juridiques','اتفاق إرادتين ينتج آثاراً قانونية','An agreement of wills producing legal effects',true],
                ['Une simple conversation sans engagement','محادثة عادية دون التزام','A simple conversation without commitment',false],
                ['Un document toujours facultatif','وثيقة اختيارية دائماً','An always optional document',false],
                ['Une décision informatique','قرار معلوماتي','A computer decision',false],
            ]],
            ['text'=>'Quel élément est essentiel à la formation d’un contrat ?','ar'=>'ما العنصر الأساسي لتكوين العقد؟','en'=>'Which element is essential to forming a contract?','choices'=>[
                ['Le consentement des parties','موافقة الأطراف','Consent of the parties',true],
                ['La couleur du document','لون الوثيقة','The document color',false],
                ['Le nombre de pages','عدد الصفحات','The number of pages',false],
                ['La présence d’un logo','وجود شعار','The presence of a logo',false],
            ]],
            ['text'=>'Que protège le droit d’auteur ?','ar'=>'ماذا يحمي حق المؤلف؟','en'=>'What does copyright protect?','choices'=>[
                ['Les œuvres originales de l’esprit','المصنفات الفكرية الأصلية','Original works of authorship',true],
                ['Les bâtiments uniquement','المباني فقط','Buildings only',false],
                ['Les routes publiques','الطرق العامة','Public roads',false],
                ['Les prix des produits','أسعار المنتجات','Product prices',false],
            ]],
            ['text'=>'Qu’est-ce qu’une personne morale ?','ar'=>'ما هو الشخص الاعتباري؟','en'=>'What is a legal person?','choices'=>[
                ['Une entité reconnue par le droit comme sujet de droits et obligations','كيان يعترف به القانون كصاحب حقوق والتزامات','An entity recognized by law as having rights and obligations',true],
                ['Une personne sans identité','شخص بلا هوية','A person without identity',false],
                ['Un objet matériel','شيء مادي','A physical object',false],
                ['Un document administratif','وثيقة إدارية','An administrative document',false],
            ]],
            ['text'=>'Quel droit protège les données personnelles au Maroc ?','ar'=>'أي قانون يحمي البيانات الشخصية في المغرب؟','en'=>'Which law protects personal data in Morocco?','choices'=>[
                ['La loi 09-08','القانون 09-08','Law 09-08',true],
                ['La loi 01-00','القانون 01-00','Law 01-00',false],
                ['La loi 12-90','القانون 12-90','Law 12-90',false],
                ['La loi 05-20','القانون 05-20','Law 05-20',false],
            ]],
            ['text'=>'Quel organisme marocain veille à la protection des données personnelles ?','ar'=>'ما الهيئة المغربية المكلفة بحماية البيانات الشخصية؟','en'=>'Which Moroccan body oversees personal data protection?','choices'=>[
                ['CNDP','اللجنة الوطنية لمراقبة حماية المعطيات ذات الطابع الشخصي','CNDP',true],
                ['OMPIC uniquement','المكتب المغربي للملكية الصناعية والتجارية فقط','OMPIC only',false],
                ['Banque centrale','البنك المركزي','Central bank',false],
                ['Conseil communal','المجلس الجماعي','Municipal council',false],
            ]],
            ['text'=>'Que signifie RGPD ?','ar'=>'ماذا تعني RGPD؟','en'=>'What does GDPR mean?','choices'=>[
                ['Règlement général sur la protection des données','اللائحة العامة لحماية البيانات','General Data Protection Regulation',true],
                ['Réseau général des plateformes digitales','الشبكة العامة للمنصات الرقمية','General Digital Platform Network',false],
                ['Règle de gestion des projets','قاعدة إدارة المشاريع','Project Management Rule',false],
                ['Registre général des personnes','السجل العام للأشخاص','General Register of Persons',false],
            ]],
            ['text'=>'Qu’est-ce que la responsabilité civile ?','ar'=>'ما هي المسؤولية المدنية؟','en'=>'What is civil liability?','choices'=>[
                ['L’obligation de réparer un dommage causé à autrui','الالتزام بتعويض الضرر الذي لحق بالغير','The obligation to compensate harm caused to another',true],
                ['Une sanction sportive','عقوبة رياضية','A sports penalty',false],
                ['Une règle de programmation','قاعدة برمجة','A programming rule',false],
                ['Un impôt uniquement','ضريبة فقط','A tax only',false],
            ]],
            ['text'=>'Quel est le but du droit pénal ?','ar'=>'ما هدف القانون الجنائي؟','en'=>'What is the purpose of criminal law?','choices'=>[
                ['Définir les infractions et les sanctions','تحديد الجرائم والعقوبات','Define offenses and penalties',true],
                ['Organiser les loisirs','تنظيم الترفيه','Organize leisure activities',false],
                ['Créer des logiciels','إنشاء البرامج','Create software',false],
                ['Fixer les prix commerciaux','تحديد الأسعار التجارية','Set commercial prices',false],
            ]],
            ['text'=>'Qu’est-ce qu’une infraction ?','ar'=>'ما هي المخالفة أو الجريمة؟','en'=>'What is an offense?','choices'=>[
                ['Un comportement interdit par la loi et sanctionné','سلوك يمنعه القانون ويعاقب عليه','Conduct prohibited and sanctioned by law',true],
                ['Une activité toujours autorisée','نشاط مسموح به دائماً','An always permitted activity',false],
                ['Un accord commercial','اتفاق تجاري','A commercial agreement',false],
                ['Une simple opinion','رأي شخصي','A personal opinion',false],
            ]],
            ['text'=>'Quel est le rôle d’un tribunal ?','ar'=>'ما دور المحكمة؟','en'=>'What is the role of a court?','choices'=>[
                ['Rendre la justice et trancher les litiges','تحقيق العدالة والفصل في النزاعات','Administer justice and resolve disputes',true],
                ['Créer des logiciels','إنشاء البرامج','Create software',false],
                ['Vendre des produits','بيع المنتجات','Sell products',false],
                ['Gérer les réseaux informatiques','إدارة الشبكات المعلوماتية','Manage computer networks',false],
            ]],
            ['text'=>'Qu’est-ce que la propriété intellectuelle ?','ar'=>'ما هي الملكية الفكرية؟','en'=>'What is intellectual property?','choices'=>[
                ['Les droits sur les créations de l’esprit','الحقوق المتعلقة بالإبداعات الفكرية','Rights over creations of the mind',true],
                ['La propriété des bâtiments uniquement','ملكية المباني فقط','Ownership of buildings only',false],
                ['La possession d’un véhicule','امتلاك مركبة','Ownership of a vehicle',false],
                ['Un droit de circulation','حق التنقل','A right of movement',false],
            ]],
            ['text'=>'Que signifie la signature électronique ?','ar'=>'ماذا تعني التوقيعات الإلكترونية؟','en'=>'What does an electronic signature mean?','choices'=>[
                ['Un procédé électronique permettant d’identifier le signataire et de manifester son accord','وسيلة إلكترونية لتحديد هوية الموقع والتعبير عن موافقته','An electronic process identifying the signer and expressing agreement',true],
                ['Une simple image décorative','صورة للزينة فقط','A decorative image only',false],
                ['Un mot de passe sans autre fonction','كلمة مرور دون وظيفة أخرى','A password with no other function',false],
                ['Un fichier vidéo','ملف فيديو','A video file',false],
            ]],
            ['text'=>'Quel est le rôle d’un avocat ?','ar'=>'ما دور المحامي؟','en'=>'What is the role of a lawyer?','choices'=>[
                ['Conseiller et défendre les intérêts de ses clients','تقديم الاستشارة والدفاع عن مصالح موكليه','Advise and defend clients’ interests',true],
                ['Rendre les jugements','إصدار الأحكام','Issue judgments',false],
                ['Voter les lois','التصويت على القوانين','Vote on laws',false],
                ['Gérer les élections','إدارة الانتخابات','Manage elections',false],
            ]],
            ['text'=>'Qu’est-ce qu’un litige ?','ar'=>'ما هو النزاع؟','en'=>'What is a dispute?','choices'=>[
                ['Un désaccord entre plusieurs parties','خلاف بين عدة أطراف','A disagreement between parties',true],
                ['Un accord définitif','اتفاق نهائي','A final agreement',false],
                ['Une loi nouvelle','قانون جديد','A new law',false],
                ['Un document comptable','وثيقة محاسبية','An accounting document',false],
            ]],
            ['text'=>'Quel est le but du droit du travail ?','ar'=>'ما هدف قانون الشغل؟','en'=>'What is the purpose of labor law?','choices'=>[
                ['Encadrer les relations entre employeurs et salariés','تنظيم العلاقات بين المشغلين والأجراء','Regulate relations between employers and employees',true],
                ['Régler les réseaux','إصلاح الشبكات','Manage networks',false],
                ['Créer des bases de données','إنشاء قواعد بيانات','Create databases',false],
                ['Organiser les transports uniquement','تنظيم النقل فقط','Organize transport only',false],
            ]],
            ['text'=>'Quel document formalise généralement la relation de travail ?','ar'=>'ما الوثيقة التي تنظم عادة علاقة العمل؟','en'=>'Which document generally formalizes an employment relationship?','choices'=>[
                ['Contrat de travail','عقد العمل','Employment contract',true],
                ['Facture personnelle','فاتورة شخصية','Personal invoice',false],
                ['Carte de bibliothèque','بطاقة المكتبة','Library card',false],
                ['Certificat sportif','شهادة رياضية','Sports certificate',false],
            ]],

            // 7 Vrai/Faux
            ['type'=>'true_false','text'=>'La Constitution est une norme fondamentale de l’État.','ar'=>'الدستور قاعدة أساسية للدولة.','en'=>'The Constitution is a fundamental rule of the state.','answer'=>true],
            ['type'=>'true_false','text'=>'Le droit d’auteur protège les œuvres originales.','ar'=>'يحمي حق المؤلف الأعمال الأصلية.','en'=>'Copyright protects original works.','answer'=>true],
            ['type'=>'true_false','text'=>'La loi 09-08 concerne la protection des données personnelles au Maroc.','ar'=>'يتعلق القانون 09-08 بحماية البيانات الشخصية في المغرب.','en'=>'Law 09-08 concerns personal data protection in Morocco.','answer'=>true],
            ['type'=>'true_false','text'=>'Un contrat peut créer des obligations juridiques.','ar'=>'يمكن للعقد أن ينشئ التزامات قانونية.','en'=>'A contract can create legal obligations.','answer'=>true],
            ['type'=>'true_false','text'=>'La responsabilité civile vise notamment la réparation du dommage.','ar'=>'تهدف المسؤولية المدنية، من بين أمور أخرى، إلى تعويض الضرر.','en'=>'Civil liability notably aims to compensate for harm.','answer'=>true],
            ['type'=>'true_false','text'=>'Le droit pénal définit les infractions et les sanctions.','ar'=>'يحدد القانون الجنائي الجرائم والعقوبات.','en'=>'Criminal law defines offenses and penalties.','answer'=>true],
            ['type'=>'true_false','text'=>'Une personne morale ne peut jamais posséder de droits.','ar'=>'لا يمكن للشخص الاعتباري امتلاك حقوق أبداً.','en'=>'A legal person can never hold rights.','answer'=>false],

            // 3 questions ouvertes
            ['type'=>'open','text'=>'Expliquez la différence entre le droit public et le droit privé.','ar'=>'اشرح الفرق بين القانون العام والقانون الخاص.','en'=>'Explain the difference between public law and private law.','answer'=>[
                'fr'=>'Le droit public régit l’organisation de l’État et ses relations avec les personnes. Le droit privé régit principalement les relations entre personnes privées.',
                'ar'=>'ينظم القانون العام شؤون الدولة وعلاقاتها بالأفراد، بينما ينظم القانون الخاص أساساً العلاقات بين الأشخاص الخواص.',
                'en'=>'Public law governs the organization of the state and its relations with individuals. Private law mainly governs relations between private persons.'
            ]],
            ['type'=>'open','text'=>'Expliquez le rôle de la loi 09-08 dans la protection des données personnelles au Maroc.','ar'=>'اشرح دور القانون 09-08 في حماية البيانات الشخصية بالمغرب.','en'=>'Explain the role of Law 09-08 in personal data protection in Morocco.','answer'=>[
                'fr'=>'La loi 09-08 encadre le traitement des données personnelles, protège la vie privée et prévoit des obligations pour les responsables de traitement.',
                'ar'=>'ينظم القانون 09-08 معالجة البيانات الشخصية ويحمي الحياة الخاصة ويفرض التزامات على المسؤولين عن المعالجة.',
                'en'=>'Law 09-08 regulates personal data processing, protects privacy, and establishes obligations for data controllers.'
            ]],
            ['type'=>'open','text'=>'Définissez un contrat et citez deux conditions importantes de sa validité.','ar'=>'عرّف العقد واذكر شرطين مهمين من شروط صحته.','en'=>'Define a contract and give two important conditions for its validity.','answer'=>[
                'fr'=>'Un contrat est un accord de volontés produisant des effets juridiques. Parmi les conditions importantes figurent le consentement libre et éclairé et la capacité juridique des parties.',
                'ar'=>'العقد اتفاق إرادات ينتج آثاراً قانونية. ومن شروط صحته الموافقة الحرة والمستنيرة والأهلية القانونية للأطراف.',
                'en'=>'A contract is an agreement of wills producing legal effects. Important conditions include free and informed consent and the legal capacity of the parties.'
            ]],
        ];

        DB::transaction(function () use ($questions, $module, $teacher) {
            foreach ($questions as $index => $data) {
                $type = $data['type'] ?? 'qcm';

                $question = Question::updateOrCreate(
                    ['source_key' => 'droit-' . ($index + 1)],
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

        $this->command->info('30 questions Droit importées avec succès.');
    }
}
