<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lamarans', function (Blueprint $table) {
            $table->id(); // Ide
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // foreign key ke users
            $table->foreignId('lowongan_id')->constrained()->onDelete('cascade'); // foreign key ke lowongans
            $table->text('deskripsi_lamaran');
            $table->string('cv_file')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('lamarans');
    }
};