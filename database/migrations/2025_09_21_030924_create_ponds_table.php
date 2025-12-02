<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1️⃣ Create ponds table first
        if (!Schema::hasTable('ponds')) {
            Schema::create('ponds', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->enum('type', ['growout', 'fingerlings', 'breeders'])->default('growout');
                $table->enum('category', ['mud', 'concrete'])->default('mud');
                $table->string('location')->nullable();
                $table->timestamps();
                $table->index('type');
                $table->index('category');
                $table->softDeletes();
            });
        }

        // 2️⃣ Create nets table (depends on ponds)
        if (!Schema::hasTable('nets')) {
            Schema::create('nets', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pond_id')->constrained('ponds')->onDelete('cascade');
                $table->string('identifier');
                $table->integer('quantity')->default(0);
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 3️⃣ Create tasks table
        if (!Schema::hasTable('tasks')) {
            Schema::create('tasks', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('remarks')->nullable();
                $table->enum('type', ['feeding','medication','maintenance','other']);
                $table->enum('status', ['pending','completed'])->default('pending');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // 4️⃣ Create task_pond pivot table
        if (!Schema::hasTable('task_pond')) {
            Schema::create('task_pond', function (Blueprint $table) {
                $table->id();
                $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade');
                $table->foreignId('pond_id')->constrained('ponds')->onDelete('cascade');
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        // Drop tables in reverse order to avoid foreign key errors
        Schema::dropIfExists('task_pond');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('nets');
        Schema::dropIfExists('ponds');
    }
};
