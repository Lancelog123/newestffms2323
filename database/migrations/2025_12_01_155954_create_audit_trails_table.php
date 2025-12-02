<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('audit_trails', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // who performed the action
            $table->string('action'); // insert, update, delete
            $table->string('table_name'); // table affected
            $table->unsignedBigInteger('record_id')->nullable(); // row affected
            $table->json('old_values')->nullable(); // old data (for update/delete)
            $table->json('new_values')->nullable(); // new data (for insert/update)
            $table->timestamps();

            // Optional foreign key if users table exists
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            
            $table->index('table_name');
            $table->index('record_id');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_trails');
    }
};
