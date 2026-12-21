<?php

namespace Database\Seeders;

use App\Models\{Exam, Groupe, Module, Question, User};
use Illuminate\Database\Seeder;

/** Données de démonstration. Comptes : voir README (mot de passe : Password@123) */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $pwd = 'Password@123';

        User::create(['name' => 'Administrateur', 'email' => 'admin@examplus.test', 'password' => $pwd, 'role' => 'admin']);
        $teacher = User::create(['name' => 'Pr. Abdelouafi Ikdid', 'email' => 'prof@examplus.test', 'password' => $pwd, 'role' => 'teacher']);

        $groupe = Groupe::create(['name' => 'GI-2A', 'filiere' => 'Génie Informatique']);
        foreach (['Etudiant Un', 'Etudiant Deux', 'Etudiant Trois'] as $i => $name) {
            User::create(['name' => $name, 'email' => 'etudiant'.($i + 1).'@examplus.test', 'password' => $pwd, 'role' => 'student', 'groupe_id' => $groupe->id]);
        }

        $web = Module::create(['code' => 'M101', 'name' => 'Programmation Web']);
        Module::create(['code' => 'M102', 'name' => 'Bases de données']);
        $teacher->modules()->attach(Module::pluck('id'));

        $mk = function (string $type, string $text, float $pts, array $choices = []) use ($web, $teacher) {
            $q = Question::create(['module_id' => $web->id, 'teacher_id' => $teacher->id, 'type' => $type, 'text' => $text, 'points' => $pts]);
            foreach ($choices as [$t, $ok]) {
                $q->choices()->create(['text' => $t, 'is_correct' => $ok]);
            }
            return $q;
        };

        $q1 = $mk('qcm', 'Quel framework PHP utilise le modèle MVC et Eloquent ?', 2, [['Laravel', true], ['React', false], ['Django', false], ['Express', false]]);
        $q2 = $mk('qcm', 'Quelles balises sont des éléments HTML5 sémantiques ?', 2, [['<header>', true], ['<footer>', true], ['<blink>', false], ['<font>', false]]);
        $q3 = $mk('true_false', 'Le protocole HTTP est sans état (stateless).', 1, [['Vrai', true], ['Faux', false]]);
        $q4 = $mk('open', 'Expliquez le rôle du middleware dans Laravel.', 5);

        $exam = Exam::create([
            'module_id' => $web->id, 'groupe_id' => $groupe->id, 'teacher_id' => $teacher->id,
            'title' => 'Contrôle 1 - Programmation Web', 'description' => 'Aucun document autorisé.',
            'starts_at' => now()->subHour(), 'ends_at' => now()->addDays(7), 'duration_minutes' => 30,
            'is_published' => true,
        ]);
        $exam->questions()->sync([$q1->id => ['points' => 2], $q2->id => ['points' => 2], $q3->id => ['points' => 1], $q4->id => ['points' => 5]]);
    }
}
