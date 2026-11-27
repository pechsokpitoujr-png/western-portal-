<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $t->date('week_start');                       // Monday of the lesson week
            $t->string('topic');
            $t->text('notes')->nullable();                // what was covered
            $t->text('follow_up')->nullable();            // what to continue next week
            $t->string('status', 10)->default('planned'); // planned | done
            $t->date('done_at')->nullable();
            $t->timestamps();

            $t->unique(['school_class_id', 'week_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
