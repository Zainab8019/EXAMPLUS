
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('questions', function (Blueprint $table) {
            $table->string('source_key')->nullable()->unique();
            $table->string('topic')->nullable();
            $table->string('difficulty')->nullable();

            $table->json('text_translations')->nullable();
            $table->json('explanation_translations')->nullable();
            $table->json('model_answer_translations')->nullable();
        });

        Schema::table('choices', function (Blueprint $table) {
            $table->json('text_translations')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('choices', function (Blueprint $table) {
            $table->dropColumn('text_translations');
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropUnique(['source_key']);
            $table->dropColumn([
                'source_key',
                'topic',
                'difficulty',
                'text_translations',
                'explanation_translations',
                'model_answer_translations',
            ]);
        });
    }
};
