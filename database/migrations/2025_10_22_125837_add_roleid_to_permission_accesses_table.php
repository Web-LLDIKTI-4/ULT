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
        Schema::table('permission_accesses', function (Blueprint $table) {
            // Add roleid column after id
            $table->foreignId('roleid')->nullable()->after('id')->constrained('role')->onDelete('cascade');
            
            // Drop old unique constraint if exists (only permissionsid)
            // Add new unique constraint for combination roleid + permissionsid
            $table->unique(['roleid', 'permissionsid'], 'unique_role_permission_access');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permission_accesses', function (Blueprint $table) {
            // Drop unique constraint first
            $table->dropUnique('unique_role_permission_access');
            
            // Drop foreign key and column
            $table->dropForeign(['roleid']);
            $table->dropColumn('roleid');
        });
    }
};
