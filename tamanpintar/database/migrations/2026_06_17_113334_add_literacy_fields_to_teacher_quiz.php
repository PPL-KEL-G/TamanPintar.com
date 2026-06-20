<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('teacher_quizzes', 'audio')) {
            Schema::table('teacher_quizzes', function (Blueprint $table) {
                $table->string('audio')->nullable();
            });
        }

        if (!Schema::hasColumn('teacher_quizzes', 'correct_message')) {
            Schema::table('teacher_quizzes', function (Blueprint $table) {
                $table->string('correct_message')->default('Hebat!');
            });
        }

        if (!Schema::hasColumn('teacher_quizzes', 'wrong_message')) {
            Schema::table('teacher_quizzes', function (Blueprint $table) {
                $table->string('wrong_message')->default('Yuk coba lagi!');
            });
        }

        if (!Schema::hasColumn('teacher_quizzes', 'progress_point')) {
            Schema::table('teacher_quizzes', function (Blueprint $table) {
                $table->integer('progress_point')->default(10);
            });
        }
    }

    public function down(): void
    {
        $columns = [];

        if (Schema::hasColumn('teacher_quizzes', 'audio')) {
            $columns[] = 'audio';
        }

        if (Schema::hasColumn('teacher_quizzes', 'correct_message')) {
            $columns[] = 'correct_message';
        }

        if (Schema::hasColumn('teacher_quizzes', 'wrong_message')) {
            $columns[] = 'wrong_message';
        }

        if (Schema::hasColumn('teacher_quizzes', 'progress_point')) {
            $columns[] = 'progress_point';
        }

        if (!empty($columns)) {
            Schema::table('teacher_quizzes', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }
};
