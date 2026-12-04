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
        Schema::create('aptekas', function (Blueprint $table) {
            $table->id();
            
            $table->string('address')->nullable();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_force_hidden')->default(false);
            $table->string('override_reason')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aptekas');
    }
};
