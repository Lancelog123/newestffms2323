<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only create table if it doesn't exist
        if (!Schema::hasTable('nets')) {
            Schema::create('nets', function (Blueprint $table) {
                $table->id();

                // Make sure pond_id column references an existing ponds table
                $table->unsignedBigInteger('pond_id');
                $table->foreign('pond_id')->references('id')->on('ponds')->onDelete('cascade');

                $table->string('identifier', 100); // e.g., Net A, Net B
                $table->integer('quantity')->default(0); // bilang ng fingerlings
                $table->timestamps();
                $table->softDeletes();

                // Indexes for faster queries
                $table->index('pond_id');
                $table->index('identifier');
            });
        }
    }

    public function down(): void
    {
        // Drop table only if it exists
        if (Schema::hasTable('nets')) {
            Schema::dropIfExists('nets');
        }
    }
};
