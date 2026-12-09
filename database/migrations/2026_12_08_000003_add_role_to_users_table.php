<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // admin = Mahesa/Riri, sekretaris = sekretaris Eselon 2, pimpinan = Pak Ses (lihat saja)
            $table->string('role', 20)->default('sekretaris')->after('email');
            $table->foreignId('pejabat_id')->nullable()->after('role')->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pejabat_id');
            $table->dropColumn('role');
        });
    }
};
