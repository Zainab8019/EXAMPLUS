<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Choice;
use App\Models\Module;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReseauQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $module = Module::findOrFail(5);
        $teacher = User::findOrFail(9);

        $questions = [
            // 20 QCM
            [
                'text' => 'Que signifie LAN ?',
                'ar' => 'ماذا تعني LAN؟',
                'en' => 'What does LAN mean?',
                'choices' => [
                    ['Local Area Network', 'شبكة محلية', 'Local Area Network', true],
                    ['Large Access Node', 'عقدة وصول كبيرة', 'Large Access Node', false],
                    ['Long Area Number', 'رقم منطقة طويل', 'Long Area Number', false],
                    ['Local Access Name', 'اسم وصول محلي', 'Local Access Name', false],
                ],
            ],
            [
                'text' => 'Quel équipement permet de connecter plusieurs réseaux ?',
                'ar' => 'ما الجهاز الذي يسمح بربط عدة شبكات؟',
                'en' => 'Which device connects multiple networks?',
                'choices' => [
                    ['Routeur', 'الموجّه', 'Router', true],
                    ['Clavier', 'لوحة المفاتيح', 'Keyboard', false],
                    ['Écran', 'الشاشة', 'Screen', false],
                    ['Imprimante', 'الطابعة', 'Printer', false],
                ],
            ],
            [
                'text' => 'Quel protocole permet de consulter des pages Web ?',
                'ar' => 'ما البروتوكول المستخدم لتصفح صفحات الويب؟',
                'en' => 'Which protocol is used to access web pages?',
                'choices' => [
                    ['HTTP', 'HTTP', 'HTTP', true],
                    ['FTP', 'FTP', 'FTP', false],
                    ['SMTP', 'SMTP', 'SMTP', false],
                    ['DHCP', 'DHCP', 'DHCP', false],
                ],
            ],
            [
                'text' => 'Quelle est la fonction principale du DNS ?',
                'ar' => 'ما الوظيفة الرئيسية لنظام DNS؟',
                'en' => 'What is the main function of DNS?',
                'choices' => [
                    ['Traduire les noms de domaine en adresses IP', 'تحويل أسماء النطاقات إلى عناوين IP', 'Translate domain names into IP addresses', true],
                    ['Chiffrer les fichiers', 'تشفير الملفات', 'Encrypt files', false],
                    ['Créer des comptes', 'إنشاء الحسابات', 'Create accounts', false],
                    ['Gérer les imprimantes', 'إدارة الطابعات', 'Manage printers', false],
                ],
            ],
            [
                'text' => 'Combien de couches possède le modèle OSI ?',
                'ar' => 'كم عدد طبقات نموذج OSI؟',
                'en' => 'How many layers does the OSI model have?',
                'choices' => [
                    ['7', '7', '7', true],
                    ['4', '4', '4', false],
                    ['5', '5', '5', false],
                    ['6', '6', '6', false],
                ],
            ],
            [
                'text' => 'Quel protocole attribue automatiquement une adresse IP ?',
                'ar' => 'ما البروتوكول الذي يوزع عناوين IP تلقائياً؟',
                'en' => 'Which protocol automatically assigns IP addresses?',
                'choices' => [
                    ['DHCP', 'DHCP', 'DHCP', true],
                    ['HTTP', 'HTTP', 'HTTP', false],
                    ['FTP', 'FTP', 'FTP', false],
                    ['SMTP', 'SMTP', 'SMTP', false],
                ],
            ],
            [
                'text' => 'Quelle adresse identifie une machine sur un réseau IP ?',
                'ar' => 'ما العنوان الذي يحدد جهازاً في شبكة IP؟',
                'en' => 'Which address identifies a device on an IP network?',
                'choices' => [
                    ['Adresse IP', 'عنوان IP', 'IP address', true],
                    ['Adresse e-mail', 'عنوان البريد الإلكتروني', 'Email address', false],
                    ['Nom de fichier', 'اسم الملف', 'File name', false],
                    ['Adresse postale', 'العنوان البريدي', 'Postal address', false],
                ],
            ],
            [
                'text' => 'Quel équipement relie les appareils dans un réseau local ?',
                'ar' => 'ما الجهاز الذي يربط الأجهزة داخل شبكة محلية؟',
                'en' => 'Which device connects devices in a local network?',
                'choices' => [
                    ['Switch', 'المبدّل', 'Switch', true],
                    ['Scanner', 'الماسح الضوئي', 'Scanner', false],
                    ['Modem uniquement', 'المودم فقط', 'Modem only', false],
                    ['Projecteur', 'جهاز العرض', 'Projector', false],
                ],
            ],
            [
                'text' => 'Quel protocole est utilisé pour envoyer des e-mails ?',
                'ar' => 'ما البروتوكول المستخدم لإرسال البريد الإلكتروني؟',
                'en' => 'Which protocol is used to send emails?',
                'choices' => [
                    ['SMTP', 'SMTP', 'SMTP', true],
                    ['HTTP', 'HTTP', 'HTTP', false],
                    ['DHCP', 'DHCP', 'DHCP', false],
                    ['ARP', 'ARP', 'ARP', false],
                ],
            ],
            [
                'text' => 'Quelle couche OSI est responsable du routage ?',
                'ar' => 'أي طبقة في نموذج OSI مسؤولة عن التوجيه؟',
                'en' => 'Which OSI layer is responsible for routing?',
                'choices' => [
                    ['Couche réseau', 'طبقة الشبكة', 'Network layer', true],
                    ['Couche physique', 'الطبقة الفيزيائية', 'Physical layer', false],
                    ['Couche session', 'طبقة الجلسة', 'Session layer', false],
                    ['Couche présentation', 'طبقة العرض', 'Presentation layer', false],
                ],
            ],
            [
                'text' => 'Quel protocole assure une transmission fiable des données ?',
                'ar' => 'ما البروتوكول الذي يضمن نقل البيانات بشكل موثوق؟',
                'en' => 'Which protocol provides reliable data transmission?',
                'choices' => [
                    ['TCP', 'TCP', 'TCP', true],
                    ['UDP', 'UDP', 'UDP', false],
                    ['IP uniquement', 'IP فقط', 'IP only', false],
                    ['ARP', 'ARP', 'ARP', false],
                ],
            ],
            [
                'text' => 'Quel protocole est généralement plus rapide mais sans garantie de livraison ?',
                'ar' => 'ما البروتوكول الأسرع عادةً دون ضمان وصول البيانات؟',
                'en' => 'Which protocol is generally faster but does not guarantee delivery?',
                'choices' => [
                    ['UDP', 'UDP', 'UDP', true],
                    ['TCP', 'TCP', 'TCP', false],
                    ['HTTPS', 'HTTPS', 'HTTPS', false],
                    ['SMTP', 'SMTP', 'SMTP', false],
                ],
            ],
            [
                'text' => 'Que signifie l’adresse MAC ?',
                'ar' => 'ماذا يعني عنوان MAC؟',
                'en' => 'What does a MAC address identify?',
                'choices' => [
                    ['Une interface réseau', 'واجهة الشبكة', 'A network interface', true],
                    ['Un site Web', 'موقع ويب', 'A website', false],
                    ['Un utilisateur uniquement', 'مستخدماً فقط', 'A user only', false],
                    ['Un fichier', 'ملفاً', 'A file', false],
                ],
            ],
            [
                'text' => 'Quel protocole permet le transfert de fichiers ?',
                'ar' => 'ما البروتوكول الذي يسمح بنقل الملفات؟',
                'en' => 'Which protocol allows file transfer?',
                'choices' => [
                    ['FTP', 'FTP', 'FTP', true],
                    ['DNS', 'DNS', 'DNS', false],
                    ['DHCP', 'DHCP', 'DHCP', false],
                    ['ICMP', 'ICMP', 'ICMP', false],
                ],
            ],
            [
                'text' => 'Quel est le rôle principal d’un pare-feu ?',
                'ar' => 'ما الدور الرئيسي لجدار الحماية؟',
                'en' => 'What is the main role of a firewall?',
                'choices' => [
                    ['Filtrer le trafic réseau', 'تصفية حركة مرور الشبكة', 'Filter network traffic', true],
                    ['Augmenter la mémoire', 'زيادة الذاكرة', 'Increase memory', false],
                    ['Créer des sites Web', 'إنشاء مواقع ويب', 'Create websites', false],
                    ['Remplacer le routeur', 'استبدال الموجّه', 'Replace the router', false],
                ],
            ],
            [
                'text' => 'Quelle commande permet de tester la connectivité réseau ?',
                'ar' => 'ما الأمر الذي يسمح باختبار الاتصال بالشبكة؟',
                'en' => 'Which command tests network connectivity?',
                'choices' => [
                    ['ping', 'ping', 'ping', true],
                    ['mkdir', 'mkdir', 'mkdir', false],
                    ['copy', 'copy', 'copy', false],
                    ['format', 'format', 'format', false],
                ],
            ],
            [
                'text' => 'Quelle adresse IP appartient à la plage privée de classe C ?',
                'ar' => 'أي عنوان IP ينتمي إلى النطاق الخاص للفئة C؟',
                'en' => 'Which IP address belongs to the private Class C range?',
                'choices' => [
                    ['192.168.1.10', '192.168.1.10', '192.168.1.10', true],
                    ['8.8.8.8', '8.8.8.8', '8.8.8.8', false],
                    ['172.40.1.1', '172.40.1.1', '172.40.1.1', false],
                    ['200.1.1.1', '200.1.1.1', '200.1.1.1', false],
                ],
            ],
            [
                'text' => 'Quel protocole sécurise les communications Web ?',
                'ar' => 'ما البروتوكول الذي يؤمن اتصالات الويب؟',
                'en' => 'Which protocol secures web communications?',
                'choices' => [
                    ['HTTPS', 'HTTPS', 'HTTPS', true],
                    ['HTTP', 'HTTP', 'HTTP', false],
                    ['FTP', 'FTP', 'FTP', false],
                    ['Telnet', 'Telnet', 'Telnet', false],
                ],
            ],
            [
                'text' => 'Quel appareil permet de convertir un signal pour accéder à Internet ?',
                'ar' => 'ما الجهاز الذي يحول الإشارة للاتصال بالإنترنت؟',
                'en' => 'Which device converts signals to provide Internet access?',
                'choices' => [
                    ['Modem', 'المودم', 'Modem', true],
                    ['Switch', 'المبدّل', 'Switch', false],
                    ['Clavier', 'لوحة المفاتيح', 'Keyboard', false],
                    ['Écran', 'الشاشة', 'Screen', false],
                ],
            ],
            [
                'text' => 'Quel protocole est utilisé pour signaler des erreurs réseau ?',
                'ar' => 'ما البروتوكول المستخدم للإبلاغ عن أخطاء الشبكة؟',
                'en' => 'Which protocol reports network errors?',
                'choices' => [
                    ['ICMP', 'ICMP', 'ICMP', true],
                    ['SMTP', 'SMTP', 'SMTP', false],
                    ['FTP', 'FTP', 'FTP', false],
                    ['POP3', 'POP3', 'POP3', false],
                ],
            ],

            // 7 Vrai / Faux
            [
                'type' => 'true_false',
                'text' => 'Le modèle OSI possède sept couches.',
                'ar' => 'يتكون نموذج OSI من سبع طبقات.',
                'en' => 'The OSI model has seven layers.',
                'answer' => true,
            ],
            [
                'type' => 'true_false',
                'text' => 'UDP garantit la livraison de tous les paquets.',
                'ar' => 'يضمن UDP وصول جميع الحزم.',
                'en' => 'UDP guarantees delivery of all packets.',
                'answer' => false,
            ],
            [
                'type' => 'true_false',
                'text' => 'Le DNS traduit les noms de domaine en adresses IP.',
                'ar' => 'يحول DNS أسماء النطاقات إلى عناوين IP.',
                'en' => 'DNS translates domain names into IP addresses.',
                'answer' => true,
            ],
            [
                'type' => 'true_false',
                'text' => 'Un switch fonctionne généralement dans un réseau local.',
                'ar' => 'يعمل المبدّل عادةً داخل شبكة محلية.',
                'en' => 'A switch generally operates in a local network.',
                'answer' => true,
            ],
            [
                'type' => 'true_false',
                'text' => 'HTTP chiffre automatiquement toutes les communications.',
                'ar' => 'يقوم HTTP بتشفير جميع الاتصالات تلقائياً.',
                'en' => 'HTTP automatically encrypts all communications.',
                'answer' => false,
            ],
            [
                'type' => 'true_false',
                'text' => 'DHCP peut attribuer automatiquement une adresse IP.',
                'ar' => 'يمكن لـ DHCP تعيين عنوان IP تلقائياً.',
                'en' => 'DHCP can automatically assign an IP address.',
                'answer' => true,
            ],
            [
                'type' => 'true_false',
                'text' => 'Un routeur permet de relier différents réseaux.',
                'ar' => 'يسمح الموجّه بربط شبكات مختلفة.',
                'en' => 'A router connects different networks.',
                'answer' => true,
            ],

            // 3 questions ouvertes
            [
                'type' => 'open',
                'text' => 'Expliquez la différence entre TCP et UDP.',
                'ar' => 'اشرح الفرق بين TCP و UDP.',
                'en' => 'Explain the difference between TCP and UDP.',
                'answer' => [
                    'fr' => 'TCP est orienté connexion et assure une livraison fiable et ordonnée. UDP est sans connexion et ne garantit pas la livraison.',
                    'ar' => 'TCP بروتوكول يعتمد على الاتصال ويضمن نقلاً موثوقاً ومرتباً. أما UDP فلا يعتمد على الاتصال ولا يضمن وصول البيانات.',
                    'en' => 'TCP is connection-oriented and provides reliable, ordered delivery. UDP is connectionless and does not guarantee delivery.',
                ],
            ],
            [
                'type' => 'open',
                'text' => 'Décrivez le rôle du modèle OSI.',
                'ar' => 'صف دور نموذج OSI.',
                'en' => 'Describe the role of the OSI model.',
                'answer' => [
                    'fr' => 'Le modèle OSI divise la communication réseau en sept couches afin de faciliter la conception, la compréhension et le dépannage des réseaux.',
                    'ar' => 'يقسم نموذج OSI الاتصال الشبكي إلى سبع طبقات لتسهيل تصميم الشبكات وفهمها وإصلاح أعطالها.',
                    'en' => 'The OSI model divides network communication into seven layers to facilitate network design, understanding, and troubleshooting.',
                ],
            ],
            [
                'type' => 'open',
                'text' => 'Expliquez le rôle du DNS et du DHCP.',
                'ar' => 'اشرح دور DNS و DHCP.',
                'en' => 'Explain the roles of DNS and DHCP.',
                'answer' => [
                    'fr' => 'DNS traduit les noms de domaine en adresses IP. DHCP attribue automatiquement les paramètres réseau aux appareils.',
                    'ar' => 'يقوم DNS بتحويل أسماء النطاقات إلى عناوين IP، بينما يقوم DHCP بتعيين إعدادات الشبكة للأجهزة تلقائياً.',
                    'en' => 'DNS translates domain names into IP addresses. DHCP automatically assigns network settings to devices.',
                ],
            ],
        ];

        DB::transaction(function () use ($questions, $module, $teacher) {
            foreach ($questions as $index => $data) {
                $type = $data['type'] ?? 'qcm';

                $question = Question::updateOrCreate(
                    ['source_key' => 'reseaux-' . ($index + 1)],
                    [
                        'module_id' => $module->id,
                        'teacher_id' => $teacher->id,
                        'type' => $type,
                        'text' => $data['text'],
                        'points' => $type === 'open' ? 2 : 0.5,
                        'text_translations' => [
                            'fr' => $data['text'],
                            'ar' => $data['ar'],
                            'en' => $data['en'],
                        ],
                        'model_answer_translations' => is_array($data['answer'] ?? null)
                            ? $data['answer'] : null,
                    ]
                );

                $question->choices()->delete();

                if ($type === 'qcm') {
                    foreach ($data['choices'] as $choice) {
                        Choice::create([
                            'question_id' => $question->id,
                            'text' => $choice[0],
                            'is_correct' => $choice[3],
                            'text_translations' => [
                                'fr' => $choice[0],
                                'ar' => $choice[1],
                                'en' => $choice[2],
                            ],
                        ]);
                    }
                } elseif ($type === 'true_false') {
                    foreach ([
                        ['Vrai', 'صحيح', 'True', true],
                        ['Faux', 'خطأ', 'False', false],
                    ] as $choice) {
                        Choice::create([
                            'question_id' => $question->id,
                            'text' => $choice[0],
                            'is_correct' => $choice[3] === $data['answer'],
                            'text_translations' => [
                                'fr' => $choice[0],
                                'ar' => $choice[1],
                                'en' => $choice[2],
                            ],
                        ]);
                    }
                }
            }
        });

        $this->command->info('30 questions Réseaux importées avec succès.');
    }
}
