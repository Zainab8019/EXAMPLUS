<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

/** Ajoute l'arabe et l'anglais aux questions de démonstration (ne supprime rien). */
class DemoTranslationsSeeder extends Seeder
{
    public function run(): void
    {
        $list = [
            'Quel framework PHP utilise le modèle MVC et Eloquent ?' => ['ما هو إطار عمل PHP الذي يستعمل نموذج MVC وEloquent؟', 'Which PHP framework uses the MVC pattern and Eloquent?'],
            'Quelles balises sont des éléments HTML5 sémantiques ?' => ['ما هي الوسوم التي تعد عناصر دلالية في HTML5؟', 'Which tags are semantic HTML5 elements?'],
            'Le protocole HTTP est sans état (stateless).' => ['بروتوكول HTTP عديم الحالة (stateless).', 'The HTTP protocol is stateless.'],
            'Expliquez le rôle du middleware dans Laravel.' => ['اشرح دور الـ middleware في Laravel.', 'Explain the role of middleware in Laravel.'],
        ];
        $words = ['Vrai' => ['صحيح', 'True'], 'Faux' => ['خطأ', 'False']];

        foreach ($list as $fr => [$ar, $en]) {
            foreach (Question::where('text', $fr)->with('choices')->get() as $q) {
                $q->update(['text_translations' => compact('fr', 'ar', 'en')]);
                foreach ($q->choices as $c) {
                    if (isset($words[$c->text])) {
                        $c->update(['text_translations' => ['fr' => $c->text, 'ar' => $words[$c->text][0], 'en' => $words[$c->text][1]]]);
                    }
                }
            }
        }
    }
}
