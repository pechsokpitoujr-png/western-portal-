<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('majors', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });

        Schema::create('rooms', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('floor')->nullable();
            $t->unsignedSmallInteger('seats')->default(30);
            $t->boolean('is_open')->default(false);
            $t->boolean('ac_on')->default(false);
            $t->timestamps();
        });

        Schema::create('teachers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('teacher_code')->unique();
            $t->string('department')->nullable();
            $t->string('phone')->nullable();
            $t->string('room')->nullable();
            $t->timestamps();
        });

        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('student_code')->unique();
            $t->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $t->string('phone')->nullable();
            $t->string('status', 20)->default('Active');
            $t->timestamps();
        });

        Schema::create('subjects', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->string('name');
            $t->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedSmallInteger('credit_hours')->default(45);
            $t->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $t->string('status', 20)->default('Active');
            $t->timestamps();
        });

        // "classes" is a reserved word in some tools, so the table is school_classes
        Schema::create('school_classes', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('code');
            $t->string('section')->nullable();
            $t->foreignId('major_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('room_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('teacher_id')->nullable()->constrained('teachers')->nullOnDelete();
            $t->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $t->string('color', 9)->default('#4361ec');
            $t->string('icon')->default('fa-solid fa-book');
            $t->string('status', 20)->default('Active');
            $t->unsignedSmallInteger('lessons_total')->default(20);
            $t->unsignedSmallInteger('lessons_done')->default(0);
            $t->string('course_status', 20)->default('Ongoing'); // Ongoing | Finished
            $t->timestamps();
        });

        Schema::create('class_student', function (Blueprint $t) {
            $t->id();
            $t->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_id')->constrained()->cascadeOnDelete();
            $t->unique(['school_class_id', 'student_id']);
        });
    }

    public function down(): void
    {
        foreach (['class_student', 'school_classes', 'subjects', 'students', 'teachers', 'rooms', 'majors'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
