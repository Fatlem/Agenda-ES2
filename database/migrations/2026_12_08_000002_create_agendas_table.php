<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pejabat_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->time('jam_mulai');
            $table->time('jam_selesai')->nullable();
            $table->string('kegiatan', 200);
            $table->string('lokasi', 150)->nullable();
            $table->boolean('di_kantor')->default(true);
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};
