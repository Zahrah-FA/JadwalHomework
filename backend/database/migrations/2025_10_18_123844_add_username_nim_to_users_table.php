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
        Schema::table('users', function (Blueprint $table) {
            // Kolom 'username' (harus unik dan tidak boleh null)
            $table->string('username')->unique()->after('name'); 
            
            // Kolom 'nim' (asumsi boleh null jika user belum mengisinya)
            $table->string('nim', 20)->nullable()->after('email'); 
        });

        // Opsional: Untuk user lama yang sudah ada di database, set username awal
        // User::whereNull('username')->update(['username' => DB::raw('name')]); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'nim']);
        });
    }
};