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
        Schema::create('permission_accesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permissionsid')->nullable()->constrained('permissions')->onDelete('cascade');
            $table->boolean('can_create')->nullable()->default(false);
            $table->boolean('can_show')->nullable()->default(false);
            $table->boolean('can_delete')->nullable()->default(false);
            $table->boolean('can_update')->nullable()->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permission_accesses');
    }
};
