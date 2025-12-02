<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harvest_logs', function (Blueprint $table) {
            $table->id();

            // Foreign keys
            $table->foreignId('pond_id')->constrained('ponds')->onDelete('cascade');
            $table->foreignId('net_id')->nullable()->constrained('nets')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

            // Harvest details
            $table->enum('type', ['grow_out', 'fingerlings', 'breeders']);
            $table->string('species', 100);
            $table->decimal('size_inch', 5, 2)->nullable();
            $table->integer('fish_qty');
            $table->decimal('price_per_unit', 10, 2)->nullable();
            $table->decimal('total_amount', 12, 2)->nullable();
            $table->string('buyer_name', 255)->nullable();

            // Timestamps & soft deletes
            $table->timestamps();
            $table->softDeletes();

            // Indexes for optimization
            $table->index('pond_id');
            $table->index('type');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harvest_logs');
    }
};
