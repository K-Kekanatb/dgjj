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
        Schema::dropIfExists('listings');
        
        Schema::create('listings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('owner_id');
            $table->uuid('campus_id');
            $table->string('name');
            $table->string('address', 500);
            $table->text('description')->nullable();
            $table->integer('price_monthly');
            $table->integer('available_rooms')->default(0);
            $table->boolean('nsfas_accredited')->default(false);
            $table->boolean('backup_power')->default(false);
            $table->boolean('verified')->default(false);
            $table->enum('status', ['active', 'removed', 'suspended'])->default('active');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
            $table->timestamp('verified_at')->nullable();
            
            $table->foreign('owner_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('campus_id')->references('id')->on('campuses')->onDelete('restrict');
            
            $table->index('owner_id');
            $table->index('campus_id');
            $table->index('status');
            $table->index('verified');
            $table->index('price_monthly');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
