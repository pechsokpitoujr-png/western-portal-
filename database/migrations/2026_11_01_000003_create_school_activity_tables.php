<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('day');            // 1 = Monday ... 7 = Sunday
            $t->string('start_time', 5);               // "08:00"
            $t->string('end_time', 5);
            $t->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('schedule_changes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $t->string('type', 10);                    // cancel | makeup
            $t->date('date');
            $t->string('start_time', 5)->nullable();
            $t->string('end_time', 5)->nullable();
            $t->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $t->string('note')->nullable();
            $t->timestamps();
        });

        Schema::create('holidays', function (Blueprint $t) {
            $t->id();
            $t->date('date');
            $t->string('name');
            $t->timestamps();
        });

        Schema::create('classworks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $t->string('topic')->default('General');
            $t->string('title');
            $t->string('type', 15)->default('assignment'); // assignment | quiz | material
            $t->date('posted_at');
            $t->date('due_at')->nullable();
            $t->unsignedSmallInteger('points')->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('class_posts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->text('text');
            $t->timestamps();
        });

        Schema::create('announcements', function (Blueprint $t) {
            $t->id();
            $t->string('category', 15);                // exam | cancel | makeup | holiday
            $t->string('title');
            $t->text('body');
            $t->foreignId('school_class_id')->nullable()->constrained()->cascadeOnDelete();
            $t->date('event_date')->nullable();
            $t->string('event_time', 5)->nullable();
            $t->string('room')->nullable();
            $t->string('author_name')->nullable();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('announcement_reads', function (Blueprint $t) {
            $t->id();
            $t->foreignId('announcement_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unique(['announcement_id', 'user_id']);
        });

        Schema::create('todos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('classwork_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->date('date');
            $t->string('time', 5)->nullable();
            $t->boolean('done')->default(false);
            $t->timestamps();
        });

        Schema::create('grades', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $t->string('term', 20);
            $t->unsignedTinyInteger('attendance')->nullable(); // /10
            $t->unsignedTinyInteger('assignment')->nullable(); // /20
            $t->unsignedTinyInteger('midterm')->nullable();    // /30
            $t->unsignedTinyInteger('final')->nullable();      // /40
            $t->timestamps();
            $t->unique(['student_id', 'subject_id', 'term']);
        });

        Schema::create('room_inspections', function (Blueprint $t) {
            $t->id();
            $t->foreignId('room_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->json('checks');                        // {"lights":true,"furniture":true,...}
            $t->text('note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['room_inspections', 'grades', 'todos', 'announcement_reads', 'announcements', 'class_posts',
                  'classworks', 'holidays', 'schedule_changes', 'schedules'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
