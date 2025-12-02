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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->unsignedBigInteger('user_id');  
            $table->unsignedBigInteger('pond_id')->nullable();
            $table->unsignedBigInteger('net_id')->nullable();

   
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            $table->foreign('pond_id')
                ->references('id')->on('ponds')
                ->onDelete('cascade');

            $table->foreign('net_id')
                ->references('id')->on('nets')
                ->onDelete('cascade');

            // 🔥 INDEXES for performance
            $table->index('user_id');   // improves: WHERE user_id = ?
            $table->index('pond_id');   // improves joins & worker tasks
            $table->index('net_id');    // improves joins
      
            $table->index('created_at'); // improves filtering by date
            $table->softDeletes();
        });
    }

  
    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
