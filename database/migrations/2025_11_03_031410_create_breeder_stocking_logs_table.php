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
        Schema::create('breeder_stocking_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');   // The worker who performed the stocking
            $table->unsignedBigInteger('pond_id');   // Which pond the breeder was stocked into
            $table->string('species');               // e.g. Tilapia
            $table->integer('male_quantity')->default(0);
            $table->integer('female_quantity')->default(0);
            $table->string('hapa_name')->nullable(); // Optional hapa/cage name
            $table->string('action_type');           // e.g., "Stocking", "Transfer"
            $table->date('action_date');             // Date of action
            $table->timestamps();


            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pond_id')->references('id')->on('ponds')->onDelete('cascade');

     
            $table->index('user_id');
            $table->index('pond_id');
            $table->index('action_date');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('breeder_stocking_logs');
    }
};
